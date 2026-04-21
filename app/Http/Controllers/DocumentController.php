<?php
namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Jobs\UpsertDocumentsJob; // Untuk mendispatch job jika menggunakan queue
use Illuminate\Support\Facades\Log; // Untuk logging error jika upsert gagal
use Smalot\PdfParser\Parser; // Tambahkan package smalot/pdfparser: composer require smalot/pdfparser

class DocumentController extends Controller
{
    // Menampilkan semua dokumen
    public function index()
    {
        $documents = Document::all();  // Mengambil semua dokumen dari database
        return view('documents.index', compact('documents'));  // Mengirim data dokumen ke view
    }

    // Menampilkan form untuk menambah dokumen
    public function create()
    {
        return view('documents.create');
    }

    // Menyimpan dokumen baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // max 10MB
        ]);

        $textContent = trim($request->input('content', ''));

        if ($request->hasFile('pdf_file')) {
            $pdfFile = $request->file('pdf_file');

            // Simpan file PDF ke storage dulu (opsional):
            $pdfPath = $pdfFile->store('documents/pdfs');

            // Extract teks dari PDF (text-first parsing)
            $extractedText = '';
            try {
                $parser = new Parser();
                $pdf = $parser->parseFile(Storage::path($pdfPath));
                $extractedText = trim($pdf->getText() ?: '');
            } catch (\Exception $e) {
                // Gagal parser, lanjut fallback OCR
                $extractedText = '';
            }

            // Jika dokumen hasil parser kosong, pakai OCR Python backend
            if (!$extractedText) {
                try {
                    $extractResponse = Http::attach(
                        'pdf_file',
                        fopen(Storage::path($pdfPath), 'r'),
                        basename($pdfPath)
                    )->post('http://127.0.0.1:5000/extract-pdf');

                    if ($extractResponse->successful()) {
                        $extractedText = trim($extractResponse->json('text', ''));
                    } else {
                        return redirect()->back()->withInput()->withErrors(['pdf_file' => 'OCR service error: '.$extractResponse->body()]);
                    }
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->withErrors(['pdf_file' => 'Gagal melakukan OCR PDF: '.$e->getMessage()]);
                }
            }

            if (!$extractedText && !$textContent) {
                return redirect()->back()->withInput()->withErrors(['content' => 'Isi dokumen kosong; silakan isi manual atau unggah PDF berisi teks.']);
            }

            $textContent = $textContent ? ($textContent."\n\n".trim($extractedText)) : $extractedText;
        }

        if (!$textContent) {
            return redirect()->back()->withInput()->withErrors(['content' => 'Isi dokumen wajib diisi jika tidak ada PDF.']);
        }

        // Menyimpan dokumen di database
        $document = Document::create([
            'title' => $request->title,
            'content' => $textContent,
            'pdf_path' => $request->hasFile('pdf_file') ? $pdfPath : null,
        ]);

        // Kirim request ke Flask untuk meng-upsert ke Pinecone
        $response = Http::post('http://127.0.0.1:5000/upsert', [
            'doc_id' => $document->id,
            'content' => $textContent,
        ]);

        if ($response->failed()) {
            Log::error('Upsert ke Pinecone gagal untuk doc_id '.$document->id.'. Response: '.json_encode($response->json()));
        }

        return redirect()->route('documents.index')->with('status', 'Dokumen berhasil ditambahkan!');
    }

    // Menampilkan form untuk mengedit dokumen
    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    // Mengupdate dokumen yang sudah ada
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Update dokumen di database
        $document->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        // Kirim request ke Flask untuk mengupdate dokumen di Pinecone
        $response = Http::post('http://127.0.0.1:5000/update', [
            'doc_id' => $document->id,
            'content' => $request->input('content'),
        ]);

        return redirect()->route('documents.index')->with('status', 'Document berhasil diperbarui!');
    }

    // Menghapus dokumen
    public function destroy(Document $document)
    {
        // Kirim request ke Flask untuk menghapus dokumen dari Pinecone
        $response = Http::post('http://127.0.0.1:5000/delete', [
            'doc_id' => $document->id,
        ]);

        // Menghapus dokumen dari database
        $document->delete();

        return redirect()->route('documents.index')->with('status', 'Document berhasil dihapus!');
    }

    // Menambahkan fungsi untuk upsert semua data dokumen ke Pinecone
    public function upsertToPinecone()
    {
        // Ambil semua dokumen dari database
        $documents = Document::all();

        // Loop untuk mengirim data dokumen ke Pinecone
        foreach ($documents as $document) {
            // Kirim request untuk upsert dokumen ke Pinecone
            $response = Http::post('http://127.0.0.1:5000/upsert', [
                'doc_id' => $document->id,
                'content' => $document->content,
            ]);

            // Cek status respons dari Pinecone
            if ($response->successful()) {
                // Jika berhasil, bisa melakukan logging atau tambahan tindakan lain
            } else {
                // Tindakan jika upsert gagal
            }
        }

        return redirect()->route('documents.index')->with('status', 'All documents upserted to Pinecone successfully!');
    }
    public function resetIndexAndUpsert()
{
    // Reset index
    $resetResponse = Http::timeout(600)
        ->post('http://127.0.0.1:5000/reset-index');

    if ($resetResponse->failed()) {
        return redirect()
            ->route('documents.index')
            ->with('error', 'Gagal mengosongkan index Pinecone.');
    }

    // Dispatch job untuk upsert dokumen
    UpsertDocumentsJob::dispatch();

    return redirect()
        ->route('documents.index')
        ->with('status', 'Index berhasil dibersihkan, dokumen sedang di-upsert tunggu selama +-5 menit.');
}

    // public function resetIndexAndUpsert()
    // {
        
    //     $resetResponse = Http::post('http://127.0.0.1:5000/reset-index');

    //     if ($resetResponse->failed()) {
    //         return redirect()
    //             ->route('documents.index')
    //             ->with('error', 'Gagal mengosongkan index Pinecone.');
    //     }

    //     $documents = Document::all();
    //     foreach ($documents as $document) {
    //         $upsertResponse = Http::post('http://127.0.0.1:5000/upsert', [
    //                 'doc_id'  => $document->id,
    //                 'content' => $document->content,
    //             ]);

    //         if ($upsertResponse->failed()) {
    //             \Log::error("Upsert ulang gagal untuk doc_id {$document->id}");
    //         }
    //     }

    //     return redirect()
    //         ->route('documents.index')
    //         ->with('status', 'Index berhasil dibersihkan, kemudian semua dokumen di‐upsert ulang!');
    // }
    

}
