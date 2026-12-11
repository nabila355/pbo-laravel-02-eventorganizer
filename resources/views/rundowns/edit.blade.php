<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Rundown</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('rundowns.update', $rundown) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="start_time" value="Mulai" />
                            <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
                                :value="old('start_time', substr($rundown->start_time, 0, 5))" required />
                            <x-input-error :messages="$errors->get('start_time')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="end_time" value="Selesai" />
                            <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
                                :value="old('end_time', substr($rundown->end_time, 0, 5))" required />
                            <x-input-error :messages="$errors->get('end_time')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="title" value="Kegiatan" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                            :value="old('title', $rundown->title)" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Keterangan" />
                        <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                            :value="old('description', $rundown->description)" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Perbarui</x-primary-button>
                        <a href="{{ route('events.show', $rundown->event_id) }}"
                            class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>