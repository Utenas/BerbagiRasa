<x-app-layout>
    @php
        $statusLabel = ['active' => 'Aktif', 'picked_up' => 'Sudah diambil', 'no_show' => 'Tidak datang', 'cancelled' => 'Dibatalkan', 'expired' => 'Kedaluwarsa'];
        $verifLabel = ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'];
        $displayName = $mode === 'umkm' ? $business->name : $user->name;
        $about = $mode === 'umkm' ? $business->description : $user->bio;
        $cover = $mode === 'umkm' ? $business->cover : null;
    @endphp

    <div class="mx-auto max-w-4xl pb-6 lg:my-8 lg:overflow-hidden lg:rounded-3xl lg:border lg:border-coklat lg:bg-krem lg:shadow-sm" x-data="{ tab: 'detail' }">
        <div class="bg-hijau px-4 pb-3 pt-1 lg:hidden">
            <div class="flex rounded-full bg-hijau-tua p-1">
                <form method="POST" action="{{ route('mode.switch') }}" class="flex-1">
                    @csrf
                    <input type="hidden" name="mode" value="user">
                    <input type="hidden" name="from" value="me">
                    <button type="submit" class="w-full rounded-full py-1.5 text-sm {{ $mode === 'user' ? 'bg-krem font-semibold text-hijau-tua' : 'text-white' }}">Pengguna</button>
                </form>
                @if ($business)
                    <form method="POST" action="{{ route('mode.switch') }}" class="flex-1">
                        @csrf
                        <input type="hidden" name="mode" value="umkm">
                        <input type="hidden" name="from" value="me">
                        <button type="submit" class="w-full rounded-full py-1.5 text-sm {{ $mode === 'umkm' ? 'bg-krem font-semibold text-hijau-tua' : 'text-white' }}">UMKM</button>
                    </form>
                @else
                    <a href="{{ route('business.edit') }}" class="flex-1 rounded-full py-1.5 text-center text-sm text-white">UMKM (daftar)</a>
                @endif
            </div>
        </div>

        <div class="px-4 pt-3"><x-flash /></div>

        <div class="h-32 w-full bg-green-100 lg:h-52">
            @if ($cover)
                <img src="{{ \App\Support\BlobStorage::url($cover) }}" alt="Foto latar" class="h-32 w-full object-cover lg:h-52">
            @endif
        </div>

        <div class="-mt-12 lg:-mt-16 flex flex-col items-center px-4 text-center">
            @if ($user->avatar)
                <img src="{{ \App\Support\BlobStorage::url($user->avatar) }}" alt="Foto profil" class="h-24 w-24 lg:h-32 lg:w-32 rounded-full border-4 border-latar object-cover">
            @else
                <div class="flex h-24 w-24 lg:h-32 lg:w-32 items-center justify-center rounded-full border-4 border-latar bg-coklat text-4xl font-semibold text-krem">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
            @endif
            <h2 class="mt-2 text-xl font-semibold text-gray-900">{{ $displayName }}</h2>
            <div class="text-sm text-gray-600">{{ $stat }}</div>
            @if ($about)
                <p class="mt-2 max-w-sm text-sm text-gray-800">{{ $about }}</p>
            @endif
        </div>

        <div class="flex flex-wrap gap-2 px-4 pt-4">
            @if ($mode === 'umkm')
                <a href="{{ route('business.edit') }}" class="flex-1 rounded-lg bg-hijau py-2 text-center text-sm font-semibold text-white hover:bg-hijau-tua"><i class="ti ti-pencil"></i> Edit profil usaha</a>
                <a href="{{ route('me.edit') }}" class="rounded-lg border border-coklat bg-krem px-3 py-2 text-sm font-semibold text-gray-700">Foto dan bio</a>
            @else
                <a href="{{ route('me.edit') }}" class="flex-1 rounded-lg bg-hijau py-2 text-center text-sm font-semibold text-white hover:bg-hijau-tua"><i class="ti ti-pencil"></i> Edit profil</a>
            @endif
            <a href="{{ route('feedback.create') }}" class="rounded-lg border border-coklat bg-krem px-3 py-2 text-sm font-semibold text-gray-700" title="Lapor bug atau beri masukan"><i class="ti ti-message-2"></i></a>
            <a href="{{ route('profile.edit') }}" class="rounded-lg border border-coklat bg-krem px-3 py-2 text-sm font-semibold text-gray-700" title="Pengaturan akun"><i class="ti ti-settings"></i></a>
        </div>

        <div class="mt-4 flex border-b border-coklat px-2">
            <button type="button" @click="tab = 'detail'" :class="tab === 'detail' ? 'border-b-2 border-hijau font-semibold text-hijau-tua' : 'text-gray-600'" class="px-4 py-2 text-sm">Detail</button>
            <button type="button" @click="tab = 'ulasan'" :class="tab === 'ulasan' ? 'border-b-2 border-hijau font-semibold text-hijau-tua' : 'text-gray-600'" class="px-4 py-2 text-sm">Ulasan</button>
            <button type="button" @click="tab = 'riwayat'" :class="tab === 'riwayat' ? 'border-b-2 border-hijau font-semibold text-hijau-tua' : 'text-gray-600'" class="px-4 py-2 text-sm">Riwayat</button>
        </div>

        <div class="px-4 py-4 text-sm text-gray-800">
            <div x-show="tab === 'detail'" class="space-y-3">
                @if ($mode === 'umkm')
                    <div><i class="ti ti-map-pin text-gray-600"></i> {{ $business->address }}</div>
                    @if ($business->open_time && $business->close_time)
                        <div><i class="ti ti-clock text-gray-600"></i> {{ substr($business->open_time, 0, 5) }} - {{ substr($business->close_time, 0, 5) }}</div>
                    @endif
                    <div><i class="ti ti-circle-check text-gray-600"></i> Status: {{ $verifLabel[$business->verification_status] }}</div>
                @else
                    <div><i class="ti ti-mail text-gray-600"></i> {{ $user->email }}</div>
                    <div><i class="ti ti-calendar text-gray-600"></i> Bergabung {{ $user->created_at->locale('id')->translatedFormat('F Y') }}</div>
                @endif
            </div>

            <div x-show="tab === 'ulasan'" x-cloak class="space-y-2">
                @forelse ($reviews as $review)
                    <div class="rounded-lg border border-coklat bg-krem px-4 py-3">
                        <div class="flex items-center justify-between">
                            <span class="font-medium text-gray-900">
                                {{ $mode === 'umkm' ? \Illuminate\Support\Str::of($review->claim->user->name)->before(' ') : $review->claim->food->business->name }}
                            </span>
                            @if ($review->rating)
                                <span class="text-amber-600">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                            @endif
                        </div>
                        @if ($review->comment)
                            <p class="mt-1 text-gray-700">{{ $review->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada ulasan.</p>
                @endforelse
            </div>

            <div x-show="tab === 'riwayat'" x-cloak class="space-y-2">
                @forelse ($history as $claim)
                    <div class="flex items-center justify-between rounded-lg border border-coklat bg-krem px-4 py-3">
                        <div>
                            <div class="font-medium text-gray-900">{{ $claim->food->name }}</div>
                            <div class="text-xs text-gray-600">
                                {{ $mode === 'umkm' ? \Illuminate\Support\Str::of($claim->user->name)->before(' ') : $claim->food->business->name }}
                                · {{ $claim->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">{{ $statusLabel[$claim->status] }}</span>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada riwayat.</p>
                @endforelse
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="px-4">
            @csrf
            <button type="submit" class="w-full rounded-lg border border-red-300 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"><i class="ti ti-logout"></i> Keluar</button>
        </form>
    </div>
</x-app-layout>
