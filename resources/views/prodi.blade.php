<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Program Studi Fakultas Teknik UNSUR') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- 1. Informasi Fakultas Teknik -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    Tentang Fakultas Teknik
                </h3>
                <div class="space-y-4">
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Fakultas Teknik Universitas Suryakancana merupakan salah satu fakultas
                        yang berperan dalam pengembangan ilmu pengetahuan dan teknologi
                        melalui pendidikan tinggi berbasis rekayasa dan aplikasi.
                        Fakultas Teknik UNSUR berkomitmen mencetak lulusan yang kompeten,
                        berkarakter, dan siap bersaing di dunia kerja.
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Melalui proses pembelajaran yang terarah, didukung dosen profesional
                        serta fasilitas laboratorium, Fakultas Teknik UNSUR
                        mempersiapkan mahasiswa untuk mampu menghadapi tantangan
                        perkembangan teknologi dan kebutuhan industri.
                    </p>
                </div>
            </div>

            <!-- 2. Daftar Program Studi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Teknik Informatika -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <div class="text-center">
                        <span class="material-icons text-6xl text-blue-600 mb-4">
                            computer
                        </span>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            Teknik Informatika
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Program studi yang berfokus pada pengembangan perangkat lunak,
                            sistem informasi, kecerdasan buatan, dan teknologi komputasi
                            untuk mendukung transformasi digital.
                        </p>
                        <a href="https://ft.unsur.ac.id/prodi/teknik-informatika.html" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>

                <!-- Teknik Sipil -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <div class="text-center">
                        <span class="material-icons text-6xl text-blue-600 mb-4">
                            engineering
                        </span>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            Teknik Sipil
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Program studi yang mempelajari perencanaan, perancangan,
                            dan pengelolaan infrastruktur seperti gedung, jalan,
                            jembatan, dan bangunan sipil lainnya.
                        </p>
                        <a href="https://ft.unsur.ac.id/prodi/teknik-sipil.html" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>

                <!-- Teknik Industri -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <div class="text-center">
                        <span class="material-icons text-6xl text-blue-600 mb-4">
                            precision_manufacturing
                        </span>
                        <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            Teknik Industri
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-4">
                            Program studi yang mengintegrasikan ilmu teknik,
                            manajemen, dan sistem untuk meningkatkan efisiensi,
                            produktivitas, serta kualitas dalam dunia industri.
                        </p>
                       <a href="https://ft.unsur.ac.id/prodi/teknik-industri.html" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. Penjelasan Tambahan -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    Penjelasan Tambahan
                </h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Setiap program studi di Fakultas Teknik Universitas Suryakancana
                    dirancang untuk membekali mahasiswa dengan pengetahuan teoritis,
                    keterampilan praktis, serta sikap profesional.
                    Melalui Program Penerimaan Mahasiswa Baru (PMB),
                    Fakultas Teknik UNSUR membuka kesempatan bagi calon mahasiswa
                    untuk berkembang dan berkontribusi dalam bidang teknik
                    sesuai dengan minat dan potensi masing-masing.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
