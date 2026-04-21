<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Statistik') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- CARD -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Card: Total Chatbot Logs --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border-l-4 border-green-600">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Total Chatbot Logs</h3>
                    <p class="mt-4 text-4xl font-bold text-green-600">{{ $totalChatbotLogs }}</p>
                </div>

                {{-- Card: Total Dokumen --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border-l-4 border-blue-600">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Total Dokumen</h3>
                    <p class="mt-4 text-4xl font-bold text-blue-600">{{ $totalDocuments }}</p>
                </div>

                {{-- Card: Total Broadcast --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border-l-4 border-indigo-600">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Total Broadcast</h3>
                    <p class="mt-4 text-4xl font-bold text-indigo-600">{{ $totalBroadcasts }}</p>
                </div>

                {{-- Card: Total Live Chat Sessions --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border-l-4 border-yellow-600">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Total Live Chat Sessions</h3>
                    <p class="mt-4 text-4xl font-bold text-yellow-600">{{ $liveChatPerStatus->sum('total') }}</p>
                </div>

                {{-- Card: Dokumen Terupload Hari Ini --}}
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border-l-4 border-green-600">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300">Dokumen Terupload Hari Ini</h3>
                    <p class="mt-4 text-4xl font-bold {{ $docsHariIni > 0 ? 'text-green-600' : 'text-gray-500 dark:text-gray-400' }}">
                        {{ $docsHariIni }}
                    </p>
                </div>
            </div>

            <!--STATISTIK CHATBOT RINCI -->
            <div class="space-y-4">
                <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">Statistik Chatbot (7 Hari Terakhir)</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Tabel: Jumlah Log Per Hari --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Jumlah Log Per Hari</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">Tanggal</th>
                                        <th class="px-4 py-2">Total Log</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($logsPerHari as $row)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($row->tanggal)->format('d M, Y') }}</td>
                                            <td class="px-4 py-2 font-semibold">{{ $row->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Rata‐Rata Response Time --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Rata‐Rata Response Time</h4>
                        <p class="text-4xl font-bold text-blue-600">
                            @if($avgResponseTime)
                                {{ gmdate('H:i:s', intval($avgResponseTime)) }} (hh:mm:ss)
                            @else
                                N/A
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Format jam:menit:detik</p>
                    </div>

                    {{-- Perbandingan Hari Ini vs Kemarin (Growth %) --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 lg:col-span-2">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Perbandingan Hari Ini vs Kemarin</h4>
                        <div class="flex flex-wrap gap-8">
                            <div class="flex flex-col items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Hari Ini</span>
                                <span class="text-3xl font-bold text-green-600">{{ $jumlahHariIni }}</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Kemarin</span>
                                <span class="text-3xl font-bold text-yellow-600">{{ $jumlahKemarin }}</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Growth (%)</span>
                                @if($growthChatbot !== null)
                                    <span class="text-3xl font-bold {{ $growthChatbot >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $growthChatbot >= 0 ? '+' : '' }}{{ $growthChatbot }}%
                                    </span>
                                @else
                                    <span class="text-3xl font-bold text-gray-500 dark:text-gray-400">N/A</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK DOKUMEN RINCI -->
            <div class="space-y-4">
                <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">Statistik Dokumen</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Tabel: Dokumen Per Bulan --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Jumlah Dokumen Per Bulan (6 Bulan Terakhir)</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">Bulan</th>
                                        <th class="px-4 py-2">Total Dokumen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documentPerBulan as $row)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="px-4 py-2">{{ \Carbon\Carbon::createFromFormat('Y-m', $row->bulan)->format('M Y') }}</td>
                                            <td class="px-4 py-2 font-semibold">{{ $row->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Card: Dokumen Terupload Hari Ini --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 lg:col-span-2">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Dokumen Terupload Hari Ini</h4>
                        <p class="text-4xl font-bold {{ $docsHariIni > 0 ? 'text-green-600' : 'text-gray-500 dark:text-gray-400' }}">
                            {{ $docsHariIni }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- STATISTIK BROADCAST RINCI -->
            <div class="space-y-4">
                <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">Statistik Broadcast</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Tabel: Broadcast Per Bulan --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Jumlah Broadcast Per Bulan (6 Bulan Terakhir)</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">Bulan</th>
                                        <th class="px-4 py-2">Total Broadcast</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($broadcastPerBulan as $row)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="px-4 py-2">{{ \Carbon\Carbon::createFromFormat('Y-m', $row->bulan)->format('M Y') }}</td>
                                            <td class="px-4 py-2 font-semibold">{{ $row->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK LIVE CHAT RINCI -->
            <div class="space-y-4 mb-12">
                <h3 class="text-2xl font-semibold text-gray-700 dark:text-gray-300">Statistik Live Chat</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- Tabel: Live Chat Per Status --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Jumlah Sesi per Status</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">Status</th>
                                        <th class="px-4 py-2">Total Sesi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($liveChatPerStatus as $row)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="px-4 py-2">{{ ucfirst($row->status) }}</td>
                                            <td class="px-4 py-2 font-semibold">{{ $row->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Card: Rata‐Rata Durasi Sesi --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Rata‐Rata Durasi Sesi (Hanya yang Selesai)</h4>
                        <p class="text-4xl font-bold text-red-600">
                            @if($avgDurasiDetik)
                                {{ gmdate('H:i:s', intval($avgDurasiDetik)) }} (hh:mm:ss)
                            @else
                                N/A
                            @endif
                        </p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Format jam:menit:detik</p>
                    </div>

                    {{-- Tabel: Sesi Per Hari --}}
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 lg:col-span-2">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Jumlah Sesi Per Hari (7 Hari Terakhir)</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                                <thead class="bg-gray-100 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-2">Tanggal</th>
                                        <th class="px-4 py-2">Total Sesi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sesiPerHari as $row)
                                        <tr class="border-b border-gray-200 dark:border-gray-700">
                                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($row->tanggal)->format('d M, Y') }}</td>
                                            <td class="px-4 py-2 font-semibold">{{ $row->total }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
