<div class="space-y-4">
    <div>
        <x-input-label for="client_id" value="Klien" />
        <select id="client_id" name="client_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">-- Pilih klien --</option>
            @foreach ($clients as $client)
            <option value="{{ $client->id }}"
                @selected((string) old('client_id', $event->client_id ?? '') === (string) $client->id)>
                {{ $client->name }}{{ $client->company ? ' - ' . $client->company : '' }}
            </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Nama Event" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $event->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="concept" value="Konsep Acara" />
        <textarea id="concept" name="concept" rows="3"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('concept', $event->concept ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('concept')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="event_date" value="Tanggal Acara" />
            <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full"
                :value="old('event_date', isset($event) ? $event->event_date->format('Y-m-d') : '')" required />
            <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="location" value="Lokasi" />
            <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
                :value="old('location', $event->location ?? '')" required />
            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="budget_limit" value="Anggaran Produksi (Rp)" />
            <x-text-input id="budget_limit" name="budget_limit" type="number" min="0" step="1000"
                class="mt-1 block w-full"
                :value="old('budget_limit', isset($event) ? (int) $event->budget_limit : '')" required />
            <x-input-error :messages="$errors->get('budget_limit')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                @foreach (\App\Models\Event::STATUSES as $value => $label)
                <option value="{{ $value }}"
                    @selected(old('status', $event->status ?? 'draft') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    </div>
</div>