<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Testimoni Mahasiswa Fakultas Teknik') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- 1. Pengantar Testimoni -->
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-8">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4">
                    Cerita & Pengalaman dari Mahasiswa Fakultas Teknik
                </h3>
                <div class="space-y-4">
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Fakultas Teknik Universitas Suryakancana telah menjadi tempat belajar dan berkembang
                        bagi banyak mahasiswa dari berbagai latar belakang.
                        Lingkungan akademik yang suportif, dosen yang kompeten,
                        serta pembelajaran yang aplikatif menjadi pengalaman berharga bagi mereka.
                    </p>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                        Berikut beberapa testimoni dari mahasiswa dan alumni Fakultas Teknik
                        mengenai pengalaman mereka selama menempuh pendidikan.
                    </p>
                </div>
            </div>

            <!-- 2. Testimoni Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Testimoni 1 -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4 italic">
                        “Perkuliahan di Teknik Informatika UNSUR tidak hanya fokus pada teori,
                        tapi juga banyak praktik dan proyek yang membuat saya lebih siap menghadapi dunia kerja.”
                    </p>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100">
                            Randi Pratama
                        </h4>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Mahasiswa Teknik Informatika
                        </span>
                    </div>
                </div>

                <!-- Testimoni 2 -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4 italic">
                        “Dosen-dosen di Teknik Sipil sangat terbuka untuk diskusi.
                        Kami sering dibimbing dalam proyek lapangan dan studi kasus nyata.”
                    </p>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100">
                            Dwi Lestari
                        </h4>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Mahasiswa Teknik Sipil
                        </span>
                    </div>
                </div>

                <!-- Testimoni 3 -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4 italic">
                        “Teknik Industri UNSUR mengajarkan saya cara berpikir sistematis
                        dan memahami proses industri secara menyeluruh.”
                    </p>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100">
                            Ahmad Fauzi
                        </h4>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Alumni Teknik Industri
                        </span>
                    </div>
                </div>

                <!-- Testimoni 4 -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4 italic">
                        “Fasilitas laboratorium terus berkembang dan sangat membantu
                        proses pembelajaran, terutama untuk mata kuliah praktikum.”
                    </p>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100">
                            Siti Nurhaliza
                        </h4>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Mahasiswa Fakultas Teknik
                        </span>
                    </div>
                </div>

                <!-- Testimoni 5 -->
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                    <p class="text-gray-600 dark:text-gray-300 mb-4 italic">
                        “Lingkungan kampusnya nyaman dan mendukung untuk belajar.
                        Banyak kegiatan akademik dan non-akademik yang bisa diikuti.”
                    </p>
                    <div class="mt-4">
                        <h4 class="font-semibold text-gray-800 dark:text-gray-100">
                            Rizky Maulana
                        </h4>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Alumni Fakultas Teknik
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
