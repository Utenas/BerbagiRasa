<x-app-layout>
    @php
        $statusLabel = ['active' => 'Aktif', 'picked_up' => 'Sudah diambil', 'no_show' => 'Tidak datang', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];
        $active = $claims->where('status', 'active');
        $history = $claims->where('status', '!=', 'active');
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Klaim Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="rounded-xl border border-hijau bg-green-50 px-4 py-3 text-hijau-tua">
                Kamu sudah menyelamatkan <strong>{{ $claims->where('status', 'picked_up')->count() }}</strong> porsi makanan. Terima kasih sudah berbagi rasa! 🌱
            </div>

            @if (auth()->user()->isBlockedFromClaiming())
                <div class="rounded-md border border-amber-300 bg-amber-100 px-4 py-3 text-amber-800">
                    Klaim kamu dijeda sampai {{ auth()->user()->claim_blocked_until->format('d M Y, H:i') }}.
                </div>
            @endif

            <div>
                <h3 class="mb-3 font-semibold text-gray-800">Klaim aktif</h3>
                @forelse ($active as $claim)
                    <div class="mb-4 rounded-xl border border-hijau bg-krem p-5"
                         x-data="{ end: {{ $claim->expires_at->timestamp * 1000 }}, now: Date.now() }"
                         x-init="setInterval(() => now = Date.now(), 1000)">
                        <div class="font-semibold text-gray-900">{{ $claim->food->name }}</div>
                        <div class="text-sm text-gray-600">{{ $claim->food->business->name }} · {{ $claim->food->business->address }}</div>
                        <div class="mt-4 text-center">
                            <div class="text-xs uppercase tracking-widest text-gray-500">Kode klaim</div>
                            <div class="text-4xl font-bold tracking-widest text-hijau-tua">{{ $claim->code }}</div>
                        </div>
                        <div class="mt-3 text-center text-sm text-gray-700">
                            Sisa waktu:
                            <span class="font-semibold" x-text="(() => { const s = Math.max(0, Math.floor((end - now) / 1000)); return Math.floor(s / 60) + ' menit ' + (s % 60) + ' detik'; })()"></span>
                        </div>
                        <form method="POST" action="{{ route('user.claims.cancel', $claim) }}" class="mt-4 text-center">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm text-red-700 underline hover:text-red-900">Batalkan klaim</button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500">Tidak ada klaim aktif. <a href="{{ route('user.home') }}" class="underline text-hijau-tua">Cari makanan</a></p>
                @endforelse
            </div>

            @if ($history->isNotEmpty())
                <div>
                    <h3 class="mb-3 font-semibold text-gray-800">Riwayat</h3>
                    <div class="rounded-xl border border-coklat bg-krem divide-y divide-coklat">
                        @foreach ($history as $claim)
                            <div class="flex items-center justify-between px-4 py-3 text-sm">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $claim->food->name }}</div>
                                    <div class="text-gray-500">{{ $claim->food->business->name }} · {{ $claim->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if ($claim->status === 'picked_up' && ! $claim->review)
                                        <a href="{{ route('user.reviews.create', $claim) }}" class="text-xs font-semibold text-hijau-tua underline">Beri ulasan</a>
                                    @endif
                                    <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">{{ $statusLabel[$claim->status] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
