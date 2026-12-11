<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Klien</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <form method="GET" action="{{ route('clients.index') }}" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama / perusahaan / email"
                            class="border-gray-300 rounded-md shadow-sm text-sm w-64">
                        <x-primary-button>Cari</x-primary-button>
                    </form>

                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('clients.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        + Tambah Klien
                    </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Perusahaan</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Telepon</th>
                                <th class="px-4 py-3">Jumlah Event</th>
                                @if (auth()->user()->role === 'admin')
                                <th class="px-4 py-3">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($clients as $client)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $client->name }}</td>
                                <td class="px-4 py-3">{{ $client->company ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $client->email ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $client->phone ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $client->events_count }}</td>
                                @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3 flex gap-3">
                                    <a href="{{ route('clients.edit', $client) }}"
                                        class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}"
                                        onsubmit="return confirm('Yakin hapus klien ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data klien.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $clients->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>