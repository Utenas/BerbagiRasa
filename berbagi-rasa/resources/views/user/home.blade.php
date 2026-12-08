<x-app-layout>
    <div class="py-4" x-data="{ picked: null }" @keydown.escape.window="picked = null">
        <div class="mx-auto max-w-3xl px-4">
            <x-flash />

            <form method="GET" action="{{ route('user.home') }}" class="mb-4 flex gap-2">
                @if (request('lat') && request('lng'))
                    <input type="hidden" name="lat" value="{{ request('lat') }}">
                    <input type="hidden" name="lng" value="{{ request('lng') }}">
                @endif
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari makanan atau warung..." class="min-w-0 flex-1 rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                <select name="type" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                    <option value="">Semua</option>
                    <option value="food" @selected($type === 'food')>Makanan</option>
                    <option value="drink" @selected($type === 'drink')>Minuman</option>
                </select>
                <button type="submit" class="rounded-md bg-hijau px-3 text-white hover:bg-hijau-tua" aria-label="Cari"><i class="ti ti-search"></i></button>
                <button type="button" @click="navigator.geolocation.getCurrentPosition(p => { const u = new URL(window.location); u.searchParams.set('lat', p.coords.latitude); u.searchParams.set('lng', p.coords.longitude); window.location = u; }, () => alert('Izin lokasi ditolak atau tidak tersedia.'))" class="rounded-md border border-hijau px-3 text-hijau-tua hover:bg-krem" aria-label="Urutkan terdekat" title="Urutkan terdekat"><i class="ti ti-current-location"></i></button>
            </form>

            {{-- Lapisan gelap: klik di luar bar untuk menutup --}}
            <div x-show="picked !== null" x-cloak @click="picked = null" class="fixed inset-0 z-40 bg-black/60"></div>

            @if ($foods->isEmpty())
                <p class="text-gray-600">Belum ada makanan tersedia saat ini. Coba lagi nanti ya.</p>
            @else
                @foreach ($foods as $food)
                    @php
                        $minutes = max(0, (int) now()->diffInMinutes($food->pickup_deadline, false));
                        $duration = $minutes >= 60 ? intdiv($minutes, 60).' jam'.($minutes % 60 ? ' '.($minutes % 60).' menit' : '') : $minutes.' menit';
                    @endphp

                    <div class="relative mb-3" :class="picked === {{ $food->id }} ? 'z-50' : ''">
                        <button type="button" @click="picked = {{ $food->id }}" class="flex w-full gap-3 rounded-xl border border-coklat bg-krem p-2 text-left shadow-sm hover:shadow-md">
                            <img src="{{ asset('storage/'.$food->photo) }}" alt="{{ $food->name }}" class="h-20 w-20 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <div class="truncate font-semibold text-gray-900">{{ $food->name }}</div>
                                <div class="truncate text-xs text-gray-600">
                                    {{ $food->business->name }}@if (isset($food->distance_km)) · {{ number_format($food->distance_km, 1, ',', '.') }} km @endif
                                </div>
                                <div class="mt-2 flex flex-wrap gap-2 text-xs font-semibold">
                                    <span class="rounded-full px-2 py-0.5 {{ $food->quantity_left <= 2 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-hijau-tua' }}">Tersedia: {{ $food->quantity_left }}</span>
                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-amber-800">Durasi: {{ $duration }}</span>
                                </div>
                            </div>
                        </button>

                        <div x-show="picked === {{ $food->id }}" x-cloak class="absolute inset-x-0 top-full mt-2 flex gap-2 rounded-xl border border-coklat bg-krem p-2 shadow-xl">
                            <a href="{{ route('user.business.show', $food->business) }}" class="flex-1 rounded-md border border-hijau py-2 text-center text-sm font-semibold text-hijau-tua hover:bg-latar">Profil UMKM</a>
                            <form method="POST" action="{{ route('user.claims.store', $food) }}" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full rounded-md bg-hijau py-2 text-sm font-semibold text-white hover:bg-hijau-tua">Ambil</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-app-layout>
