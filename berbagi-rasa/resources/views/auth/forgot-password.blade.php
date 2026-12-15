<x-guest-layout>
    @php
        $input = 'block w-full rounded-xl border-gray-300 bg-white py-3 pl-11 shadow-sm focus:border-hijau focus:ring-hijau';
    @endphp

    <h1 class="text-3xl font-bold text-hijau-tua">Lupa password?</h1>
    <p class="mt-2 text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="text-sm font-medium text-gray-700">{{ __('Email') }}</label>
            <div class="relative mt-1">
                <i class="ti ti-mail absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                <input id="email" class="{{ $input }}" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit" class="w-full rounded-xl bg-hijau py-3 text-base font-semibold text-white shadow-sm transition hover:bg-hijau-tua">{{ __('Email Password Reset Link') }}</button>
    </form>

    <p class="mt-6 text-center"><a href="{{ route('login') }}" class="text-sm text-hijau-tua underline hover:text-hijau">Kembali ke login</a></p>
</x-guest-layout>
