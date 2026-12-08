<x-app-layout>
    @php
        $field = 'block mt-1 w-full border-gray-300 focus:border-hijau focus:ring-hijau rounded-md shadow-sm';
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Posting Makanan Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-krem border border-coklat sm:rounded-lg p-6">
                <form method="POST" action="{{ route('umkm.foods.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nama makanan/minuman" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="type" value="Tipe" />
                        <select id="type" name="type" required class="{{ $field }}">
                            <option value="food" @selected(old('type') === 'food')>Makanan</option>
                            <option value="drink" @selected(old('type') === 'drink')>Minuman</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="photo" value="Foto (maksimal 2 MB)" />
                        <input id="photo" name="photo" type="file" accept="image/*" required class="block mt-1 w-full text-sm">
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="quantity_total" value="Jumlah porsi tersedia" />
                        <x-text-input id="quantity_total" name="quantity_total" type="number" min="1" max="999" class="block mt-1 w-full" :value="old('quantity_total')" required />
                        <x-input-error :messages="$errors->get('quantity_total')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="pickup_deadline" value="Batas waktu ambil" />
                        <x-text-input id="pickup_deadline" name="pickup_deadline" type="datetime-local" class="block mt-1 w-full" :value="old('pickup_deadline')" required />
                        <x-input-error :messages="$errors->get('pickup_deadline')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="note" value="Catatan (opsional)" />
                        <textarea id="note" name="note" rows="3" placeholder="mis. mengandung kacang, dimasak jam 14.00" class="{{ $field }}">{{ old('note') }}</textarea>
                        <x-input-error :messages="$errors->get('note')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('umkm.foods.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Kembali</a>
                        <x-primary-button>Posting</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
