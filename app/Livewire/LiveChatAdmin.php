<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\LiveChatSession;
use App\Models\LiveChatMessage;
use App\Events\MessageSent;

class LiveChatAdmin extends Component
{
    public $queue;
    public $activeSessions;
    public $history;

    public $activeTab = 'queue';

    public $showChatWindow = false;
    public $currentSessionId;
    public $currentSessionUserName = '';
    public $currentSessionMessages = [];
    public $newMessage = '';

    public function mount()
    {
        $this->refreshSessions();
    }

    public function refreshSessions()
    {
        $this->queue = LiveChatSession::with('user')->where('status','waiting')->get();
        $this->activeSessions = LiveChatSession::with('user')->where('status','active')->get();
        $this->history = LiveChatSession::with('user')->where('status','ended')->get();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function openChat($sessionId)
    {
        $this->currentSessionId = $sessionId;
        $session = LiveChatSession::with('user')->find($sessionId);
        if (!$session) return;

        $this->currentSessionUserName = $session->user->name;
        $this->currentSessionMessages = $session->messages()->orderBy('created_at','asc')->get()->toArray();
        $this->showChatWindow = true;
    }

    public function sendMessage()
    {
        if (!$this->newMessage || !$this->currentSessionId) return;

        $user = auth()->user();
        $message = LiveChatMessage::create([
            'session_id' => $this->currentSessionId,
            'sender_id'  => $user->id,
            'message'    => $this->newMessage,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        $this->currentSessionMessages[] = $message->toArray();
        $this->newMessage = '';
    }

    public function render()
    {
        return view('livewire.live-chat-admin');
    }
}
