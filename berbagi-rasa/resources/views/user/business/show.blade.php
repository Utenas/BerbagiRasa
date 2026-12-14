<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">{{ $business->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-xl border border-coklat bg-krem p-6 text-gray-800">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-hijau-tua">Terverifikasi</span>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-hijau-tua">{{ $given }}</div>
                        <div class="text-xs text-gray-600">item sudah diberikan</div>
                    </div>
                </div>

                @if ($business->description)
                    <p class="mt-4">{{ $business->description }}</p>
                @endif

                <dl class="mt-4 space-y-2 text-sm">
                    <div><dt class="inline font-semibold">Alamat:</dt> <dd class="inline">{{ $business->address }}</dd></div>
                    @if ($business->open_time && $business->close_time)
                        <div><dt class="inline font-semibold">Jam buka:</dt> <dd class="inline">{{ substr($business->open_time, 0, 5) }} - {{ substr($business->close_time, 0, 5) }}</dd></div>
                    @endif
                </dl>

                <a href="https://www.openstreetmap.org/?mlat={{ $business->latitude }}&mlon={{ $business->longitude }}#map=17/{{ $business->latitude }}/{{ $business->longitude }}" target="_blank" rel="noopener" class="mt-4 inline-block rounded-md border border-hijau px-4 py-2 text-sm font-semibold text-hijau-tua hover:bg-latar">Lihat lokasi di peta</a>
                <a href="https://wa.me/?text={{ urlencode('Ada makanan gratis dari '.$business->name.' di Berbagi Rasa: '.url()->current()) }}" target="_blank" rel="noopener" class="ml-2 mt-4 inline-block rounded-md border border-hijau px-4 py-2 text-sm font-semibold text-hijau-tua hover:bg-latar"><i class="ti ti-brand-whatsapp"></i> Bagikan</a>
            </div>

            <div>
                <h3 class="mb-3 font-semibold text-gray-800">
                    Ulasan
                    @if ($average)
                        <span class="text-sm font-normal text-gray-600">· rata-rata {{ number_format($average, 1, ',', '.') }} ★</span>
                    @endif
                </h3>
                @forelse ($reviews as $review)
                    <div class="mb-2 rounded-lg border border-coklat bg-krem px-4 py-3 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-900">{{ \Illuminate\Support\Str::of($review->claim->user->name)->before(' ') }}</span>
                            @if ($review->rating)
                                <span class="text-amber-600">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                            @endif
                        </div>
                        @if ($review->comment)
                            <p class="mt-1 text-gray-700">{{ $review->comment }}</p>
                        @endif
                        @if ($review->photo)
                            <img src="{{ \App\Support\BlobStorage::url($review->photo) }}" alt="Foto ulasan" class="mt-2 h-24 w-24 rounded-md object-cover">
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada ulasan.</p>
                @endforelse
            </div>

            <div>
                <h3 class="mb-3 font-semibold text-gray-800">Sedang tersedia</h3>
                @forelse ($foods as $food)
                    <div class="mb-2 flex items-center justify-between rounded-lg border border-coklat bg-krem px-4 py-3 text-sm">
                        <span class="font-medium text-gray-900">{{ $food->name }}</span>
                        <span class="text-gray-600">sisa {{ $food->quantity_left }} · sebelum {{ $food->pickup_deadline->format('H:i') }}</span>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada makanan tersedia dari warung ini.</p>
                @endforelse
                <a href="{{ route('user.home') }}" class="mt-2 inline-block text-sm text-hijau-tua underline">Kembali ke daftar makanan</a>
            </div>
        </div>
    </div>
</x-app-layout>
