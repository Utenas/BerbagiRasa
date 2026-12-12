<x-guest-layout>
    @php
        $input = 'block w-full rounded-xl border-gray-300 bg-white py-3 pl-11 shadow-sm focus:border-hijau focus:ring-hijau';
    @endphp

    <h1 class="text-3xl font-bold text-hijau-tua">Buat akun baru</h1>
    <p class="mt-2 text-gray-600">Satu akun untuk mengambil makanan. Punya usaha kuliner? Daftarkan usahamu setelah masuk, lewat menu Saya.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5" x-data="{ show: false }">
        @csrf

        <div>
            <label for="name" class="text-sm font-medium text-gray-700">Nama</label>
            <div class="relative mt-1">
                <i class="ti ti-user absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap" class="{{ $input }}">
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-gray-700">Email</label>
            <div class="relative mt-1">
                <i class="ti ti-mail absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="{{ $input }}">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-gray-700">Password</label>
            <div class="relative mt-1">
                <i class="ti ti-lock absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="{{ $input }} pr-12">
                <button type="button" @click="show = ! show" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-gray-500 hover:text-gray-700" aria-label="Tampilkan atau sembunyikan password">
                    <i class="ti text-xl" :class="show ? 'ti-eye-off' : 'ti-eye'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-medium text-gray-700">Ulangi password</label>
            <div class="relative mt-1">
                <i class="ti ti-lock absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input id="password_confirmation" name="password_confirmation" x-bind:type="show ? 'text' : 'password'" type="password" required autocomplete="new-password" placeholder="Ketik ulang password" class="{{ $input }}">
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-xl bg-hijau py-3 text-base font-semibold text-white shadow-sm transition hover:bg-hijau-tua">Daftar</button>
    </form>

    <p class="mt-8 text-center text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-hijau-tua underline">Masuk</a></p>
    <p class="mt-3 text-center"><a href="{{ url('/') }}" class="text-sm text-gray-500 hover:text-gray-700"><i class="ti ti-arrow-left"></i> Kembali ke beranda</a></p>
</x-guest-layout>
