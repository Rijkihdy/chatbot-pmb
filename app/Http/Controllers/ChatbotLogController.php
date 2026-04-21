<?php
namespace App\Http\Controllers;

use App\Models\ChatbotLog;
use Illuminate\Http\Request;

class ChatbotLogController extends Controller
{
    // Hanya untuk admin
    public function index()
    {
        // opsional: bisa tambahkan middleware('can:view-logchatbot') jika pakai permission
        $logs = ChatbotLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // tambahkan pagination agar tidak berat

        return view('logchatbots.index', compact('logs'));
    }

    public function destroy($id)
    {
        $log = ChatbotLog::findOrFail($id);
        $log->delete();

        return redirect()->route('logchatbots.index')->with('status', 'Log berhasil dihapus!');



    }
}
