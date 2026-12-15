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
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            <div class="relative hidden overflow-hidden bg-gradient-to-br from-hijau to-hijau-tua p-12 text-white lg:flex lg:flex-col lg:justify-between xl:p-16">
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-kopi/30"></div>

                <a href="{{ url('/') }}" class="relative flex items-center gap-3">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15"><i class="ti ti-heart-handshake text-3xl"></i></span>
                    <span class="text-2xl font-bold tracking-tight">Berbagi Rasa</span>
                </a>

                <div class="relative">
                    <h1 class="text-4xl font-bold leading-tight xl:text-5xl">Makanan sisa hari ini, rezeki untuk sesama.</h1>
                    <p class="mt-5 max-w-lg text-lg text-white/80">Berbagi Rasa menghubungkan UMKM kuliner dengan warga sekitar. Makanan yang masih layak tidak lagi terbuang, tapi sampai ke orang yang membutuhkan.</p>

                    <ul class="mt-10 space-y-5">
                        <li class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15"><i class="ti ti-gift text-2xl"></i></span>
                            <div><div class="font-semibold">Gratis dan tanpa perantara</div><div class="text-sm text-white/70">Ambil langsung di lokasi warung, tanpa biaya.</div></div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15"><i class="ti ti-map-pin text-2xl"></i></span>
                            <div><div class="font-semibold">Temukan yang terdekat</div><div class="text-sm text-white/70">Lihat daftar dan peta makanan yang tersedia sekarang.</div></div>
                        </li>
                        <li class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15"><i class="ti ti-shield-check text-2xl"></i></span>
                            <div><div class="font-semibold">Warung terverifikasi</div><div class="text-sm text-white/70">Setiap usaha diperiksa admin sebelum bisa memposting.</div></div>
                        </li>
                    </ul>
                </div>

                <p class="relative text-sm text-white/60">Banjarmasin, Kalimantan Selatan</p>
            </div>

            <div class="flex min-h-screen flex-col justify-center bg-latar px-6 py-10 sm:px-12 lg:min-h-0">
                <div class="mx-auto w-full max-w-md">
                    <a href="{{ url('/') }}" class="mb-8 flex items-center gap-3 lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-hijau text-white"><i class="ti ti-heart-handshake text-2xl"></i></span>
                        <span class="text-xl font-bold text-hijau-tua">Berbagi Rasa</span>
                    </a>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
