<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Vendor</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('vendors.update', $vendor) }}">
                    @csrf
                    @method('PUT')
                    @include('vendors._form')

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Perbarui</x-primary-button>
                        <a href="{{ route('vendors.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>