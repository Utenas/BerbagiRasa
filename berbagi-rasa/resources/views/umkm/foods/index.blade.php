<x-app-layout>
    @php
        $statusLabel = ['available' => 'Tersedia', 'sold_out' => 'Habis', 'closed' => 'Ditutup', 'expired' => 'Kedaluwarsa'];
        $statusClass = [
            'available' => 'bg-green-100 text-hijau-tua',
            'sold_out' => 'bg-gray-200 text-gray-600',
            'closed' => 'bg-amber-100 text-amber-800',
            'expired' => 'bg-red-100 text-red-800',
        ];
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Posting Makanan</h2>
            @if ($business && $business->verification_status === 'verified')
                <a href="{{ route('umkm.foods.create') }}" class="inline-flex items-center px-4 py-2 bg-hijau hover:bg-hijau-tua text-white text-sm font-semibold rounded-md">+ Posting baru</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md border border-hijau bg-green-100 px-4 py-3 text-hijau-tua">{{ session('success') }}</div>
            @endif

            <div class="bg-krem border border-coklat sm:rounded-lg p-6 text-gray-800">
                @if (! $business)
                    <p>Kamu belum mendaftarkan usaha. <a href="{{ route('business.edit') }}" class="underline text-hijau-tua">Daftarkan usahamu</a> dulu.</p>
                @elseif ($business->verification_status === 'pending')
                    <p>Usahamu sedang menunggu verifikasi admin. Kamu bisa memposting makanan setelah disetujui.</p>
                @elseif ($business->verification_status === 'rejected')
                    <p>Pendaftaran usahamu ditolak admin. <a href="{{ route('business.edit') }}" class="underline text-hijau-tua">Perbarui data usaha</a> lalu ajukan ulang.</p>
                @elseif ($foods->isEmpty())
                    <p class="text-gray-500">Belum ada postingan. Klik "Posting baru" untuk memulai.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-coklat text-gray-600">
                                    <th class="py-2 pe-2">Foto</th>
                                    <th class="py-2 pe-2">Nama</th>
                                    <th class="py-2 pe-2">Tipe</th>
                                    <th class="py-2 pe-2">Sisa</th>
                                    <th class="py-2 pe-2">Batas ambil</th>
                                    <th class="py-2 pe-2">Status</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($foods as $food)
                                    <tr class="border-b border-coklat align-middle">
                                        <td class="py-2 pe-2"><img src="{{ \App\Support\BlobStorage::url($food->photo) }}" alt="{{ $food->name }}" class="h-14 w-14 rounded-md object-cover"></td>
                                        <td class="py-2 pe-2">
                                            {{ $food->name }}
                                            @if ($food->note)
                                                <div class="text-xs text-gray-500">{{ $food->note }}</div>
                                            @endif
                                        </td>
                                        <td class="py-2 pe-2">{{ $food->type === 'food' ? 'Makanan' : 'Minuman' }}</td>
                                        <td class="py-2 pe-2">{{ $food->quantity_left }} / {{ $food->quantity_total }}</td>
                                        <td class="py-2 pe-2">{{ $food->pickup_deadline->format('d M Y, H:i') }}</td>
                                        <td class="py-2 pe-2"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass[$food->display_status] }}">{{ $statusLabel[$food->display_status] }}</span></td>
                                        <td class="py-2">
                                            @if ($food->display_status === 'available')
                                                <form method="POST" action="{{ route('umkm.foods.close', $food) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-md bg-amber-700 px-3 py-1 text-xs font-semibold text-white hover:bg-amber-800">Tutup</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
