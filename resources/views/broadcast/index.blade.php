<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Broadcast') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                <div class="px-6 py-6 text-gray-900 dark:text-gray-100 space-y-6">

                    {{-- Pesan Status --}}
                    @if(session('success'))
                        <div class="bg-green-600 text-white px-4 py-3 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('warning'))
                        <div class="bg-yellow-600 text-white px-4 py-3 rounded-lg">
                            {{ session('warning') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-600 text-white px-4 py-3 rounded-lg">
                            {{ session('error') }}
                        </div>
                        @if(session('error_detail'))
                            <div class="mt-2 text-sm text-red-300">
                                {{ session('error_detail') }}
                            </div>
                        @endif
                    @endif

                    {{-- Tombol Buat Broadcast --}}
                    <div class="flex flex-wrap gap-4 mb-6">
                        <a href="{{ route('broadcast.create') }}"
                           class="bg-blue-600 text-white py-2 px-4 rounded-lg shadow-md hover:bg-blue-500 transition duration-300 ease-in-out">
                            + Buat Broadcast Baru
                        </a>
                    </div>

                    {{-- Tabel Daftar Broadcast --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-800">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">ID</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">Judul</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">Pesan</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">Gambar</th>  
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">Dibuat Pada</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-800 dark:text-gray-200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($broadcasts as $b)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                            {{ $b->id }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                            {{ $b->title }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                            {{ Str::limit($b->message, 100) }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                            @if($b->image)
                                                <img src="{{ asset('storage/' . $b->image) }}" alt="Gambar Broadcast" class="w-16 h-16 object-cover rounded-lg">
                                            @else
                                                <span class="text-gray-500">Tidak ada gambar</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                                            {{ $b->created_at->format('d-m-Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                            <div class="flex space-x-2">
                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('broadcast.edit', $b->id) }}"
                                                   class="bg-yellow-600 text-white py-1 px-3 rounded-lg text-xs font-semibold hover:bg-yellow-500 transition duration-200 ease-in-out">
                                                    Edit
                                                </a>

                                                {{-- Form Delete --}}
                                                <form action="{{ route('broadcast.destroy', $b->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus broadcast ini?');"
                                                      class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="bg-red-600 text-white py-1 px-3 rounded-lg text-xs font-semibold hover:bg-red-500 transition duration-200 ease-in-out">
                                                        Hapus
                                                    </button>
                                                </form>

                                                {{-- Tombol Kirim WA --}}
                                                <a href="{{ route('broadcast.send', $b->id) }}"
                                                   class="bg-green-600 text-white py-1 px-3 rounded-lg text-xs font-semibold hover:bg-green-500 transition duration-200 ease-in-out"
                                                   onclick="return confirm('Kirim broadcast ini via WhatsApp?')">
                                                    Kirim
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($broadcasts->hasPages())
                        <div class="mt-4">
                            {{ $broadcasts->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
