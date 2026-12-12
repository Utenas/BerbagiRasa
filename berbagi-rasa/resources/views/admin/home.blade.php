<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Beranda Admin</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <a href="{{ route('admin.businesses.index') }}" class="rounded-xl border border-coklat bg-krem p-5 hover:shadow-md">
                    <div class="text-3xl font-bold text-amber-700">{{ $pending }}</div>
                    <div class="text-sm text-gray-600">UMKM menunggu verifikasi</div>
                </a>
                <a href="{{ route('admin.businesses.index', ['status' => 'verified']) }}" class="rounded-xl border border-coklat bg-krem p-5 hover:shadow-md">
                    <div class="text-3xl font-bold text-hijau-tua">{{ $verified }}</div>
                    <div class="text-sm text-gray-600">UMKM terverifikasi</div>
                </a>
                <a href="{{ route('admin.feedback.index') }}" class="rounded-xl border border-coklat bg-krem p-5 hover:shadow-md">
                    <div class="text-3xl font-bold text-amber-700">{{ $newFeedback }}</div>
                    <div class="text-sm text-gray-600">Masukan baru</div>
                </a>
                <div class="rounded-xl border border-coklat bg-krem p-5">
                    <div class="text-3xl font-bold text-hijau-tua">{{ $saved }}</div>
                    <div class="text-sm text-gray-600">Porsi terselamatkan</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
