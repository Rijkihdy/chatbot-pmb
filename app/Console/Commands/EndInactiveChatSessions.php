<?php

// app/Console/Commands/EndInactiveChatSessions.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LiveChatSession;
use App\Events\SessionEnded;
use Carbon\Carbon;

class EndInactiveChatSessions extends Command
{
    protected $signature = 'chat:end-inactive';
    protected $description = 'End inactive chat sessions after 2 minutes of inactivity';

    public function handle()
    {
        $inactiveSessions = LiveChatSession::where('status', 'active')
            ->where('last_activity', '<', Carbon::now()->subMinutes(2))
            ->get();

        $count = 0;
        foreach ($inactiveSessions as $session) {
            $session->endSession();
            broadcast(new SessionEnded($session))->toOthers();
            $count++;
        }

        $this->info("Ended {$count} inactive chat sessions.");
    }
}

// Tambahkan ke app/Console/Kernel.php dalam method schedule():
/*
protected function schedule(Schedule $schedule)
{
    $schedule->command('chat:end-inactive')->everyMinute();
}
*/