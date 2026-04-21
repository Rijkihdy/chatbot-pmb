<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ChatbotLog;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    /**
     * Menangani pertanyaan yang diajukan ke chatbot, dan balikin JSON.
     */
    public function query(Request $request)
{
    $request->validate(['question' => 'required|string']);
    $question = $request->input('question');
    // 2. Catat waktu sebelum memanggil chatbot
        $startTime = microtime(true);

    try {
        $response = Http::post('http://127.0.0.1:5000/query', [
            'question' => $question
        ]);

        $answer = $response->json()['answer'] ?? 'Maaf, saya tidak mengerti.';
         $endTime = microtime(true);
          $responseTimeSeconds = intval(round($endTime - $startTime));

        if (Auth::check()) {
            ChatbotLog::create([
                'question' => $question,
                'answer'   => $answer,
                'userId'   => Auth::id(),
                'response_time' => $responseTimeSeconds,

            ]);
        }

        return response()->json(['answer' => $answer]);

    } catch (\Throwable $e) {
        \Log::error('Chatbot error', ['msg' => $e->getMessage()]);
        return response()->json(['answer' => 'Maaf, server error.'], 500);
    }
}

   
    // public function history()
    // {
    //     // hanya untuk user yang login
    //     if (!Auth::check()) {
    //         return response()->json(['history' => []]);
    //     }

    //     $userId = Auth::id();
    //     $history = ChatbotLog::where('userId', $userId)
    //                         ->where('asked_at', '>=', now()->subDay())
    //                         ->orderBy('asked_at', 'asc')
    //                         ->get(['question','answer']);

    //     return response()->json(['history' => $history]);
    // }
     public function history()
    {
        // Jika belum login, langsung kembalikan array kosong
        if (!Auth::check()) {
            return response()->json(['history' => []]);
        }

        $userId = Auth::id();

        // Ganti where('asked_at', ...) menjadi where('created_at', ...)
        $history = ChatbotLog::where('userId', $userId)
                            ->where('created_at', '>=', now()->subDay())
                            ->orderBy('created_at', 'asc')
                            ->get(['question', 'answer']);

        return response()->json(['history' => $history]);
    }

}
