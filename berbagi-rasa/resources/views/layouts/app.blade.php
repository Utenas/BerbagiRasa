<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Berbagi Rasa') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        @if (Auth::user()->role === 'admin')
            <div class="min-h-screen bg-latar">
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-krem shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>
        @else
            @php
                $me = Auth::user();
                $mode = session('mode') === 'umkm' && $me->business ? 'umkm' : 'user';

                $items = $mode === 'umkm'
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

            <div class="min-h-screen bg-latar pb-24">
                <div class="sticky top-0 z-30 bg-hijau text-white">
                    <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
                        <a href="{{ route('dashboard') }}" class="text-lg font-semibold">Berbagi Rasa</a>
                        <a href="{{ route('me.show') }}" class="rounded-full bg-hijau-tua px-3 py-1 text-xs font-semibold">{{ $mode === 'umkm' ? 'Mode UMKM' : 'Mode Pengguna' }}</a>
                    </div>
                </div>

                @isset($header)
                    <header class="border-b border-coklat bg-krem">
                        <div class="mx-auto max-w-5xl px-4 py-3">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>

                <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-coklat bg-krem">
                    <div class="mx-auto flex max-w-md items-end justify-between px-2 pb-2 pt-1">
                        @foreach ($items as $i => [$icon, $label, $route, $patterns])
                            @if ($i === 2)
                                <a href="{{ route($route) }}" class="-mt-7 flex h-16 w-16 flex-col items-center justify-center rounded-full border-4 border-krem bg-hijau-tua text-[11px] font-semibold text-white shadow-lg">
                                    <i class="{{ $icon }} text-2xl"></i>
                                    {{ $label }}
                                </a>
                            @else
                                <a href="{{ route($route) }}" class="flex w-16 flex-col items-center text-[11px] {{ request()->routeIs(...$patterns) ? 'font-semibold text-hijau-tua' : 'text-gray-500' }}">
                                    <i class="{{ $icon }} text-xl"></i>
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </nav>
            </div>
        @endif
    </body>
</html>
