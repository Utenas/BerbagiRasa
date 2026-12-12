<x-app-layout>
    @php
        $field = 'block mt-1 w-full border-gray-300 focus:border-hijau focus:ring-hijau rounded-md shadow-sm';
        $categoryLabel = ['bug' => 'Laporan bug', 'feedback' => 'Masukan'];
        $statusLabel = ['new' => 'Baru', 'reviewed' => 'Ditinjau', 'resolved' => 'Selesai'];
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">Lapor Bug / Beri Masukan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-krem border border-coklat rounded-xl p-6">
                <form method="POST" action="{{ route('feedback.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="category" value="Jenis" />
                        <select id="category" name="category" required class="{{ $field }}">
                            <option value="bug" @selected(old('category') === 'bug')>Laporan bug</option>
                            <option value="feedback" @selected(old('category') === 'feedback')>Masukan / saran</option>
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="title" value="Judul singkat" />
                        <x-text-input id="title" name="title" type="text" class="block mt-1 w-full" :value="old('title')" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="message" value="Ceritakan masalah atau masukanmu" />
                        <textarea id="message" name="message" rows="5" required class="{{ $field }}">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Kirim</x-primary-button>
                    </div>
                </form>
            </div>

            @if ($mine->isNotEmpty())
                <div>
                    <h3 class="mb-3 font-semibold text-gray-800">Laporan terakhirmu</h3>
                    <div class="bg-krem border border-coklat rounded-xl divide-y divide-coklat">
                        @foreach ($mine as $item)
                            <div class="flex items-center justify-between px-4 py-3 text-sm">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $item->title }}</div>
                                    <div class="text-gray-500">{{ $categoryLabel[$item->category] }} · {{ $item->created_at->format('d M Y, H:i') }}</div>
                                </div>
                                <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-700">{{ $statusLabel[$item->status] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
