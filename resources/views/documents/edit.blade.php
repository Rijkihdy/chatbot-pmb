<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Dokumen') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <!-- Container -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Form untuk Edit Dokumen -->
                    <form action="{{ route('documents.update', $document->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Fieldset untuk Nama Dokumen dan Isi Dokumen -->
                        <fieldset class="border-2 border-gray-300 dark:border-gray-600 p-4 rounded-md">
                            <legend class="text-lg font-semibold text-gray-700 dark:text-gray-200">Form Edit Dokumen</legend>

                            <!-- Nama Dokumen Input -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Dokumen</label>
                                <input type="text" name="title" id="title" value="{{ $document->title }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:focus:ring-blue-500" required>
                            </div>

                            <!-- Isi Dokumen Textarea yang Lebih Lebar dan Tinggi -->
                            <div class="mb-6">
                                <label for="content" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Isi Dokumen</label>
                                <textarea name="content" id="content" class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600 dark:focus:ring-blue-500 h-48" required>{{ $document->content }}</textarea>
                            </div>

                        </fieldset>

                        <!-- Tombol Update dan Batal -->
                        <div class="flex justify-end space-x-4 mt-4">
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md font-semibold shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                                Update
                            </button>
                            <a href="{{ route('documents.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md font-semibold shadow-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 text-sm">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
