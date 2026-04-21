<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\ChatbotLog;
use App\Models\Document;
use App\Models\Broadcast;
use App\Models\LiveChatSession;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // 1. Statistik ChatbotLog
        // =========================

        $totalChatbotLogs = ChatbotLog::count();

        $logsPerHari = ChatbotLog::selectRaw('DATE(created_at) AS tanggal, COUNT(*) AS total')
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'), 'asc')
            ->get();

        $avgResponseTime = ChatbotLog::avg('response_time');

        $jumlahHariIni  = ChatbotLog::whereDate('created_at', Carbon::today())->count();
        $jumlahKemarin  = ChatbotLog::whereDate('created_at', Carbon::yesterday())->count();
        $growthChatbot  = ($jumlahKemarin > 0)
            ? round((($jumlahHariIni - $jumlahKemarin) / $jumlahKemarin) * 100, 2)
            : null;


        // ====================
        // 2. Statistik Document
        // ====================

        $totalDocuments = Document::count();

        $documentPerBulan = Document::selectRaw('DATE_FORMAT(created_at, "%Y-%m") AS bulan, COUNT(*) AS total')
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();

        $docsHariIni = Document::whereDate('created_at', Carbon::today())->count();


        // ===================
        // 3. Statistik Broadcast
        // ===================

        $totalBroadcasts = Broadcast::count();

        $broadcastPerBulan = Broadcast::selectRaw('DATE_FORMAT(created_at, "%Y-%m") AS bulan, COUNT(*) AS total')
            ->where('created_at', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get();


        // =========================
        // 4. Statistik Live Chat
        // =========================

        $liveChatPerStatus = LiveChatSession::select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->get();

        $avgDurasiDetik = LiveChatSession::whereNotNull('ended_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, ended_at)) AS avg_durasi')
            ->value('avg_durasi');

        $sesiPerHari = LiveChatSession::selectRaw('DATE(created_at) AS tanggal, COUNT(*) AS total')
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy(DB::raw('DATE(created_at)'), 'asc')
            ->get();


        // =========================
        // Kembalikan Semua Data ke View `dashboard-admin.blade.php`
        // =========================
        return view('dashboard-admin', [
            // Chatbot
            'totalChatbotLogs'  => $totalChatbotLogs,
            'logsPerHari'       => $logsPerHari,
            'avgResponseTime'   => $avgResponseTime,
            'jumlahHariIni'     => $jumlahHariIni,
            'jumlahKemarin'     => $jumlahKemarin,
            'growthChatbot'     => $growthChatbot,

            // Document
            'totalDocuments'   => $totalDocuments,
            'documentPerBulan' => $documentPerBulan,
            'docsHariIni'      => $docsHariIni,

            // Broadcast
            'totalBroadcasts'   => $totalBroadcasts,
            'broadcastPerBulan' => $broadcastPerBulan,

            // Live Chat
            'liveChatPerStatus' => $liveChatPerStatus,
            'avgDurasiDetik'    => $avgDurasiDetik,
            'sesiPerHari'       => $sesiPerHari,
        ]);
    }
}
