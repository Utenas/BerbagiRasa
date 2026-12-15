<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Berbagi Rasa') }}</title>

        <link rel="icon" href="{{ url('favicon.ico') }}?v=2">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ url('favicon-32.png') }}?v=2">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ url('favicon-16.png') }}?v=2">
        <link rel="apple-touch-icon" href="{{ url('apple-touch-icon.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-latar font-sans text-gray-800 antialiased">
        @php
            $me = Auth::user();
            $isAdmin = $me->role === 'admin';
            $mode = ! $isAdmin && session('mode') === 'umkm' && $me->business ? 'umkm' : 'user';

            if ($isAdmin) {
                $side = [
                    ['ti ti-layout-dashboard', 'Beranda', 'admin.home', ['admin.home']],
                    ['ti ti-building-store', 'Verifikasi UMKM', 'admin.businesses.index', ['admin.businesses.*']],
                    ['ti ti-message-2', 'Kotak masukan', 'admin.feedback.index', ['admin.feedback.*']],
                    ['ti ti-settings', 'Akun saya', 'profile.edit', ['profile.*']],
                ];
            } elseif ($mode === 'umkm') {
                $side = [
                    ['ti ti-home', 'Beranda', 'umkm.home', ['umkm.home']],
                    ['ti ti-plus', 'Posting makanan', 'umkm.foods.index', ['umkm.foods.*']],
                    ['ti ti-inbox', 'Klaim masuk', 'umkm.claims.index', ['umkm.claims.*']],
                    ['ti ti-chart-bar', 'Laporan', 'umkm.reports.index', ['umkm.reports.*']],
                    ['ti ti-message-2', 'Masukan', 'feedback.create', ['feedback.*']],
                    ['ti ti-user', 'Saya', 'me.show', ['me.*', 'business.*', 'profile.*']],
                ];
            } else {
                $side = [
                    ['ti ti-home', 'Beranda', 'user.home', ['user.home', 'user.business.*']],
                    ['ti ti-map-pin', 'Peta', 'user.map', ['user.map']],
                    ['ti ti-receipt', 'Klaim saya', 'user.claims.index', ['user.claims.*', 'user.reviews.*']],
                    ['ti ti-message-2', 'Masukan', 'feedback.create', ['feedback.*']],
                    ['ti ti-user', 'Saya', 'me.show', ['me.*', 'business.*', 'profile.*']],
                ];
            }

            $bottom = $mode === 'umkm'
                ? [
                    ['ti ti-home', 'Beranda', 'umkm.home', ['umkm.home']],
                    ['ti ti-inbox', 'Klaim masuk', 'umkm.claims.index', ['umkm.claims.*']],
                    ['ti ti-plus', 'Posting', 'umkm.foods.create', ['umkm.foods.*']],
                    ['ti ti-chart-bar', 'Laporan', 'umkm.reports.index', ['umkm.reports.*']],
                    ['ti ti-user', 'Saya', 'me.show', ['me.*', 'business.*', 'profile.*', 'feedback.*']],
                ]
                : [
                    ['ti ti-home', 'Beranda', 'user.home', ['user.home', 'user.business.*']],
                    ['ti ti-receipt', 'Klaim', 'user.claims.index', ['user.claims.*', 'user.reviews.*']],
                    ['ti ti-map-pin', 'Peta', 'user.map', ['user.map']],
                    ['ti ti-message-2', 'Masukan', 'feedback.create', ['feedback.*']],
                    ['ti ti-user', 'Saya', 'me.show', ['me.*', 'business.*', 'profile.*']],
                ];
        @endphp

        <div class="min-h-screen lg:flex">
            {{-- ===== Sidebar (desktop) ===== --}}
            <aside class="hidden shrink-0 flex-col bg-hijau-tua text-white lg:sticky lg:top-0 lg:z-30 lg:flex lg:h-screen lg:w-64 xl:w-72">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15"><i class="ti ti-heart-handshake text-2xl"></i></span>
                    <span class="text-xl font-bold tracking-tight">Berbagi Rasa</span>
                </a>

                <nav class="flex-1 space-y-1 overflow-y-auto px-3">
                    @foreach ($side as [$icon, $label, $route, $patterns])
                        <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-[15px] font-medium transition {{ request()->routeIs(...$patterns) ? 'bg-white/20 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                            <i class="{{ $icon }} text-xl"></i>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                @unless ($isAdmin)
                    <div class="mx-3 mb-3 rounded-2xl bg-white/10 p-3">
                        <div class="mb-2 text-xs font-semibold uppercase tracking-wide text-white/60">Mode akun</div>
                        @if ($me->business)
                            <div class="flex rounded-full bg-black/20 p-1 text-sm">
                                <form method="POST" action="{{ route('mode.switch') }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="mode" value="user">
                                    <button type="submit" class="w-full rounded-full py-1.5 {{ $mode === 'user' ? 'bg-krem font-semibold text-hijau-tua' : 'text-white/80' }}">Pengguna</button>
                                </form>
                                <form method="POST" action="{{ route('mode.switch') }}" class="flex-1">
                                    @csrf
                                    <input type="hidden" name="mode" value="umkm">
                                    <button type="submit" class="w-full rounded-full py-1.5 {{ $mode === 'umkm' ? 'bg-krem font-semibold text-hijau-tua' : 'text-white/80' }}">UMKM</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('business.edit') }}" class="block rounded-xl bg-white/15 px-3 py-2 text-center text-sm font-semibold hover:bg-white/25">Daftar jadi UMKM</a>
                        @endif
                    </div>
                @endunless

                <div class="border-t border-white/10 p-4">
                    <div class="flex items-center gap-3">
                        @if ($me->avatar)
                            <img src="{{ \App\Support\BlobStorage::url($me->avatar) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-kopi font-semibold text-white">{{ strtoupper(substr($me->name, 0, 1)) }}</span>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-semibold">{{ $me->name }}</div>
                            <div class="text-xs text-white/60">{{ $isAdmin ? 'Admin' : ($mode === 'umkm' ? 'Mode UMKM' : 'Mode Pengguna') }}</div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg p-2 text-white/70 hover:bg-white/10 hover:text-white" title="Keluar" aria-label="Keluar"><i class="ti ti-logout text-xl"></i></button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- ===== Konten ===== --}}
            <div class="min-w-0 flex-1">
                @if ($isAdmin)
                    <div class="lg:hidden">@include('layouts.navigation')</div>
                @else
                    <div class="sticky top-0 z-30 bg-hijau text-white lg:hidden">
                        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
                            <a href="{{ route('dashboard') }}" class="text-lg font-semibold">Berbagi Rasa</a>
                            <a href="{{ route('me.show') }}" class="rounded-full bg-hijau-tua px-3 py-1 text-xs font-semibold">{{ $mode === 'umkm' ? 'Mode UMKM' : 'Mode Pengguna' }}</a>
                        </div>
                    </div>
                @endif

                @isset($header)
                    <header class="border-b border-coklat bg-krem lg:border-0 lg:bg-transparent">
                        <div class="mx-auto max-w-6xl px-4 py-3 lg:px-10 lg:pb-0 lg:pt-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="pb-24 lg:pb-12">
                    {{ $slot }}
                </main>
            </div>
        </div>

        {{-- ===== Bar bawah (mobile) ===== --}}
        @unless ($isAdmin)
            <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-coklat bg-krem lg:hidden">
                <div class="mx-auto flex max-w-md items-end justify-between px-2 pb-2 pt-1">
                    @foreach ($bottom as $i => [$icon, $label, $route, $patterns])
                        @if ($i === 2)
                            <a href="{{ route($route) }}" class="-mt-7 flex h-16 w-16 flex-col items-center justify-center rounded-full border-4 border-krem bg-hijau-tua text-[11px] font-semibold text-white shadow-lg">
                                <i class="{{ $icon }} text-2xl"></i>
                                {{ $label }}
                            </a>
                        @else
                            <a href="{{ route($route) }}" class="flex w-16 flex-col items-center text-[11px] {{ request()->routeIs(...$patterns) ? 'font-semibold text-hijau-tua' : 'text-gray-600' }}">
                                <i class="{{ $icon }} text-xl"></i>
                                {{ $label }}
                            </a>
                        @endif
                    @endforeach
                </div>
            </nav>
        @endunless
    </body>
</html>
