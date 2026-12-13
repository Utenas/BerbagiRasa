@php
    $user = Auth::user();
    $mode = session('mode') === 'umkm' && $user->business ? 'umkm' : 'user';

    if ($user->role === 'admin') {
        $links = [
            ['Beranda', 'admin.home', 'admin.home'],
            ['Verifikasi UMKM', 'admin.businesses.index', 'admin.businesses.*'],
            ['Kotak masukan', 'admin.feedback.index', 'admin.feedback.*'],
        ];
    } elseif ($mode === 'umkm') {
        $links = [
            ['Beranda', 'umkm.home', 'umkm.home'],
            ['Posting', 'umkm.foods.index', 'umkm.foods.*'],
            ['Klaim masuk', 'umkm.claims.index', 'umkm.claims.*'],
            ['Laporan', 'umkm.reports.index', 'umkm.reports.*'],
            ['Profil usaha', 'business.edit', 'business.*'],
            ['Masukan', 'feedback.create', 'feedback.*'],
        ];
    } else {
        $links = [
            ['Beranda', 'user.home', 'user.home'],
            ['Klaim saya', 'user.claims.index', 'user.claims.*'],
            ['Masukan', 'feedback.create', 'feedback.*'],
        ];
    }
@endphp

<nav x-data="{ open: false }" class="bg-krem border-b border-coklat">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-lg text-hijau-tua">Berbagi Rasa</a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($links as [$label, $route, $pattern])
                        <x-nav-link :href="route($route)" :active="request()->routeIs($pattern)">
                            {{ $label }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if ($user->role !== 'admin')
                    @if ($user->business)
                        <form method="POST" action="{{ route('mode.switch') }}" class="me-4">
                            @csrf
                            <input type="hidden" name="mode" value="{{ $mode === 'umkm' ? 'user' : 'umkm' }}">
                            <button type="submit" class="rounded-full border border-hijau px-3 py-1 text-xs font-semibold text-hijau-tua hover:bg-latar">
                                {{ $mode === 'umkm' ? 'Ganti ke Mode Pengguna' : 'Ganti ke Mode UMKM' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('business.edit') }}" class="me-4 rounded-full border border-hijau px-3 py-1 text-xs font-semibold text-hijau-tua hover:bg-latar">Daftar jadi UMKM</a>
                    @endif
                @endif
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-600 hover:text-gray-800 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Akun saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-latar focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($links as [$label, $route, $pattern])
                <x-responsive-nav-link :href="route($route)" :active="request()->routeIs($pattern)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        @if ($user->role !== 'admin')
            <div class="px-4 pb-3">
                @if ($user->business)
                    <form method="POST" action="{{ route('mode.switch') }}">
                        @csrf
                        <input type="hidden" name="mode" value="{{ $mode === 'umkm' ? 'user' : 'umkm' }}">
                        <button type="submit" class="w-full rounded-full border border-hijau px-3 py-2 text-sm font-semibold text-hijau-tua">
                            {{ $mode === 'umkm' ? 'Ganti ke Mode Pengguna' : 'Ganti ke Mode UMKM' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('business.edit') }}" class="block w-full rounded-full border border-hijau px-3 py-2 text-center text-sm font-semibold text-hijau-tua">Daftar jadi UMKM</a>
                @endif
            </div>
        @endif

        <div class="pt-4 pb-1 border-t border-coklat">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Akun saya
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
