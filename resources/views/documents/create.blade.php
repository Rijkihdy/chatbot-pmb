<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Dokumen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <!-- Container  -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Form untuk menambah dokumen -->
                    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Fieldset untuk Nama Dokumen dan Isi Dokumen -->
                        <fieldset class="border-2 border-gray-300 dark:border-gray-600 p-4 rounded-md">
                            <legend class="text-lg font-semibold text-gray-700 dark:text-gray-200">Form Tambah Dokumen</legend>

                            <!-- Nama Dokumen Input -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Dokumen</label>
                                <input type="text" name="title" id="title" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:focus:ring-blue-500" required>
                            </div>

                            <!-- Isi Dokumen Textarea -->
                            <div class="mb-6">
                                <label for="content" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Isi Dokumen</label>
                                <textarea name="content" id="content" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:focus:ring-blue-500"></textarea>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Opsional jika Anda mengunggah PDF; jika diisi bersama PDF, teks manual akan digabung.</p>
                            </div>

                            <!-- Unggah File PDF (Opsional) -->
                            <div class="mb-6">
                                <label for="pdf_file" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Unggah File PDF (opsional)</label>
                                <input type="file" name="pdf_file" id="pdf_file" accept="application/pdf" class="mt-1 block w-full text-sm text-gray-900 bg-white border border-gray-300 rounded-md cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Jika diunggah, server akan melakukan OCR/extract teks lalu menyimpan dan upsert ke vektor DB.</p>
                            </div>

                            <!-- Tombol Simpan dan Batal di dalam fieldset dengan ukuran kecil -->
                            <div class="flex justify-end space-x-4 mt-4">
                                <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded-md font-semibold shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                                    Tambah Dokumen
                                </button>
                                <a href="{{ route('documents.index') }}" class="px-3 py-1 bg-gray-500 text-white rounded-md font-semibold shadow-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 text-sm">
                                    Batal
                                </a>
                            </div>
                        </fieldset>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
