<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg text-hijau-tua">Edit Foto dan Bio</h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-md px-4">
            <div class="rounded-xl border border-coklat bg-krem p-6">
                <form method="POST" action="{{ route('me.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="flex items-center gap-4">
                        @if ($user->avatar)
                            <img src="{{ \App\Support\BlobStorage::url($user->avatar) }}" alt="Foto profil" class="h-20 w-20 rounded-full object-cover">
                        @else
                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-coklat text-3xl font-semibold text-krem">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        @endif
                        <div class="flex-1">
                            <x-input-label for="avatar" value="Foto profil (maksimal 2 MB)" />
                            <input id="avatar" name="avatar" type="file" accept="image/*" class="mt-1 block w-full text-sm">
                            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="bio" value="Bio (maksimal 160 karakter)" />
                        <textarea id="bio" name="bio" rows="3" maxlength="160" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-hijau focus:ring-hijau">{{ old('bio', $user->bio) }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('me.show') }}" class="text-sm text-gray-600 underline">Kembali</a>
                        <x-primary-button>Simpan</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
