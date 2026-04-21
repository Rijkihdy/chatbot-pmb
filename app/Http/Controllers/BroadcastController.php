<?php

namespace App\Http\Controllers;

use App\Models\Broadcast;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class BroadcastController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $broadcasts = Broadcast::orderByDesc('created_at')->paginate(10);
        return view('broadcast.index', compact('broadcasts'));
    }

    public function create()
    {
        return view('broadcast.create');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title'   => 'required|string|max:64',
    //         'message' => 'required|string',
    //     ]);

    //     Broadcast::create($request->only(['title','message']));
    //     return redirect()->route('broadcast.index')
    //                      ->with('success', 'Broadcast berhasil dibuat.');
    // }
    public function store(Request $request)
{
    $request->validate([
        'title'   => 'required|string|max:64',
        'message' => 'required|string',
        'image'   => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048', // Validasi gambar
    ]);

    // Menyimpan gambar jika ada
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('broadcast_images', 'public'); // Menyimpan gambar di folder 'broadcast_images'
    } else {
        $imagePath = null;
    }

    // Menyimpan data broadcast
    $broadcast = Broadcast::create([
        'title'   => $request->input('title'),
        'message' => $request->input('message'),
        'image'   => $imagePath, // Menyimpan path gambar
    ]);

    return redirect()->route('broadcast.index')
                     ->with('success', 'Broadcast berhasil dibuat.');
}


    public function show($id)
    {
        $broadcast = Broadcast::findOrFail($id);
        return view('broadcast.show', compact('broadcast'));
    }

    public function edit($id)
    {
        $broadcast = Broadcast::findOrFail($id);
        return view('broadcast.edit', compact('broadcast'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required|string|max:64',
            'message' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048'
        ]);

        $broadcast = Broadcast::findOrFail($id);
        $broadcast->update($request->only(['title','message']));

        return redirect()->route('broadcast.index')
                         ->with('success', 'Broadcast berhasil diupdate.');
    }

    public function destroy($id)
    {
        $broadcast = Broadcast::findOrFail($id);
        $broadcast->delete();

        return redirect()->route('broadcast.index')
                         ->with('success', 'Broadcast berhasil dihapus.');
    }

    /**
     * Kirim broadcast ke semua user yang memiliki kolom 'whatsapp'
     * via Fonnte sekali request (broadcast).
     */
    // public function send($id)
    // {
    //     $broadcast = Broadcast::findOrFail($id);

    //     // Ambil semua nomor, ubah format jika diawali 0 → 62
    //     $nomorArray = User::whereNotNull('whatsapp')
    //                       ->pluck('whatsapp')
    //                       ->map(function($no){
    //                           $no = preg_replace('/\D/', '', $no); // hapus karakter non-digit
    //                           if (Str::startsWith($no, '0')) {
    //                               return '62' . substr($no, 1);
    //                           }
    //                           // Jika sudah diawali '62', biarkan
    //                           return $no;
    //                       })
    //                       ->toArray();

    //     if (empty($nomorArray)) {
    //         return redirect()->route('broadcast.index')
    //                          ->with('warning', 'Tidak ada nomor WA yang valid.');
    //     }

    //     $daftarNomor = implode(',', $nomorArray);

    //     $payload = [
    //         'target'      => $daftarNomor,
    //         'message'     => $broadcast->message,
    //         'footer' => false,
           
    //     ];

    //     $fonnteUrl   = config('services.fonnte.api_url');
    //     $fonnteToken = config('services.fonnte.api_token');

    //     try {
    //         $response = Http::withHeaders([
    //                             'Authorization' => $fonnteToken,
    //                         ])
    //                         ->post($fonnteUrl, $payload);

    //         if (! $response->successful()) {
    //             $body = $response->body();
    //             return redirect()->route('broadcast.index')
    //                              ->with('error', 'Gagal mengirim broadcast. Response: ' . $body);
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->route('broadcast.index')
    //                          ->with('error', 'Exception saat mengirim broadcast: ' . $e->getMessage());
    //     }

    //     return redirect()->route('broadcast.index')
    //                      ->with('success', 'Broadcast berhasil dikirim via Fonnte ke '
    //                                        . count($nomorArray) . ' nomor.');
    // }
    public function send($id)
{
    $broadcast = Broadcast::findOrFail($id);

    // Ambil semua nomor, ubah format jika diawali 0 → 62
    $nomorArray = User::whereNotNull('whatsapp')
                      ->pluck('whatsapp')
                      ->map(function($no){
                          $no = preg_replace('/\D/', '', $no); // hapus karakter non-digit
                          if (Str::startsWith($no, '0')) {
                              return '62' . substr($no, 1);
                          }
                          // Jika sudah diawali '62', biarkan
                          return $no;
                      })
                      ->toArray();

    if (empty($nomorArray)) {
        return redirect()->route('broadcast.index')
                         ->with('warning', 'Tidak ada nomor WA yang valid.');
    }

    $daftarNomor = implode(',', $nomorArray);

    $payload = [
        'target'  => $daftarNomor,
        'message' => $broadcast->message,
        'footer'  => false,
    ];

    // Jika ada gambar, kirimkan URL gambar juga
    if ($broadcast->image) {
        $imageUrl = asset('storage/' . $broadcast->image); // Mengambil URL gambar dari storage
        $payload['image'] = $imageUrl;
    }

    $fonnteUrl   = config('services.fonnte.api_url');
    $fonnteToken = config('services.fonnte.api_token');

    try {
        $response = Http::withHeaders([
                            'Authorization' => $fonnteToken,
                        ])
                        ->post($fonnteUrl, $payload);

        if (!$response->successful()) {
            $body = $response->body();
            return redirect()->route('broadcast.index')
                             ->with('error', 'Gagal mengirim broadcast. Response: ' . $body);
        }
    } catch (\Exception $e) {
        return redirect()->route('broadcast.index')
                         ->with('error', 'Exception saat mengirim broadcast: ' . $e->getMessage());
    }

    return redirect()->route('broadcast.index')
                     ->with('success', 'Broadcast berhasil dikirim via Fonnte ke ' . count($nomorArray) . ' nomor.');
}

}
