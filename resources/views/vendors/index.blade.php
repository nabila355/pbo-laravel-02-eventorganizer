<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Vendor</h2>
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
                    <form method="GET" action="{{ route('vendors.index') }}" class="flex flex-wrap gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama vendor"
                            class="border-gray-300 rounded-md shadow-sm text-sm w-56">
                        <select name="type" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua tipe</option>
                            <option value="stage" @selected(request('type')==='stage' )>Panggung</option>
                            <option value="catering" @selected(request('type')==='catering' )>Katering</option>
                        </select>
                        <x-primary-button>Cari</x-primary-button>
                    </form>

                    @if (auth()->user()->role === 'admin')
                    <a href="{{ route('vendors.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        + Tambah Vendor
                    </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Tipe</th>
                                <th class="px-4 py-3">Tarif Dasar</th>
                                <th class="px-4 py-3">Kontak</th>
                                @if (auth()->user()->role === 'admin')
                                <th class="px-4 py-3">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($vendors as $vendor)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $vendor->name }}</td>
                                <td class="px-4 py-3">
                                    {{ $vendor->type === 'stage' ? 'Panggung (per jam)' : 'Katering (per porsi)' }}
                                </td>
                                <td class="px-4 py-3">{{ \App\Support\CurrencyFormatter::rupiah($vendor->base_rate) }}</td>
                                <td class="px-4 py-3">{{ $vendor->contact ?? '-' }}</td>
                                @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3 flex gap-3">
                                    <a href="{{ route('vendors.edit', $vendor) }}"
                                        class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('vendors.destroy', $vendor) }}"
                                        onsubmit="return confirm('Yakin hapus vendor ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data vendor.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $vendors->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>