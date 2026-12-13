<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Laporan</h2>
    </x-slot>

    @php
        $query = ['periode' => $period, 'tanggal' => $date->toDateString()];
    @endphp

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('umkm.reports.index') }}" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <div>
                    <label for="periode" class="block text-sm text-gray-600">Periode</label>
                    <select id="periode" name="periode" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                        <option value="mingguan" @selected($period === 'mingguan')>Mingguan</option>
                        <option value="bulanan" @selected($period === 'bulanan')>Bulanan</option>
                    </select>
                </div>
                <div>
                    <label for="tanggal" class="block text-sm text-gray-600">Tanggal acuan</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ $date->toDateString() }}" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                </div>
                <x-primary-button>Tampilkan</x-primary-button>
                <a href="{{ route('umkm.reports.pdf', $query) }}" class="rounded-md border border-hijau px-4 py-2 text-sm font-semibold text-hijau-tua hover:bg-latar">Cetak PDF</a>
                <a href="{{ route('umkm.reports.excel', $query) }}" class="rounded-md border border-hijau px-4 py-2 text-sm font-semibold text-hijau-tua hover:bg-latar">Unduh Excel</a>
            </form>

            <div class="bg-krem border border-coklat rounded-xl p-6 text-gray-800">
                <p class="mb-4 font-semibold text-hijau-tua">{{ $business->name }} · {{ $label }}</p>

                <div class="grid grid-cols-2 gap-3 text-sm sm:grid-cols-3 lg:grid-cols-6">
                    <div><div class="text-2xl font-bold">{{ $summary['posts'] }}</div>Postingan</div>
                    <div><div class="text-2xl font-bold">{{ $summary['portions'] }}</div>Porsi diposting</div>
                    <div><div class="text-2xl font-bold">{{ $summary['claims'] }}</div>Klaim</div>
                    <div><div class="text-2xl font-bold text-hijau-tua">{{ $summary['picked_up'] }}</div>Diambil</div>
                    <div><div class="text-2xl font-bold text-amber-700">{{ $summary['no_show'] }}</div>Tidak datang</div>
                    <div><div class="text-2xl font-bold text-gray-500">{{ $summary['other'] }}</div>Batal/kedaluwarsa</div>
                </div>

                @if ($claims->isEmpty())
                    <p class="mt-6 text-gray-500">Belum ada klaim pada periode ini.</p>
                @else
                    <div class="mt-6 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-coklat text-gray-600">
                                    <th class="py-2 pe-2">Tanggal</th>
                                    <th class="py-2 pe-2">Makanan/Minuman</th>
                                    <th class="py-2 pe-2">Pengambil</th>
                                    <th class="py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($claims as $claim)
                                    <tr class="border-b border-coklat">
                                        <td class="py-2 pe-2 whitespace-nowrap">{{ $claim->created_at->format('d M Y, H:i') }}</td>
                                        <td class="py-2 pe-2">{{ $claim->food->name }}</td>
                                        <td class="py-2 pe-2">{{ $claim->user->name }}</td>
                                        <td class="py-2">{{ $statusLabel[$claim->status] }}</td>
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
