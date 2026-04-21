<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Dokumen') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                <div class="px-6 py-6 text-gray-900 dark:text-gray-100 space-y-6">

                    {{-- Pesan Status --}}
                    @if(session('status'))
                        <div class="bg-green-600 text-white px-4 py-3 rounded-lg">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('documents.create') }}"
                           class="bg-blue-600 text-white py-2 px-4 rounded-lg shadow hover:bg-blue-500 transition">
                            Tambah Dokumen
                        </a>

                        <!-- <a href="{{ route('documents.upsert') }}"
                           class="bg-green-600 text-white py-2 px-4 rounded-lg shadow hover:bg-green-500 transition">
                            Upsert Dokumen
                        </a> -->
                         <a href="{{ route('documents.reset') }}"
                           class="bg-green-700 text-white py-2 px-4 rounded-lg shadow hover:bg-green-500 transition">
                            Reset Index
                        </a>
                    </div>

                    {{-- Tabel Daftar Dokumen --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto border-collapse">
                            <thead>
                                <tr class="bg-gray-100 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        Judul
                                    </th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        Konten
                                    </th>
                                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $document)
                                    <tr class="border-t border-gray-200 dark:border-gray-600">
                                        <td class="px-4 py-3 text-sm">
                                            {{ $document->title }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            {{ Str::limit($document->content, 50) }}
                                        </td>
                                        <td class="px-4 py-3 text-sm space-x-2">
                                            <a href="{{ route('documents.edit', $document->id) }}"
                                               class="bg-yellow-500 text-white py-1 px-3 rounded-lg text-xs font-semibold hover:bg-yellow-400 transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('documents.destroy', $document->id) }}"
                                                  method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="bg-red-600 text-white py-1 px-3 rounded-lg text-xs font-semibold hover:bg-red-500 transition">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination (jika ada) --}}
                    @if(method_exists($documents, 'links'))
                        <div class="mt-4">
                            {{ $documents->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
