<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Broadcast (ID: ') . $broadcast->id . __(')') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{-- Tampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="bg-red-500 text-white p-4 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Edit Broadcast --}}
                    <form action="{{ route('broadcast.update', $broadcast->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <fieldset class="border-2 border-gray-300 dark:border-gray-600 p-4 rounded-md">
                            <legend class="text-lg font-semibold text-gray-700 dark:text-gray-200">Form Edit Broadcast</legend>

                            <div class="mb-4">
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                    Judul Broadcast
                                </label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       value="{{ old('title', $broadcast->title) }}"
                                       maxlength="64"
                                       required
                                       class="block w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>

                            <div class="mb-4">
                                <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                    Pesan Broadcast
                                </label>
                                <textarea name="message"
                                          id="message"
                                          rows="5"
                                          required
                                          class="block w-full border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('message', $broadcast->message) }}</textarea>
                            </div>

                            {{-- Menampilkan gambar saat ini jika ada --}}
                            @if($broadcast->image)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                        Gambar Broadcast Saat Ini
                                    </label>
                                    <img src="{{ asset('storage/' . $broadcast->image) }}" alt="Gambar Broadcast" class="w-32 h-32 object-cover rounded-md mb-2">
                                    <p class="text-gray-600 dark:text-gray-400 text-sm">Klik untuk mengganti gambar jika diperlukan.</p>
                                </div>
                            @endif

                            {{-- Input file untuk gambar baru --}}
                            <div class="mb-4">
                                <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
                                    Unggah Gambar
                                </label>
                                <input type="file"
                                       name="image"
                                       id="image"
                                       accept="image/*"
                                       class="block w-full text-sm text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </div>

                            <div class="flex justify-end space-x-4 mt-4">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md font-semibold shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 text-sm">
                                    Update
                                </button>
                                <a href="{{ route('broadcast.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md font-semibold shadow-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 text-sm">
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
