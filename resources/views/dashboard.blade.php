<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Statistik jumlah data --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Klien</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['clients'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Vendor</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['vendors'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Total Event</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['events'] }}</div>
                </div>
            </div>

            {{-- Keuangan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Pendapatan (invoice lunas)</div>
                    <div class="text-2xl font-bold text-green-700">
                        {{ \App\Support\CurrencyFormatter::rupiah($stats['paid_revenue']) }}
                    </div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Belum dibayar klien</div>
                    <div class="text-2xl font-bold text-yellow-700">
                        {{ \App\Support\CurrencyFormatter::rupiah($stats['unpaid_total']) }}
                    </div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Keuntungan (dari invoice lunas)</div>
                    <div class="text-2xl font-bold text-indigo-700">
                        {{ \App\Support\CurrencyFormatter::rupiah($stats['realized_profit']) }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Event per status --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Event per Status</h3>
                    <ul class="space-y-3 text-sm">
                        @foreach (\App\Models\Event::STATUSES as $value => $label)
                        @php
                        $count = $stats['events_by_status'][$value] ?? 0;
                        $percent = $stats['events'] > 0 ? round($count / $stats['events'] * 100) : 0;
                        @endphp
                        <li>
                            <div class="flex justify-between">
                                <span>{{ $label }}</span>
                                <span class="font-medium">{{ $count }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                <div class="bg-indigo-500 h-2 rounded-full" @style(['width: ' . $percent . ' %'])></div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Event mendatang --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6 lg:col-span-2">
                    <h3 class="font-semibold text-gray-800 mb-4">Event Mendatang</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-4 py-3">Klien</th>
                                    <th class="px-4 py-3">Tanggal</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse ($stats['upcoming_events'] as $event)
                                <tr>
                                    <td class="px-4 py-3 font-medium">
                                        <a href="{{ route('events.show', $event) }}"
                                            class="text-indigo-600 hover:underline">{{ $event->name }}</a>
                                    </td>
                                    <td class="px-4 py-3">{{ $event->client->name }}</td>
                                    <td class="px-4 py-3">{{ $event->event_date->format('d M Y') }}</td>
                                    <td class="px-4 py-3">{{ $event->status_label }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                        Tidak ada event mendatang.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Peringatan anggaran --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Peringatan Anggaran (pemakaian 80% atau lebih)</h3>

                @forelse ($stats['budget_alerts'] as $row)
                <div class="flex items-center justify-between py-2 border-b last:border-0 text-sm">
                    <a href="{{ route('events.show', $row['event']) }}"
                        class="font-medium text-indigo-600 hover:underline">{{ $row['event']->name }}</a>
                    <span @class([ 'px-3 py-1 rounded-full text-xs font-semibold' , 'bg-yellow-100 text-yellow-800'=> $row['percent'] < 100, 'bg-red-100 text-red-800'=> $row['percent'] >= 100,
                            ])>
                            {{ $row['percent'] }}% terpakai
                            ({{ \App\Support\CurrencyFormatter::rupiah($row['used']) }}
                            dari {{ \App\Support\CurrencyFormatter::rupiah($row['event']->budget_limit) }})
                    </span>
                </div>
                @empty
                <p class="text-sm text-gray-500">Semua event masih aman dari batas anggaran.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>