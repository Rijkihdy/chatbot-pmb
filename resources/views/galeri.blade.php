<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Fakultas Teknik Universitas Suryakancana') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- 1. Tentang Fakultas Teknik -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                     Mengapa Fakultas Teknik?
                </h3>
                <div class="space-y-4">
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Fakultas Teknik Universitas Suryakancana hadir sebagai wadah bagi
                        generasi muda yang ingin berkembang di bidang teknologi,
                        rekayasa, dan sistem industri.
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Proses pembelajaran dirancang agar mahasiswa tidak hanya memahami teori,
                        tetapi juga siap menerapkan ilmu di dunia nyata melalui praktikum,
                        proyek, dan kegiatan akademik yang aplikatif.
                    </p>
                </div>
            </div>

            <!-- 2. Program Studi -->
<!-- 2. Program Studi -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Teknik Informatika -->
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden text-center">
        <img 
            src="{{ asset('images/ti.jpg') }}" 
            alt="Teknik Informatika"
            class="w-full h-48 object-cover"
        >
        <div class="p-6">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                Teknik Informatika
            </h3>
            <p class="text-gray-600 dark:text-gray-300">
                Mempelajari pengembangan perangkat lunak, sistem cerdas, jaringan,
                dan teknologi informasi.
            </p>
        </div>
    </div>

    <!-- Teknik Sipil -->
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden text-center">
        <img 
            src="{{ asset('images/sipil.jpg') }}" 
            alt="Teknik Sipil"
            class="w-full h-48 object-cover"
        >
        <div class="p-6">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                Teknik Sipil
            </h3>
            <p class="text-gray-600 dark:text-gray-300">
                Berfokus pada perencanaan, pembangunan, dan pengelolaan infrastruktur
                berkelanjutan.
            </p>
        </div>
    </div>

    <!-- Teknik Industri -->
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden text-center">
        <img 
            src="{{ asset('images/industri.jpg') }}" 
            alt="Teknik Industri"
            class="w-full h-48 object-cover"
        >
        <div class="p-6">
            <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-2">
                Teknik Industri
            </h3>
            <p class="text-gray-600 dark:text-gray-300">
                Mempelajari sistem industri, manajemen produksi,
                dan optimasi proses bisnis.
            </p>
        </div>
    </div>

</div>


            <!-- 3. Pengembangan Akademik -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    Pengembangan Akademik
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Kurikulum Berbasis Industri
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Kurikulum dirancang agar selaras dengan kebutuhan dunia kerja dan teknologi terkini.
                        </p>
                    </div>

                    <div class="bg-gray-100 dark:bg-gray-700 rounded-xl p-6">
                        <h4 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Fasilitas & Laboratorium
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Didukung dengan laboratorium dan fasilitas pembelajaran yang terus dikembangkan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
