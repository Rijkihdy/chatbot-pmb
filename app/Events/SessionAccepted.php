<?php

namespace App\Events;

use App\Models\LiveChatSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class SessionAccepted implements ShouldBroadcast
{
    use SerializesModels;

    public $session;

    public function __construct(LiveChatSession $session)
    {
        $this->session = $session;
    }

    public function broadcastOn()
    {
        return new Channel('livechat.session.' . $this->session->id);
    }

    public function broadcastWith()
    {
        return ['session' => $this->session];
    }
}
