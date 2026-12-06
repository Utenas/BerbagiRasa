<x-app-layout>
    @php
        $tabs = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'all' => 'Semua'];
        $statusLabel = ['pending' => 'Menunggu', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
        $statusClass = ['pending' => 'bg-amber-100 text-amber-800', 'verified' => 'bg-green-100 text-hijau-tua', 'rejected' => 'bg-red-100 text-red-800'];
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Verifikasi UMKM</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            <div class="mb-4 flex flex-wrap gap-2">
                @foreach ($tabs as $value => $label)
                    <a href="{{ route('admin.businesses.index', ['status' => $value]) }}" class="rounded-full px-4 py-1 text-sm font-semibold {{ $status === $value ? 'bg-hijau text-white' : 'border border-hijau text-hijau-tua hover:bg-latar' }}">{{ $label }}</a>
                @endforeach
            </div>

            <div class="bg-krem border border-coklat rounded-xl p-6 text-gray-800">
                @if ($businesses->isEmpty())
                    <p class="text-gray-500">Tidak ada usaha pada kategori ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-coklat text-gray-600">
                                    <th class="py-2 pe-2">Usaha</th>
                                    <th class="py-2 pe-2">Pemilik</th>
                                    <th class="py-2 pe-2">Alamat</th>
                                    <th class="py-2 pe-2">Diajukan</th>
                                    <th class="py-2 pe-2">Status</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($businesses as $business)
                                    <tr class="border-b border-coklat align-top">
                                        <td class="py-2 pe-2">
                                            <div class="font-medium text-gray-900">{{ $business->name }}</div>
                                            <a href="https://www.openstreetmap.org/?mlat={{ $business->latitude }}&mlon={{ $business->longitude }}#map=17/{{ $business->latitude }}/{{ $business->longitude }}" target="_blank" rel="noopener" class="text-xs text-hijau-tua underline">Lihat lokasi</a>
                                        </td>
                                        <td class="py-2 pe-2">{{ $business->user->name }}<div class="text-xs text-gray-500">{{ $business->user->email }}</div></td>
                                        <td class="py-2 pe-2">{{ $business->address }}</td>
                                        <td class="py-2 pe-2 whitespace-nowrap">{{ $business->created_at->format('d M Y, H:i') }}</td>
                                        <td class="py-2 pe-2"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass[$business->verification_status] }}">{{ $statusLabel[$business->verification_status] }}</span></td>
                                        <td class="py-2">
                                            <form method="POST" action="{{ route('admin.businesses.status', $business) }}" class="flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                @if ($business->verification_status !== 'verified')
                                                    <button type="submit" name="verification_status" value="verified" class="rounded-md bg-hijau px-3 py-1 text-xs font-semibold text-white hover:bg-hijau-tua">Setujui</button>
                                                @endif
                                                @if ($business->verification_status !== 'rejected')
                                                    <button type="submit" name="verification_status" value="rejected" class="rounded-md bg-red-700 px-3 py-1 text-xs font-semibold text-white hover:bg-red-800">Tolak</button>
                                                @endif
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
