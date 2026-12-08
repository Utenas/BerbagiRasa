<x-app-layout>
    @php
        $field = 'block mt-1 w-full border-gray-300 focus:border-hijau focus:ring-hijau rounded-md shadow-sm';
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Beri Ulasan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            <div class="bg-krem border border-coklat rounded-xl p-6">
                <p class="mb-4 text-gray-700">{{ $claim->food->name }} dari <strong>{{ $claim->food->business->name }}</strong></p>

                <form method="POST" action="{{ route('user.reviews.store', $claim) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="rating" value="Bintang (opsional)" />
                        <select id="rating" name="rating" class="{{ $field }}">
                            <option value="">Tidak memberi bintang</option>
                            @foreach ([5, 4, 3, 2, 1] as $star)
                                <option value="{{ $star }}" @selected((string) old('rating') === (string) $star)>{{ str_repeat('★', $star) }} ({{ $star }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="comment" value="Komentar (opsional)" />
                        <textarea id="comment" name="comment" rows="3" class="{{ $field }}">{{ old('comment') }}</textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="photo" value="Foto bukti pengambilan (opsional, maksimal 2 MB)" />
                        <input id="photo" name="photo" type="file" accept="image/*" class="block mt-1 w-full text-sm">
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('user.claims.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Nanti saja</a>
                        <x-primary-button>Kirim ulasan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
