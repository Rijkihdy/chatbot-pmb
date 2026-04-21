{{-- resources/views/broadcast/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Broadcast (ID: ') . $broadcast->id . __(')') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-700 dark:text-gray-200">Judul:</h3>
                        <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $broadcast->title }}</p>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-700 dark:text-gray-200">Pesan:</h3>
                        <div class="mt-1 p-4 bg-gray-100 dark:bg-gray-700 rounded text-gray-900 dark:text-gray-100 whitespace-pre-wrap">
                            {{ $broadcast->message }}
                        </div>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-700 dark:text-gray-200">Dibuat pada:</h3>
                        <p class="mt-1 text-gray-900 dark:text-gray-100">{{ $broadcast->created_at->format('d-m-Y H:i:s') }}</p>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('broadcast.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
                            Kembali
                        </a>
                        <a href="{{ route('broadcast.edit', $broadcast->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded">
                            Edit
                        </a>
                        <a href="{{ route('broadcast.send', $broadcast->id) }}"
                           class="bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded"
                           onclick="return confirm('Kirim broadcast ini via WhatsApp?')">
                            Kirim WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
