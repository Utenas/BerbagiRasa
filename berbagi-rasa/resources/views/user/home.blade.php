<x-app-layout>
    @php
        $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
        $totalPortions = $foods->sum('quantity_left');
        $totalShops = $foods->pluck('business_id')->unique()->count();
        $keep = array_filter(['q' => $keyword, 'lat' => request('lat'), 'lng' => request('lng')]);
        $chips = [null => 'Semua', 'food' => 'Makanan', 'drink' => 'Minuman'];
    @endphp

    <div x-data="{ picked: null, confirm: null }" @keydown.escape.window="picked = null; confirm = null">
        <div class="mx-auto max-w-6xl px-4 py-4 lg:px-10 lg:py-8">
            <x-flash />

            {{-- Hero --}}
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-hijau to-hijau-tua p-6 text-white shadow-lg lg:p-10">
                <div class="absolute -right-12 -top-12 h-56 w-56 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-16 right-24 h-40 w-40 rounded-full bg-kopi/30"></div>
                <div class="relative">
                    <p class="text-sm font-medium text-white/80">Halo, {{ $firstName }}</p>
                    <h1 class="mt-1 max-w-2xl text-2xl font-bold leading-tight lg:text-4xl">
                        @if ($totalPortions > 0)
                            Ada {{ $totalPortions }} porsi gratis dari {{ $totalShops }} warung untukmu hari ini
                        @else
                            Belum ada makanan tersedia, cek lagi menjelang sore atau malam
                        @endif
                    </h1>

                    <form method="GET" action="{{ route('user.home') }}" class="mt-6 flex max-w-2xl flex-col gap-2 sm:flex-row">
                        @if ($type) <input type="hidden" name="type" value="{{ $type }}"> @endif
                        @if (request('lat') && request('lng'))
                            <input type="hidden" name="lat" value="{{ request('lat') }}">
                            <input type="hidden" name="lng" value="{{ request('lng') }}">
                        @endif
                        <div class="relative flex-1">
                            <i class="ti ti-search absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400"></i>
                            <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari makanan atau warung..." class="w-full rounded-xl border-0 bg-white py-3 pl-12 text-gray-900 shadow-sm focus:ring-2 focus:ring-kopi">
                        </div>
                        <button type="submit" class="rounded-xl bg-kopi px-6 py-3 font-semibold text-white hover:bg-white hover:text-hijau-tua">Cari</button>
                    </form>
                </div>
            </section>

            {{-- Filter --}}
            <div class="mt-5 flex flex-wrap items-center gap-2">
                @foreach ($chips as $value => $label)
                    <a href="{{ route('user.home', $keep + ($value ? ['type' => $value] : [])) }}" class="rounded-full px-4 py-1.5 text-sm font-semibold {{ ($type ?: null) === $value ? 'bg-hijau text-white' : 'border border-coklat bg-krem text-gray-700 hover:bg-white' }}">{{ $label }}</a>
                @endforeach
                <button type="button" @click="navigator.geolocation.getCurrentPosition(p => { const u = new URL(window.location); u.searchParams.set('lat', p.coords.latitude); u.searchParams.set('lng', p.coords.longitude); window.location = u; }, () => alert('Izin lokasi ditolak atau tidak tersedia.'))" class="ml-auto rounded-full border border-hijau px-4 py-1.5 text-sm font-semibold text-hijau-tua hover:bg-krem">
                    <i class="ti ti-current-location"></i> Urutkan terdekat
                </button>
            </div>

            {{-- Lapisan gelap saat bar dipilih --}}
            <div x-show="picked !== null" x-cloak @click="picked = null" class="fixed inset-0 z-40 bg-black/60"></div>

            {{-- Daftar makanan --}}
            @if ($foods->isEmpty())
                <div class="mt-6 rounded-3xl border border-dashed border-coklat bg-krem p-10 text-center text-gray-600">Belum ada makanan yang cocok. Coba ubah pencarian atau cek lagi nanti.</div>
            @else
                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($foods as $food)
                        @php
                            $minutes = max(0, (int) now()->diffInMinutes($food->pickup_deadline, false));
                            $duration = $minutes >= 60 ? intdiv($minutes, 60).' jam'.($minutes % 60 ? ' '.($minutes % 60).' menit' : '') : $minutes.' menit';
                        @endphp

                        <div class="relative" :class="picked === {{ $food->id }} ? 'z-50' : ''">
                            <button type="button" @click="picked = {{ $food->id }}" class="flex w-full gap-4 rounded-2xl border border-coklat bg-krem p-3 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md lg:p-4">
                                <img src="{{ \App\Support\BlobStorage::url($food->photo) }}" alt="{{ $food->name }}" class="h-24 w-24 shrink-0 rounded-xl object-cover lg:h-28 lg:w-28">
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-base font-semibold text-gray-900 lg:text-lg">{{ $food->name }}</div>
                                    <div class="mt-0.5 truncate text-sm text-gray-600">
                                        <i class="ti ti-building-store"></i> {{ $food->business->name }}@if (isset($food->distance_km)) · {{ number_format($food->distance_km, 1, ',', '.') }} km @endif
                                    </div>
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                                        <span class="rounded-full px-2 py-0.5 {{ $food->quantity_left <= 2 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-hijau-tua' }}">Tersedia: {{ $food->quantity_left }}</span>
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-amber-800">Durasi: {{ $duration }}</span>
                                    </div>
                                </div>
                            </button>

                            <div x-show="picked === {{ $food->id }}" x-cloak class="absolute inset-x-0 top-full mt-2 flex gap-2 rounded-2xl border border-coklat bg-krem p-2 shadow-xl">
                                <a href="{{ route('user.business.show', $food->business) }}" class="flex-1 rounded-xl border border-hijau py-2.5 text-center text-sm font-semibold text-hijau-tua hover:bg-latar">Profil UMKM</a>
                                <button type="button"
                                        @click="confirm = { name: @js($food->name), shop: @js($food->business->name), action: @js(route('user.claims.store', $food)) }; picked = null"
                                        class="flex-1 rounded-xl bg-hijau py-2.5 text-sm font-semibold text-white hover:bg-hijau-tua">Ambil</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Popup konfirmasi sebelum mengambil --}}
        <div x-show="confirm !== null" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-black/60" @click="confirm = null"></div>
            <div class="relative w-full max-w-md rounded-3xl bg-krem p-6 shadow-2xl">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-hijau text-white"><i class="ti ti-shopping-bag text-2xl"></i></div>
                <h3 class="mt-4 text-xl font-bold text-hijau-tua">Ambil makanan ini?</h3>
                <p class="mt-1 text-gray-700"><span class="font-semibold" x-text="confirm ? confirm.name : ''"></span> dari <span class="font-semibold" x-text="confirm ? confirm.shop : ''"></span></p>

                <ul class="mt-4 space-y-2 text-sm text-gray-700">
                    <li class="flex gap-2"><i class="ti ti-clock mt-0.5 text-hijau"></i> Kamu punya waktu 30 menit (atau sampai warung tutup) untuk datang.</li>
                    <li class="flex gap-2"><i class="ti ti-ticket mt-0.5 text-hijau"></i> Tunjukkan kode klaim ke penjual saat mengambil.</li>
                    <li class="flex gap-2"><i class="ti ti-alert-circle mt-0.5 text-hijau"></i> Jatah klaim 1 makanan dan 1 minuman. Klaim yang tidak diambil bisa membuat klaim berikutnya dijeda.</li>
                </ul>

                <form method="POST" :action="confirm ? confirm.action : '#'" class="mt-6 flex gap-3">
                    @csrf
                    <button type="button" @click="confirm = null" class="flex-1 rounded-xl border border-coklat bg-white py-3 font-semibold text-gray-700 hover:bg-latar">Batal</button>
                    <button type="submit" class="flex-1 rounded-xl bg-hijau py-3 font-semibold text-white hover:bg-hijau-tua">Ya, ambil</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
