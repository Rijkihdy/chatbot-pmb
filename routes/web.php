<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ChatbotLogController;
use App\Http\Controllers\BroadcastController;
use App\Http\Controllers\LiveChatController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Livewire\LiveChatAdmin;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Rute Dashboard Admin dan User
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    if (auth()->user()->hasRole('Admin')) {
        return redirect()->route('dashboard.admin');
    }
    return redirect()->route('dashboard.user');
})->name('dashboard');

// Route::middleware(['auth', 'verified'])->get('/dashboard-admin', function () {
//     return view('dashboard-admin');
// })->name('dashboard.admin');
Route::middleware(['auth', 'verified'])->get('/prodi', function () {
    return view('prodi');
})->name('prodi');
Route::middleware(['auth', 'verified'])->get('/umrah', function () {
    return view('umrah');
})->name('umrah');
Route::middleware(['auth', 'verified'])->get('/galeri', function () {
    return view('galeri');
})->name('galeri');
Route::middleware(['auth', 'verified'])->get('/testimoni', function () {
    return view('testimoni');
})->name('testimoni');

Route::middleware(['auth', 'verified'])
    ->get('/dashboard-admin', [DashboardController::class, 'index'])
    ->name('dashboard.admin');

// Route::middleware(['auth', 'verified'])->get('/dashboard-admin', [DashboardController::class, 'index'])
//     ->name('dashboard.admin');

Route::middleware(['auth', 'verified'])->get('/dashboard-user', function () {
    return view('dashboard-user');
})->name('dashboard.user');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware('auth')->group(function () {
    // Menampilkan daftar dokumen
    Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
    // Menampilkan form tambah dokumen
    Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
    // Menyimpan dokumen baru
    Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
    // Menampilkan form edit dokumen
    Route::get('documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    // Memperbarui dokumen
    Route::put('documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    // Menghapus dokumen
    Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    // Rute untuk Reset Index 
     Route::get('documents/upsert', [DocumentController::class, 'upsertToPinecone'])->name('documents.upsert');
      Route::get('documents/reset', [DocumentController::class, 'resetIndexAndUpsert'])->name('documents.reset');
});

Route::middleware('auth')->group(function () {
    // Menampilkan daftar broadcast
    Route::get('broadcast', [BroadcastController::class, 'index'])
         ->name('broadcast.index');

    // Menampilkan form tambah broadcast
    Route::get('broadcast/create', [BroadcastController::class, 'create'])
         ->name('broadcast.create');

    // Menyimpan broadcast baru
    Route::post('broadcast', [BroadcastController::class, 'store'])
         ->name('broadcast.store');

    // Menampilkan detail satu broadcast
    Route::get('broadcast/{broadcast}', [BroadcastController::class, 'show'])
         ->name('broadcast.show');

    // Menampilkan form edit broadcast
    Route::get('broadcast/{broadcast}/edit', [BroadcastController::class, 'edit'])
         ->name('broadcast.edit');

    // Memperbarui broadcast
    Route::put('broadcast/{broadcast}', [BroadcastController::class, 'update'])
         ->name('broadcast.update');

    // Menghapus broadcast
    Route::delete('broadcast/{broadcast}', [BroadcastController::class, 'destroy'])
         ->name('broadcast.destroy');

    // Men-trigger pengiriman broadcast via WhatsApp
    Route::get('broadcast/{broadcast}/send', [BroadcastController::class, 'send'])
         ->name('broadcast.send');
});


Route::middleware('auth')->group(function () {
    // User memulai sesi live chat
    Route::post('live-chat/start', [LiveChatController::class, 'startChat'])
        ->name('live-chat.start');

    // Admin menerima sesi chat dari antrian
    Route::post('live-chat/{sessionId}/accept', [LiveChatController::class, 'acceptChat'])
        ->name('live-chat.accept');

    // Mengirim pesan pada sesi chat
    Route::post('live-chat/{sessionId}/message', [LiveChatController::class, 'sendMessage'])
        ->name('live-chat.send-message');

    // Mengakhiri sesi chat
    Route::post('live-chat/{sessionId}/end', [LiveChatController::class, 'endSession'])
        ->name('live-chat.end');

    // Mendapatkan semua pesan di sesi chat
    Route::get('live-chat/{sessionId}/messages', [LiveChatController::class, 'getMessages'])
        ->name('live-chat.get-messages');

    // Admin: Mendapatkan daftar antrian sesi chat waiting
    Route::get('live-chat/queue', [LiveChatController::class, 'getQueue'])
        ->name('live-chat.queue');

    // Admin: Mendapatkan daftar sesi chat yang sedang aktif
    Route::get('live-chat/active-sessions', [LiveChatController::class, 'getActiveSessions'])
        ->name('live-chat.active-sessions');

    // Admin: Mendapatkan riwayat sesi chat yang sudah selesai
    Route::get('live-chat/history', [LiveChatController::class, 'getChatHistory'])
        ->name('live-chat.history');

    // Admin: Menghapus riwayat sesi chat tertentu
    Route::delete('live-chat/history/{sessionId}', [LiveChatController::class, 'deleteHistory'])
        ->name('live-chat.history.delete');

    // Cek status sesi aktif user (waiting atau active)
    Route::get('live-chat/check-session', [LiveChatController::class, 'checkUserSession'])
        ->name('live-chat.check-session');
    Route::get('live-chat/admin', [LiveChatController::class, 'showLiveChatAdmin'])
        ->name('live-chat.admin');
    Route::get('live-chat/admin/{sessionId}', [LiveChatController::class, 'showChatSession'])->name('live-chat.chatSession');
    Route::get('/live-chat/data', [LiveChatController::class, 'getChatData'])->name('live-chat.data');


});


// Chatbot Routes
Route::post('/chatbot/query', [ChatbotController::class, 'query']);
Route::get('/chatbot', function () {
    return view('chatbot');
})->name('chatbot');
Route::get('/chatbot/history', [ChatbotController::class, 'history'])
     ->name('chatbot.history');


Route::get('/logchatbots', [ChatbotLogController::class, 'index'])->name('logchatbots.index');
Route::delete('/logchatbots/{id}', [ChatbotLogController::class, 'destroy'])->name('logchatbots.destroy');

Broadcast::channel('chat.{sessionId}', function ($user, $sessionId) {
    $session = \App\Models\LiveChatSession::find($sessionId);
    return $session && ($session->user_id === $user->id || $session->admin_id === $user->id);
});

Broadcast::channel('admin.queue', function ($user) {
    return $user->hasRole('admin');
});

// Auth Routes
require __DIR__.'/auth.php';
