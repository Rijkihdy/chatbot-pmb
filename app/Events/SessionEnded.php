<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\LiveChatSession;

class SessionEnded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $session;

    public function __construct(LiveChatSession $session)
    {
        $this->session = $session;
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('chat.' . $this->session->id),
            new PrivateChannel('admin.queue')
        ];
    }

    public function broadcastWith()
    {
        return [
            'session' => $this->session
        ];
    }
}