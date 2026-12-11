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

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-500">
                Rundown dan anggaran vendor akan tampil di sini pada langkah berikutnya.
            </div>
        </div>
    </div>
</x-app-layout>