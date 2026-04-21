<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UpsertDocumentsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
          $documents = Document::all();
    foreach ($documents as $document) {
        $response = Http::post('http://127.0.0.1:5000/upsert', [
            'doc_id' => $document->id,
            'content' => $document->content,
        ]);

        if ($response->failed()) {
            \Log::error("Gagal upsert dokumen {$document->id}");
        }
    }
    }
}
