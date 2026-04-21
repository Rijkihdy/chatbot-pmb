<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{sessionId}', function ($user, $sessionId) {
    $session = \App\Models\LiveChatSession::find($sessionId);
    return $session && ($session->user_id === $user->id || $session->admin_id === $user->id);
});

Broadcast::channel('admin.queue', function ($user) {
    return $user->hasRole('Admin');
});