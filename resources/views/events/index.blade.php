<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Event</h2>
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
                    <form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama event"
                            class="border-gray-300 rounded-md shadow-sm text-sm w-56">
                        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua status</option>
                            @foreach (\App\Models\Event::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-primary-button>Cari</x-primary-button>
                    </form>

                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('events.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        + Tambah Event
                    </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Event</th>
                                <th class="px-4 py-3">Klien</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Lokasi</th>
                                <th class="px-4 py-3">Anggaran</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($events as $event)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $event->name }}</td>
                                <td class="px-4 py-3">{{ $event->client->name }}</td>
                                <td class="px-4 py-3">{{ $event->event_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $event->location }}</td>
                                <td class="px-4 py-3">{{ \App\Support\CurrencyFormatter::rupiah($event->budget_limit) }}</td>
                                <td class="px-4 py-3">{{ $event->status_label }}</td>
                                <td class="px-4 py-3 flex gap-3">
                                    <a href="{{ route('events.show', $event) }}"
                                        class="text-gray-700 hover:underline">Detail</a>
                                    @if (auth()->user()->role === 'admin')
                                    <a href="{{ route('events.edit', $event) }}"
                                        class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('events.destroy', $event) }}"
                                        onsubmit="return confirm('Yakin hapus event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data event.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $events->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>