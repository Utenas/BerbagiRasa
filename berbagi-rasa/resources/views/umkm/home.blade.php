<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Beranda UMKM</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <a href="{{ route('umkm.foods.index') }}" class="rounded-xl border border-coklat bg-krem p-6 hover:shadow-md">
                    <div class="font-semibold text-hijau-tua">Posting makanan</div>
                    <p class="mt-1 text-sm text-gray-600">Bagikan makanan sisa hari ini.</p>
                </a>
                <a href="{{ route('umkm.claims.index') }}" class="rounded-xl border border-coklat bg-krem p-6 hover:shadow-md">
                    <div class="font-semibold text-hijau-tua">Klaim masuk</div>
                    <p class="mt-1 text-sm text-gray-600">Konfirmasi siapa yang sudah mengambil.</p>
                </a>
                <a href="{{ route('umkm.reports.index') }}" class="rounded-xl border border-coklat bg-krem p-6 hover:shadow-md">
                    <div class="font-semibold text-hijau-tua">Laporan</div>
                    <p class="mt-1 text-sm text-gray-600">Rekap mingguan/bulanan, cetak PDF atau Excel.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
