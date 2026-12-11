<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $event->name }}</h2>
            <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Klien</dt>
                        <dd class="font-medium text-gray-900">
                            {{ $event->client->name }}
                            @if ($event->client->company)
                            <span class="text-gray-500">({{ $event->client->company }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Status</dt>
                        <dd class="font-medium text-gray-900">{{ $event->status_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Tanggal</dt>
                        <dd class="font-medium text-gray-900">{{ $event->event_date->format('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Lokasi</dt>
                        <dd class="font-medium text-gray-900">{{ $event->location }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Anggaran Produksi</dt>
                        <dd class="font-medium text-gray-900">
                            {{ \App\Support\CurrencyFormatter::rupiah($event->budget_limit) }}
                        </dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-gray-500">Konsep Acara</dt>
                        <dd class="text-gray-900">{{ $event->concept ?: '-' }}</dd>
                    </div>
                </dl>

                @if (auth()->user()->role === 'admin')
                <div class="mt-6">
                    <a href="{{ route('events.edit', $event) }}"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        Edit Event
                    </a>
                </div>
                @endif
            </div>

            {{-- ===================== RUNDOWN ===================== --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4">Rundown Acara</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Waktu</th>
                                <th class="px-4 py-3">Kegiatan</th>
                                <th class="px-4 py-3">Keterangan</th>
                                @if (auth()->user()->role === 'admin')
                                <th class="px-4 py-3">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($event->rundowns as $rundown)
                            <tr>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ substr($rundown->start_time, 0, 5) }} - {{ substr($rundown->end_time, 0, 5) }}
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $rundown->title }}</td>
                                <td class="px-4 py-3">{{ $rundown->description ?: '-' }}</td>
                                @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3 flex gap-3">
                                    <a href="{{ route('rundowns.edit', $rundown) }}"
                                        class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('rundowns.destroy', $rundown) }}"
                                        onsubmit="return confirm('Hapus kegiatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada rundown.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('events.rundowns.store', $event) }}"
                    class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-3 items-start border-t pt-4">
                    @csrf
                    <div>
                        <x-input-label for="start_time" value="Mulai" />
                        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
                            :value="old('start_time')" required />
                        <x-input-error :messages="$errors->get('start_time')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="end_time" value="Selesai" />
                        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
                            :value="old('end_time')" required />
                        <x-input-error :messages="$errors->get('end_time')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="title" value="Kegiatan" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                            :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="description" value="Keterangan" />
                        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                            :value="old('description')" />
                    </div>
                    <div class="sm:col-span-4">
                        <x-primary-button>+ Tambah Rundown</x-primary-button>
                    </div>
                </form>
                @endif
            </div>

            {{-- ===================== ANGGARAN VENDOR ===================== --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4">Anggaran Produksi</h3>

                {{-- Ringkasan --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm mb-3">
                    <div>
                        <div class="text-gray-500">Batas Anggaran</div>
                        <div class="font-semibold">{{ \App\Support\CurrencyFormatter::rupiah($summary['limit']) }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Terpakai</div>
                        <div class="font-semibold">{{ \App\Support\CurrencyFormatter::rupiah($summary['total']) }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Sisa</div>
                        <div class="font-semibold">{{ \App\Support\CurrencyFormatter::rupiah($summary['remaining']) }}</div>
                    </div>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-3 mb-6">
                    <div @class([ 'h-3 rounded-full' , 'bg-green-500'=> $summary['percent'] < 80, 'bg-yellow-500'=> $summary['percent'] >= 80 && $summary['percent'] < 100, 'bg-red-500'=> $summary['percent'] >= 100,
                                ])
                                style="width: {{ $summary['percent'] }}%"></div>
                </div>

                {{-- Peringatan dari BudgetExceededException --}}
                @if ($errors->has('budget'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md text-sm">
                    <strong>Ditolak:</strong> {{ $errors->first('budget') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Item</th>
                                <th class="px-4 py-3">Vendor</th>
                                <th class="px-4 py-3">Jumlah</th>
                                <th class="px-4 py-3">Biaya</th>
                                @if (auth()->user()->role === 'admin')
                                <th class="px-4 py-3">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($event->budgets as $budget)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $budget->item_name }}</td>
                                <td class="px-4 py-3">{{ $budget->vendor->name }}</td>
                                <td class="px-4 py-3">
                                <td class="px-4 py-3">
                                    {{ $budget->quantity }} {{ $budget->vendor->unit_label }}
                                </td>
                                </td>
                                <td class="px-4 py-3">{{ \App\Support\CurrencyFormatter::rupiah($budget->cost) }}</td>
                                @if (auth()->user()->role === 'admin')
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('budgets.destroy', $budget) }}"
                                        onsubmit="return confirm('Hapus item anggaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada vendor di anggaran ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('events.budgets.store', $event) }}"
                    class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 items-start border-t pt-4">
                    @csrf
                    <div>
                        <x-input-label for="vendor_id" value="Vendor" />
                        <select id="vendor_id" name="vendor_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">-- Pilih vendor --</option>
                            @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}" @selected((string) old('vendor_id')===(string) $vendor->id)>
                                {{ $vendor->name }} (per {{ $vendor->unit_label }})
                            </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('vendor_id')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="quantity" value="Jumlah (jam / porsi / m²)" />
                        <x-text-input id="quantity" name="quantity" type="number" min="1"
                            class="mt-1 block w-full" :value="old('quantity')" required />
                        <x-input-error :messages="$errors->get('quantity')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="item_name" value="Nama Item (opsional)" />
                        <x-text-input id="item_name" name="item_name" type="text"
                            class="mt-1 block w-full" :value="old('item_name')" />
                    </div>
                    <div class="sm:col-span-3">
                        <x-primary-button>+ Tambah ke Anggaran</x-primary-button>
                    </div>
                </form>
                @endif
            </div>
            {{-- ===================== INVOICE ===================== --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-4">Invoice</h3>

                @if ($errors->has('invoice'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md text-sm">
                    {{ $errors->first('invoice') }}
                </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Nomor</th>
                                <th class="px-4 py-3">Subtotal</th>
                                <th class="px-4 py-3">Margin</th>
                                <th class="px-4 py-3">Total Tagihan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($event->invoices as $invoice)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $invoice->invoice_number }}</td>
                                <td class="px-4 py-3">{{ \App\Support\CurrencyFormatter::rupiah($invoice->subtotal) }}</td>
                                <td class="px-4 py-3">{{ $invoice->margin_percent }}%</td>
                                <td class="px-4 py-3">{{ \App\Support\CurrencyFormatter::rupiah($invoice->total) }}</td>
                                <td class="px-4 py-3">{{ $invoice->status === 'paid' ? 'Lunas' : 'Belum bayar' }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('invoices.show', $invoice) }}"
                                        class="text-indigo-600 hover:underline">Lihat</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada invoice.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('events.invoices.store', $event) }}"
                    class="mt-6 flex flex-wrap items-end gap-3 border-t pt-4">
                    @csrf
                    <div>
                        <x-input-label for="margin_percent" value="Margin keuntungan (%)" />
                        <x-text-input id="margin_percent" name="margin_percent" type="number" min="0" max="100"
                            class="mt-1 block w-40" :value="old('margin_percent', 20)" required />
                        <x-input-error :messages="$errors->get('margin_percent')" class="mt-1" />
                    </div>
                    <x-primary-button>Buat Invoice dari Anggaran</x-primary-button>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>