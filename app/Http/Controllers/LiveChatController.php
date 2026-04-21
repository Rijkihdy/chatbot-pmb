<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Events\MessageSent;
use App\Events\SessionStarted;
use App\Events\SessionEnded;
use Illuminate\Support\Facades\Auth;

class LiveChatController extends Controller
{
   public function showLiveChatAdmin()
{
    $queue = LiveChatSession::where('status', 'waiting')
        ->with('user')
        ->orderBy('created_at', 'asc')       // urutkan antrian paling lama dulu
        ->get();

    $activeSessions = LiveChatSession::where('status', 'active')
        ->with('user')
        ->orderBy('started_at', 'asc')       // urutkan sesi aktif berdasarkan mulai
        ->get();

    $chatHistory = LiveChatSession::where('status', 'ended')
        ->with('user')
        ->orderBy('ended_at', 'desc')        // **Urutan terbaru di atas**
        ->get();

    $activeTab = session('activeTab', 'queue');

    return view('admin.live-chat-admin', [
        'queue'          => $queue,
        'activeSessions' => $activeSessions,
        'chatHistory'    => $chatHistory,
        'activeTab'      => $activeTab
    ]);
}

public function showChatSession($sessionId)
{
    $session = LiveChatSession::find($sessionId);
    if (!$session) {
        return redirect()->route('live-chat.admin')->with('error', 'Sesi tidak ditemukan.');
    }

    $messages = $session->messages()->orderBy('created_at', 'asc')->get();

    return view('admin.live-chat-session', [
        'session' => $session,
        'messages' => $messages,
    ]);
}

public function getChatData()
{
    return response()->json([
        'queue' => ChatSession::where('status', 'waiting')->with('user')->get(),
        'active' => ChatSession::where('status', 'active')->with('user')->get(),
    ]);
}


// User memulai sesi chat
public function startChat()
{
    $user = Auth::user();
    
    // Cek apakah user sudah memiliki sesi aktif
    $existingSession = LiveChatSession::where('user_id', $user->id)
        ->whereIn('status', ['waiting', 'active'])
        ->first();
        
    if ($existingSession) {
        return response()->json([
            'status' => 'error',
            'message' => 'Anda sudah memiliki sesi chat aktif atau dalam antrian'
        ]);
    }

    // Membuat sesi baru dengan status 'waiting' (menunggu)
    $session = LiveChatSession::create([
        'user_id' => $user->id,
        'status' => 'waiting'
    ]);

    // Broadcast bahwa sesi baru telah dibuat dan user menunggu
    broadcast(new SessionStarted($session))->toOthers();

    return response()->json([
        'status' => 'success',
        'session_id' => $session->id,
        'message' => 'Anda berada dalam antrian. Mohon tunggu hingga admin menerima chat Anda.'
    ]);
}

   public function acceptChat($sessionId)
{
    $admin = Auth::user();
    $session = LiveChatSession::find($sessionId);

    if (!$session || $session->status !== 'waiting') {
        return response()->json([
            'status' => 'error',
            'message' => 'Sesi tidak ditemukan atau sudah diambil'
        ]);
    }

    $session->update([
        'admin_id' => $admin->id,
        'status' => 'active',
        'started_at' => now(),
        'last_activity' => now()
    ]);

    // Kembalikan ke tab aktif setelah chat diterima
    return redirect()->route('live-chat.admin')->with('activeTab', 'active');
 }

    // Mengirim pesan
    public function sendMessage(Request $request, $sessionId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $session = LiveChatSession::find($sessionId);

        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Sesi tidak ditemukan']);
        }

        // Validasi akses
        if ($session->user_id !== $user->id && $session->admin_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        if ($session->status !== 'active') {
            return response()->json(['status' => 'error', 'message' => 'Sesi tidak aktif']);
        }

        $message = LiveChatMessage::create([
            'session_id' => $sessionId,
            'sender_id' => $user->id,
            'message' => $request->message
        ]);

        // Update last activity
        $session->updateActivity();

        // Broadcast pesan
        broadcast(new MessageSent($message->load('sender')))->toOthers();

        return response()->json([
            'status' => 'success',
            'message' => $message->load('sender')
        ]);
    }

    // Mengakhiri sesi chat
    public function endSession($sessionId)
    {
        $user = Auth::user();
        $session = LiveChatSession::find($sessionId);

        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Sesi tidak ditemukan']);
        }

        // Validasi akses
        if ($session->user_id !== $user->id && $session->admin_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $session->endSession();

        broadcast(new SessionEnded($session))->toOthers();

        return response()->json([
            'status' => 'success',
            'message' => 'Sesi chat telah diakhiri'
        ]);
    }

    // Mendapatkan pesan chat
    public function getMessages($sessionId)
    {
        $user = Auth::user();
        $session = LiveChatSession::find($sessionId);

        if (!$session) {
            return response()->json(['status' => 'error', 'message' => 'Sesi tidak ditemukan']);
        }

        // Validasi akses
        if ($session->user_id !== $user->id && $session->admin_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $messages = $session->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'messages' => $messages,
            'session' => $session
        ]);
    }

    // Admin: Mendapatkan daftar antrian
    public function getQueue()
    {
        $admin = Auth::user();
        
        // if (!$admin->hasRole('admin')) {
        //     return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        // }

        $waitingSessions = LiveChatSession::waiting()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'queue' => $waitingSessions
        ]);
    }


    public function getActiveSessions()
{
    // Ambil sesi yang sedang aktif
    $activeSessions = LiveChatSession::where('status', 'active')
        ->with(['user', 'admin']) // mengambil data user dan admin
        ->orderBy('started_at', 'desc')
        ->get();

    return view('admin.live-chat-admin', [
        'activeSessions' => $activeSessions,
        
    ]);
}


    // Admin: Mendapatkan riwayat chat
    public function getChatHistory()
    {
        $admin = Auth::user();
        
        // if (!$admin->hasRole('admin')) {
        //     return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        // }

        $history = LiveChatSession::where('status', 'ended')
            ->with(['user', 'admin'])
            ->withCount('messages')
            ->orderBy('ended_at', 'desc')
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'history' => $history
        ]);
    }

    // Admin: Menghapus riwayat chat
    public function deleteHistory($sessionId)
    {
        $admin = Auth::user();
        
        // if (!$admin->hasRole('admin')) {
        //     return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        // }

        $session = LiveChatSession::find($sessionId);
        
        if (!$session || $session->status !== 'ended') {
            return response()->json([
                'status' => 'error',
                'message' => 'Sesi tidak ditemukan atau masih aktif'
            ]);
        }

        $session->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Riwayat chat berhasil dihapus'
        ]);
    }

    // Cek status sesi user
    public function checkUserSession()
    {
        $user = Auth::user();
        
        $session = LiveChatSession::where('user_id', $user->id)
            ->whereIn('status', ['waiting', 'active'])
            ->with('admin')
            ->first();

        return response()->json([
            'status' => 'success',
            'session' => $session
        ]);
    }
}