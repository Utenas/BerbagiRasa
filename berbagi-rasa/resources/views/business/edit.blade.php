<x-app-layout>
    @php
        $field = 'block mt-1 w-full border-gray-300 focus:border-hijau focus:ring-hijau rounded-md shadow-sm';
        $status = $business?->verification_status;
    @endphp

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-hijau-tua leading-tight">{{ $business ? 'Profil Usaha' : 'Daftar Jadi UMKM' }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-flash />

            @if ($status === 'pending')
                <div class="mb-4 rounded-md border border-amber-300 bg-amber-100 px-4 py-3 text-amber-800">Menunggu verifikasi admin. Kamu bisa memposting makanan setelah disetujui.</div>
            @elseif ($status === 'rejected')
                <div class="mb-4 rounded-md border border-red-300 bg-red-100 px-4 py-3 text-red-800">Pendaftaran ditolak. Perbarui datanya, lalu simpan untuk mengajukan ulang.</div>
            @elseif ($status === 'verified')
                <div class="mb-4 rounded-md border border-hijau bg-green-100 px-4 py-3 text-hijau-tua">Usahamu sudah terverifikasi.</div>
            @endif

            @if (! $business)
                <div class="mb-6 rounded-2xl border border-coklat bg-krem p-6">
                    <h3 class="text-lg font-semibold text-hijau-tua">Kenapa bergabung sebagai UMKM?</h3>
                    <ul class="mt-3 space-y-2 text-gray-700">
                        <li class="flex gap-2"><i class="ti ti-speakerphone mt-0.5 text-hijau"></i> Promosi gratis lewat profil warung dan ulasan pengambil.</li>
                        <li class="flex gap-2"><i class="ti ti-trash-off mt-0.5 text-hijau"></i> Sisa dagangan tidak terbuang, warga mengambil sendiri di lokasi.</li>
                        <li class="flex gap-2"><i class="ti ti-report-analytics mt-0.5 text-hijau"></i> Laporan mingguan atau bulanan otomatis (PDF dan Excel).</li>
                        <li class="flex gap-2"><i class="ti ti-shield-check mt-0.5 text-hijau"></i> Usahamu diverifikasi admin dulu agar tepercaya.</li>
                    </ul>
                </div>
            @endif

            <div class="bg-krem border border-coklat rounded-xl p-6">
                <form method="POST" action="{{ route('business.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="name" value="Nama usaha" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $business?->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="address" value="Alamat" />
                        <x-text-input id="address" name="address" type="text" class="block mt-1 w-full" :value="old('address', $business?->address)" required />
                        <x-input-error :messages="$errors->get('address')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="open_time" value="Jam buka" />
                            <x-text-input id="open_time" name="open_time" type="time" class="block mt-1 w-full" :value="old('open_time', $business?->open_time ? substr($business->open_time, 0, 5) : null)" />
                            <x-input-error :messages="$errors->get('open_time')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="close_time" value="Jam tutup" />
                            <x-text-input id="close_time" name="close_time" type="time" class="block mt-1 w-full" :value="old('close_time', $business?->close_time ? substr($business->close_time, 0, 5) : null)" />
                            <x-input-error :messages="$errors->get('close_time')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="description" value="Deskripsi singkat (opsional)" />
                        <textarea id="description" name="description" rows="3" class="{{ $field }}">{{ old('description', $business?->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="cover" value="Foto latar profil usaha (opsional, maksimal 3 MB)" />
                        @if ($business?->cover)
                            <img src="{{ \App\Support\BlobStorage::url($business->cover) }}" alt="Foto latar" class="mt-1 h-24 w-full rounded-md object-cover">
                        @endif
                        <input id="cover" name="cover" type="file" accept="image/*" class="block mt-1 w-full text-sm">
                        <x-input-error :messages="$errors->get('cover')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Lokasi usaha (klik peta atau geser pin)" />
                        <div id="map" class="mt-1 h-72 w-full rounded-md border border-coklat"></div>
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude', $business?->latitude) }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude', $business?->longitude) }}">
                        <p id="coord-info" class="mt-1 text-xs text-gray-600">Belum ada lokasi dipilih.</p>
                        <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                        <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ $business ? 'Simpan' : 'Daftar' }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const info = document.getElementById('coord-info');
            const bounds = L.latLngBounds([-4.3, 114.2], [-1.2, 116.7]);
            const hasPoint = latInput.value !== '' && lngInput.value !== '';
            const start = hasPoint ? [parseFloat(latInput.value), parseFloat(lngInput.value)] : [-3.3194, 114.5906];

            const map = L.map('map', { maxBounds: bounds, maxBoundsViscosity: 1.0, minZoom: 8 }).setView(start, 14);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            let marker = null;

            function setPoint(latlng) {
                latInput.value = latlng.lat.toFixed(7);
                lngInput.value = latlng.lng.toFixed(7);
                info.textContent = 'Lokasi dipilih: ' + latInput.value + ', ' + lngInput.value;

                if (marker === null) {
                    marker = L.marker(latlng, { draggable: true }).addTo(map);
                    marker.on('dragend', () => setPoint(marker.getLatLng()));
                } else {
                    marker.setLatLng(latlng);
                }
            }

            if (hasPoint) {
                setPoint(L.latLng(start[0], start[1]));
            }

            map.on('click', (e) => setPoint(e.latlng));
        });
    </script>
</x-app-layout>
