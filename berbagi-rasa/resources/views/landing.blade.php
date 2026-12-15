<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Berbagi Rasa - Makanan sisa UMKM, gratis untuk sesama</title>
        <link rel="icon" href="{{ url('favicon.ico') }}?v=2">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ url('favicon-32.png') }}?v=2">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ url('favicon-16.png') }}?v=2">
        <link rel="apple-touch-icon" href="{{ url('apple-touch-icon.png') }}">
        <meta name="description" content="Berbagi Rasa menghubungkan UMKM kuliner dengan warga sekitar: makanan sisa yang masih layak bisa diambil gratis langsung di lokasi.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="Berbagi Rasa - Makanan sisa UMKM, gratis untuk sesama">
        <meta property="og:description" content="Temukan makanan gratis dari warung di sekitarmu, atau bagikan sisa dagangan usahamu.">
        <meta property="og:url" content="{{ url('/') }}">
        <link rel="canonical" href="{{ url('/') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-latar font-sans text-gray-800 antialiased" x-data="{ copied: false }">
        @php
            $shareText = 'Ada makanan gratis dari warung sekitar di Berbagi Rasa: '.url('/');
        @endphp

        {{-- Navigasi --}}
        <header class="sticky top-0 z-30 border-b border-coklat bg-latar/90 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-bold text-hijau-tua">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-hijau text-white"><i class="ti ti-heart-handshake text-xl"></i></span>
                    Berbagi Rasa
                </a>
                <nav class="hidden items-center gap-7 text-sm font-medium text-gray-700 md:flex">
                    <a href="#manfaat" class="hover:text-hijau-tua">Manfaat</a>
                    <a href="#umkm" class="hover:text-hijau-tua">Untuk UMKM</a>
                    <a href="#cara-kerja" class="hover:text-hijau-tua">Cara kerja</a>
                    <a href="#tersedia" class="hover:text-hijau-tua">Makanan tersedia</a>
                </nav>
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-hijau-tua hover:bg-krem">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-hijau px-4 py-2 text-sm font-semibold text-white hover:bg-hijau-tua">Daftar</a>
                </div>
            </div>
        </header>

        {{-- Hero --}}
        <section class="mx-auto max-w-6xl px-4 py-12 lg:px-8 lg:py-20">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-krem px-4 py-1 text-sm font-semibold text-hijau-tua"><i class="ti ti-leaf"></i> Gratis, langsung di lokasi</span>
                    <h1 class="mt-5 text-4xl font-bold leading-tight text-hijau-tua lg:text-5xl">Makanan sisa hari ini, rezeki untuk sesama.</h1>
                    <p class="mt-5 text-lg text-gray-700">Berbagi Rasa menghubungkan UMKM kuliner dengan warga sekitar. Makanan yang masih layak tidak lagi terbuang, tetapi sampai ke orang yang membutuhkan.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#tersedia" class="rounded-xl bg-hijau px-6 py-3 font-semibold text-white shadow-sm hover:bg-hijau-tua">Lihat makanan tersedia</a>
                        <a href="{{ route('register') }}" class="rounded-xl border border-hijau px-6 py-3 font-semibold text-hijau-tua hover:bg-krem">Daftarkan usahamu</a>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 lg:gap-5">
                    <div class="rounded-3xl bg-krem p-5 text-center shadow-sm">
                        <div class="text-3xl font-bold text-hijau-tua lg:text-4xl">{{ $stats['portions'] }}</div>
                        <div class="mt-1 text-sm text-gray-600">porsi tersedia sekarang</div>
                    </div>
                    <div class="rounded-3xl bg-hijau p-5 text-center text-white shadow-sm">
                        <div class="text-3xl font-bold lg:text-4xl">{{ $stats['businesses'] }}</div>
                        <div class="mt-1 text-sm text-white/80">warung terverifikasi</div>
                    </div>
                    <div class="rounded-3xl bg-krem p-5 text-center shadow-sm">
                        <div class="text-3xl font-bold text-hijau-tua lg:text-4xl">{{ $stats['saved'] }}</div>
                        <div class="mt-1 text-sm text-gray-600">porsi sudah diselamatkan</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Manfaat untuk pengguna --}}
        <section id="manfaat" class="bg-krem py-14 lg:py-20">
            <div class="mx-auto max-w-6xl px-4 lg:px-8">
                <h2 class="text-3xl font-bold text-hijau-tua">Manfaat untuk kamu</h2>
                <p class="mt-2 max-w-2xl text-gray-700">Tidak perlu membayar, tidak perlu mengunduh aplikasi. Cukup buka lewat peramban di ponsel atau laptop.</p>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['ti-gift', 'Gratis', 'Makanan layak dari warung sekitar bisa diambil tanpa biaya.'],
                        ['ti-map-pin', 'Dekat dan jelas', 'Lihat daftar dan peta, lalu urutkan dari yang terdekat.'],
                        ['ti-clock', 'Pasti dapat', 'Klaim dulu, dapat kode, lalu ambil sebelum waktunya habis.'],
                        ['ti-shield-check', 'Aman dan adil', 'Warung diverifikasi admin, dan jatah klaim dibatasi agar merata.'],
                    ] as [$icon, $title, $desc])
                        <div class="rounded-3xl border border-coklat bg-latar p-6">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-hijau text-white"><i class="ti {{ $icon }} text-2xl"></i></span>
                            <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ $title }}</h3>
                            <p class="mt-1 text-gray-700">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Mengapa UMKM mau daftar --}}
        <section id="umkm" class="py-14 lg:py-20">
            <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 lg:grid-cols-2 lg:px-8">
                <div>
                    <h2 class="text-3xl font-bold text-hijau-tua">Kenapa UMKM mau bergabung?</h2>
                    <p class="mt-2 text-gray-700">Sisa dagangan yang biasanya jadi kerugian bisa berubah menjadi kebaikan sekaligus promosi.</p>
                    <ul class="mt-8 space-y-5">
                        @foreach ([
                            ['ti-speakerphone', 'Promosi gratis', 'Profil warung, ulasan pengambil, dan jumlah porsi yang sudah dibagikan menjadi etalase tanpa biaya iklan.'],
                            ['ti-trash-off', 'Sisa tidak terbuang', 'Posting dalam hitungan menit sebelum tutup, dan biarkan warga mengambilnya sendiri di lokasi.'],
                            ['ti-report-analytics', 'Laporan otomatis', 'Rekap mingguan atau bulanan yang bisa dicetak ke PDF atau diunduh sebagai Excel.'],
                            ['ti-adjustments', 'Kendali penuh', 'Kamu yang menentukan jumlah, batas waktu ambil, dan catatan kelayakan makanan.'],
                        ] as [$icon, $title, $desc])
                            <li class="flex gap-4">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-krem text-hijau-tua"><i class="ti {{ $icon }} text-2xl"></i></span>
                                <div><div class="font-semibold text-gray-900">{{ $title }}</div><div class="text-gray-700">{{ $desc }}</div></div>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}" class="mt-8 inline-block rounded-xl bg-hijau px-6 py-3 font-semibold text-white hover:bg-hijau-tua">Daftar dan daftarkan usahamu</a>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-hijau to-hijau-tua p-8 text-white shadow-lg lg:p-10">
                    <i class="ti ti-building-store text-5xl text-white/80"></i>
                    <p class="mt-4 text-xl font-semibold leading-snug">"Walaupun sedikit, yang penting ada yang ambil. Sekalian orang jadi tahu tempat kita."</p>
                    <p class="mt-3 text-sm text-white/70">Gambaran dari hasil wawancara dengan pelaku usaha kuliner.</p>
                </div>
            </div>
        </section>

        {{-- Cara kerja --}}
        <section id="cara-kerja" class="bg-krem py-14 lg:py-20">
            <div class="mx-auto max-w-6xl px-4 lg:px-8">
                <h2 class="text-3xl font-bold text-hijau-tua">Cara kerjanya</h2>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ([
                        ['1', 'UMKM memposting', 'Isi nama makanan, foto, jumlah, dan batas waktu ambil.'],
                        ['2', 'Warga mengklaim', 'Pilih makanan, konfirmasi, lalu dapatkan kode klaim.'],
                        ['3', 'Ambil dan beri ulasan', 'Tunjukkan kode ke penjual, ambil makanannya, lalu tulis ulasan.'],
                    ] as [$no, $title, $desc])
                        <div class="relative rounded-3xl border border-coklat bg-latar p-6 pt-10">
                            <span class="absolute -top-5 left-6 flex h-10 w-10 items-center justify-center rounded-full bg-hijau-tua text-lg font-bold text-white">{{ $no }}</span>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                            <p class="mt-1 text-gray-700">{{ $desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Makanan tersedia --}}
        <section id="tersedia" class="py-14 lg:py-20">
            <div class="mx-auto max-w-6xl px-4 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-3xl font-bold text-hijau-tua">Tersedia sekarang</h2>
                        <p class="mt-2 text-gray-700">Masuk atau daftar untuk mengklaim.</p>
                    </div>
                    <a href="{{ route('login') }}" class="hidden rounded-xl border border-hijau px-5 py-2 font-semibold text-hijau-tua hover:bg-krem sm:inline-block">Masuk untuk mengambil</a>
                </div>

                @if ($foods->isEmpty())
                    <div class="mt-8 rounded-3xl border border-dashed border-coklat bg-krem p-10 text-center text-gray-600">Belum ada makanan tersedia saat ini. Cek lagi menjelang sore atau malam.</div>
                @else
                    <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($foods as $food)
                            <a href="{{ route('login') }}" class="flex gap-4 rounded-2xl border border-coklat bg-krem p-4 transition hover:-translate-y-0.5 hover:shadow-md">
                                <img src="{{ \App\Support\BlobStorage::url($food->photo) }}" alt="{{ $food->name }}" class="h-24 w-24 shrink-0 rounded-xl object-cover">
                                <div class="min-w-0">
                                    <div class="truncate text-lg font-semibold text-gray-900">{{ $food->name }}</div>
                                    <div class="truncate text-sm text-gray-600"><i class="ti ti-building-store"></i> {{ $food->business->name }}</div>
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                                        <span class="rounded-full bg-green-100 px-2 py-0.5 text-hijau-tua">Tersedia: {{ $food->quantity_left }}</span>
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-amber-800">Sebelum {{ $food->pickup_deadline->format('H:i') }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Ajak orang lain --}}
        <section class="bg-hijau-tua py-14 text-white lg:py-16">
            <div class="mx-auto max-w-6xl px-4 text-center lg:px-8">
                <h2 class="text-3xl font-bold">Ajak tetangga dan warung langgananmu</h2>
                <p class="mx-auto mt-3 max-w-2xl text-white/80">Semakin banyak yang tahu, semakin sedikit makanan yang terbuang. Bagikan tautan ini lewat WhatsApp atau grup lingkunganmu.</p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="https://wa.me/?text={{ urlencode($shareText) }}" target="_blank" rel="noopener" class="rounded-xl bg-white px-6 py-3 font-semibold text-hijau-tua hover:bg-krem"><i class="ti ti-brand-whatsapp"></i> Bagikan ke WhatsApp</a>
                    <button type="button" @click="navigator.clipboard.writeText('{{ url('/') }}'); copied = true; setTimeout(() => copied = false, 2000)" class="rounded-xl border border-white/60 px-6 py-3 font-semibold hover:bg-white/10">
                        <i class="ti ti-link"></i> <span x-text="copied ? 'Tautan disalin' : 'Salin tautan'"></span>
                    </button>
                </div>
            </div>
        </section>

        <footer class="py-8 text-center text-sm text-gray-600">
            Berbagi Rasa · Banjarmasin, Kalimantan Selatan
        </footer>
    </body>
</html>
