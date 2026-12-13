<x-app-layout>
    @php
        $statusLabel = ['picked_up' => 'Sudah diambil', 'no_show' => 'Tidak datang', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Klaim Masuk</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <x-flash />

            <div>
                <h3 class="mb-3 font-semibold text-gray-800">Menunggu diambil</h3>
                @forelse ($active as $claim)
                    <div class="mb-3 flex flex-col gap-3 rounded-xl border border-hijau bg-krem p-4 sm:flex-row sm:items-center sm:justify-between"
                         x-data="{ end: {{ $claim->expires_at->timestamp * 1000 }}, now: Date.now() }"
                         x-init="setInterval(() => now = Date.now(), 1000)">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $claim->food->name }} · {{ $claim->user->name }}</div>
                            <div class="text-sm text-gray-600">
                                Kode: <span class="font-bold tracking-widest text-hijau-tua">{{ $claim->code }}</span>
                                · sisa <span x-text="(() => { const s = Math.max(0, Math.floor((end - now) / 1000)); return Math.floor(s / 60) + ' menit ' + (s % 60) + ' detik'; })()"></span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('umkm.claims.pickup', $claim) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-md bg-hijau px-4 py-2 text-sm font-semibold text-white hover:bg-hijau-tua">Sudah diambil</button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500">Tidak ada klaim yang menunggu.</p>
                @endforelse
            </div>

            @if ($needsMark->isNotEmpty())
                <div>
                    <h3 class="mb-1 font-semibold text-gray-800">Waktu habis, belum diambil</h3>
                    <p class="mb-3 text-sm text-gray-500">Tandai "tidak datang" kalau pengguna memang tidak muncul (bisa dilakukan sampai 24 jam). Pengguna yang berulang kali tidak datang akan dijeda klaimnya.</p>
                    @foreach ($needsMark as $claim)
                        <div class="mb-3 flex flex-col gap-3 rounded-xl border border-coklat bg-krem p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <div class="font-semibold text-gray-900">{{ $claim->food->name }} · {{ $claim->user->name }}</div>
                                <div class="text-sm text-gray-600">Kode {{ $claim->code }} · habis pukul {{ $claim->expires_at->format('H:i') }}</div>
                            </div>
                            <form method="POST" action="{{ route('umkm.claims.noshow', $claim) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-md bg-amber-700 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-800">Tidak datang</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($history->isNotEmpty())
                <div>
                    <h3 class="mb-3 font-semibold text-gray-800">Riwayat</h3>
                    <div class="divide-y divide-coklat rounded-xl border border-coklat bg-krem">
                        @foreach ($history as $claim)
                            <div class="flex items-center justify-between px-4 py-3 text-sm">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $claim->food->name }} · {{ $claim->user->name }}</div>
                                    <div class="text-gray-500">{{ $claim->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">{{ $statusLabel[$claim->status] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
