<div class="space-y-4">
    <div>
        <x-input-label for="name" value="Nama Vendor" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $vendor->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="type" value="Tipe Vendor" />
        <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">-- Pilih tipe --</option>
            @foreach (\App\Models\Vendor::TYPES as $value => $info)
            <option value="{{ $value }}" @selected(old('type', $vendor->type ?? '') === $value)>
                {{ $info['label'] }} (tarif per {{ $info['unit'] }})
            </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="base_rate" value="Tarif Dasar (Rp)" />
        <x-text-input id="base_rate" name="base_rate" type="number" min="0" step="1000"
            class="mt-1 block w-full"
            :value="old('base_rate', isset($vendor) ? (int) $vendor->base_rate : '')" required />
        <x-input-error :messages="$errors->get('base_rate')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="contact" value="Kontak" />
        <x-text-input id="contact" name="contact" type="text" class="mt-1 block w-full"
            :value="old('contact', $vendor->contact ?? '')" />
        <x-input-error :messages="$errors->get('contact')" class="mt-2" />
    </div>
</div>