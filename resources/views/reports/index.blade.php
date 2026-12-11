<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Event</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            {{-- Filter --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 print:hidden">
                <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <x-input-label for="from" value="Dari tanggal" />
                        <x-text-input id="from" name="from" type="date" class="mt-1 block"
                            :value="request('from')" />
                        <x-input-error :messages="$errors->get('from')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="to" value="Sampai tanggal" />
                        <x-text-input id="to" name="to" type="date" class="mt-1 block"
                            :value="request('to')" />
                        <x-input-error :messages="$errors->get('to')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 block border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">Semua status</option>
                            @foreach (\App\Models\Event::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(request('status')===$value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-1" />
                    </div>
                    <x-primary-button>Tampilkan</x-primary-button>
                    <a href="{{ route('reports.index') }}" class="text-sm text-gray-600 hover:underline py-2">Reset</a>
                    <button type="button" onclick="window.print()"
                        class="ml-auto inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                        Cetak
                    </button>
                </form>
            </div>

            {{-- Tabel rekap --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="text-sm text-gray-500 mb-4">
                    Periode:
                    {{ request('from') ? \Carbon\Carbon::parse(request('from'))->format('d M Y') : 'awal' }}
                    s/d
                    {{ request('to') ? \Carbon\Carbon::parse(request('to'))->format('d M Y') : 'sekarang' }}
                    &middot; {{ $rows->count() }} event
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Event</th>
                                <th class="px-4 py-3">Klien</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Biaya Vendor</th>
                                <th class="px-4 py-3 text-right">Total Tagihan</th>
                                <th class="px-4 py-3 text-right">Sudah Dibayar</th>
                                <th class="px-4 py-3 text-right">Keuntungan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($rows as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $row['event']->name }}</td>
                                <td class="px-4 py-3">{{ $row['event']->client->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $row['event']->event_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">{{ $row['event']->status_label }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($row['vendor_cost']) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($row['invoiced']) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($row['paid']) }}</td>
                                <td class="px-4 py-3 text-right font-medium text-indigo-700">
                                    {{ \App\Support\CurrencyFormatter::rupiah($row['profit']) }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                    Tidak ada data pada filter ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if ($rows->isNotEmpty())
                        <tfoot class="bg-gray-50 font-semibold text-gray-900">
                            <tr>
                                <td colspan="4" class="px-4 py-3">TOTAL</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($totals['vendor_cost']) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($totals['invoiced']) }}</td>
                                <td class="px-4 py-3 text-right">{{ \App\Support\CurrencyFormatter::rupiah($totals['paid']) }}</td>
                                <td class="px-4 py-3 text-right text-indigo-700">{{ \App\Support\CurrencyFormatter::rupiah($totals['profit']) }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>

                <p class="mt-4 text-xs text-gray-500">
                    Keuntungan dihitung dari invoice berstatus Lunas: total tagihan dikurangi biaya vendor.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>