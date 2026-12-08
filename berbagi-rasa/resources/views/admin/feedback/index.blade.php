<x-app-layout>
    @php
        $categoryLabel = ['bug' => 'Bug', 'feedback' => 'Masukan'];
        $statusLabel = ['new' => 'Baru', 'reviewed' => 'Ditinjau', 'resolved' => 'Selesai'];
        $query = request()->only(['bulan', 'kategori', 'status']) + ['bulan' => $month];
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Kotak Masukan</h2>
            <a href="{{ route('admin.feedback.print', $query) }}" class="inline-flex items-center px-4 py-2 bg-hijau hover:bg-hijau-tua text-white text-sm font-semibold rounded-md">Cetak PDF</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" action="{{ route('admin.feedback.index') }}" class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end">
                <div>
                    <label for="bulan" class="block text-sm text-gray-600">Bulan</label>
                    <input type="month" id="bulan" name="bulan" value="{{ $month }}" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                </div>
                <div>
                    <label for="kategori" class="block text-sm text-gray-600">Jenis</label>
                    <select id="kategori" name="kategori" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                        <option value="">Semua</option>
                        <option value="bug" @selected(request('kategori') === 'bug')>Bug</option>
                        <option value="feedback" @selected(request('kategori') === 'feedback')>Masukan</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm text-gray-600">Status</label>
                    <select id="status" name="status" class="rounded-md border-gray-300 focus:border-hijau focus:ring-hijau">
                        <option value="">Semua</option>
                        @foreach ($statusLabel as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <x-primary-button>Terapkan</x-primary-button>
            </form>

            <div class="bg-krem border border-coklat rounded-xl p-6 text-gray-800">
                <p class="mb-4 text-sm text-gray-600">{{ $start->locale('id')->translatedFormat('F Y') }} · {{ $items->count() }} laporan</p>

                @if ($items->isEmpty())
                    <p class="text-gray-500">Belum ada laporan pada periode ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-coklat text-gray-600">
                                    <th class="py-2 pe-2">Tanggal</th>
                                    <th class="py-2 pe-2">Pengirim</th>
                                    <th class="py-2 pe-2">Jenis</th>
                                    <th class="py-2 pe-2">Isi</th>
                                    <th class="py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr class="border-b border-coklat align-top">
                                        <td class="py-2 pe-2 whitespace-nowrap">{{ $item->created_at->format('d M Y, H:i') }}</td>
                                        <td class="py-2 pe-2">{{ $item->user?->name ?? '(akun dihapus)' }}</td>
                                        <td class="py-2 pe-2">{{ $categoryLabel[$item->category] }}</td>
                                        <td class="py-2 pe-2">
                                            <div class="font-medium text-gray-900">{{ $item->title }}</div>
                                            <div class="whitespace-pre-line text-gray-600">{{ $item->message }}</div>
                                        </td>
                                        <td class="py-2">
                                            <form method="POST" action="{{ route('admin.feedback.status', $item) }}" class="flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="rounded-md border-gray-300 py-1 text-xs focus:border-hijau focus:ring-hijau">
                                                    @foreach ($statusLabel as $value => $label)
                                                        <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="rounded-md bg-hijau px-2 py-1 text-xs font-semibold text-white hover:bg-hijau-tua">Simpan</button>
                                            </form>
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
