<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Invoice {{ $invoice->invoice_number }}
            </h2>
            <a href="{{ route('events.show', $invoice->event) }}"
                class="text-sm text-gray-600 hover:underline print:hidden">&larr; Kembali ke event</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded-md print:hidden">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <div class="text-2xl font-bold text-gray-900">INVOICE</div>
                        <div class="text-sm text-gray-500">{{ $invoice->invoice_number }}</div>
                    </div>
                    <div class="text-right text-sm">
                        <div class="text-gray-500">Tanggal terbit</div>
                        <div class="font-medium">{{ $invoice->issued_at?->format('d F Y') ?? '-' }}</div>
                        <div class="mt-2">
                            <span @class([ 'px-3 py-1 rounded-full text-xs font-semibold' , 'bg-green-100 text-green-800'=> $invoice->status === 'paid',
                                'bg-yellow-100 text-yellow-800' => $invoice->status !== 'paid',
                                ])>
                                {{ $invoice->status === 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div>
                        <div class="text-gray-500">Ditagihkan kepada</div>
                        <div class="font-medium text-gray-900">{{ $invoice->event->client->name }}</div>
                        <div>{{ $invoice->event->client->company }}</div>
                        <div>{{ $invoice->event->client->email }}</div>
                    </div>
                    <div>
                        <div class="text-gray-500">Event</div>
                        <div class="font-medium text-gray-900">{{ $invoice->event->name }}</div>
                        <div>{{ $invoice->event->event_date->format('d F Y') }}</div>
                        <div>{{ $invoice->event->location }}</div>
                    </div>
                </div>

                <table class="min-w-full text-sm text-left mb-6">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Item</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3 text-right">Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($invoice->event->budgets as $budget)
                        <tr>
                            <td class="px-4 py-3">{{ $budget->item_name }}</td>
                            <td class="px-4 py-3">
                                {{ $budget->quantity }} {{ $budget->vendor->type === 'stage' ? 'jam' : 'porsi' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ \App\Support\CurrencyFormatter::rupiah($budget->cost) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="ml-auto w-full sm:w-72 text-sm space-y-1">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span>{{ \App\Support\CurrencyFormatter::rupiah($invoice->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Margin ({{ $invoice->margin_percent }}%)</span>
                        <span>{{ \App\Support\CurrencyFormatter::rupiah($invoice->total - $invoice->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between border-t pt-2 text-base font-bold text-gray-900">
                        <span>Total</span>
                        <span>{{ \App\Support\CurrencyFormatter::rupiah($invoice->total) }}</span>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 print:hidden">
                <button type="button" onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-xs font-semibold uppercase rounded-md hover:bg-gray-700">
                    Cetak
                </button>

                @if (auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('invoices.update', $invoice) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $invoice->status === 'paid' ? 'unpaid' : 'paid' }}">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-semibold uppercase rounded-md hover:bg-indigo-500">
                        {{ $invoice->status === 'paid' ? 'Tandai Belum Bayar' : 'Tandai Lunas' }}
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>