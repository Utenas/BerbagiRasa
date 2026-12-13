<x-app-layout>
    <div class="lg:flex lg:gap-6 lg:p-8">
        <div class="relative lg:flex-1">
            <div id="map" class="h-[calc(100vh_-_8rem)] w-full lg:h-[calc(100vh_-_4rem)] lg:rounded-3xl lg:shadow-md"></div>

            <button type="button" id="locate" class="absolute right-3 top-3 z-[500] rounded-xl bg-krem px-4 py-2 text-sm font-semibold text-hijau-tua shadow">
                <i class="ti ti-current-location"></i> Lokasi saya
            </button>

            @if ($businesses->isEmpty())
                <div class="absolute inset-x-4 bottom-4 z-[500] rounded-xl border border-coklat bg-krem p-3 text-sm text-gray-700 shadow">
                    Belum ada warung dengan makanan tersedia saat ini.
                </div>
            @endif
        </div>

        <aside class="hidden w-80 shrink-0 lg:block">
            <h2 class="text-xl font-bold text-hijau-tua">Warung dengan makanan tersedia</h2>
            <div class="mt-4 max-h-[calc(100vh_-_9rem)] space-y-3 overflow-y-auto pr-1">
                @forelse ($businesses as $i => $b)
                    <button type="button" data-i="{{ $i }}" class="biz w-full rounded-2xl border border-coklat bg-krem p-4 text-left transition hover:shadow-md">
                        <div class="flex gap-3">
                            @if (! empty($b['foods'][0]['photo']))
                                <img src="{{ $b['foods'][0]['photo'] }}" alt="{{ $b['foods'][0]['name'] }}" class="h-16 w-16 shrink-0 rounded-xl object-cover">
                            @endif
                            <div class="min-w-0">
                                <div class="font-semibold text-gray-900">{{ $b['name'] }}</div>
                                <div class="truncate text-sm text-gray-600">{{ $b['address'] }}</div>
                                <div class="mt-1 text-xs font-semibold text-hijau-tua">{{ count($b['foods']) }} makanan tersedia</div>
                            </div>
                        </div>
                    </button>
                @empty
                    <p class="text-gray-600">Belum ada.</p>
                @endforelse
            </div>
        </aside>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const data = @json($businesses);
            const bounds = L.latLngBounds([-4.3, 114.2], [-1.2, 116.7]);
            const map = L.map('map', { maxBounds: bounds, maxBoundsViscosity: 1.0, minZoom: 8 }).setView([-3.3194, 114.5906], 13);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            const pin = L.divIcon({
                className: '',
                html: '<svg viewBox="0 0 24 24" width="34" height="42"><path d="M12 2C7.6 2 4 5.5 4 9.9c0 5.6 8 12.1 8 12.1s8-6.5 8-12.1C20 5.5 16.4 2 12 2z" fill="#6F5846" stroke="#ffffff" stroke-width="1.5"/><circle cx="12" cy="10" r="3.2" fill="#ffffff"/></svg>',
                iconSize: [34, 42],
                iconAnchor: [17, 42],
                popupAnchor: [0, -38],
            });

            const markers = data.map((b) => {
                const box = document.createElement('div');
                box.style.width = '220px';

                const first = b.foods.find((f) => f.photo);
                if (first) {
                    const img = document.createElement('img');
                    img.src = first.photo;
                    img.alt = first.name;
                    img.style.cssText = 'width:100%;height:110px;object-fit:cover;border-radius:8px;margin-bottom:8px;background:#E4D7C5';
                    img.onerror = () => img.remove();
                    box.appendChild(img);
                }

                const title = document.createElement('strong');
                title.textContent = b.name;
                box.appendChild(title);

                const addr = document.createElement('div');
                addr.textContent = b.address;
                box.appendChild(addr);

                const list = document.createElement('ul');
                list.style.cssText = 'margin:6px 0;padding-left:18px;list-style:disc';
                b.foods.forEach((f) => {
                    const li = document.createElement('li');
                    li.textContent = f.name + ' (sisa ' + f.left + ')';
                    list.appendChild(li);
                });
                box.appendChild(list);

                const link = document.createElement('a');
                link.href = b.url;
                link.textContent = 'Lihat profil dan ambil';
                link.style.color = '#4F3E31';
                link.style.fontWeight = '600';
                box.appendChild(link);

                return L.marker([b.lat, b.lng], { icon: pin }).addTo(map).bindPopup(box, { minWidth: 220 });
            });

            document.querySelectorAll('.biz').forEach((el) => {
                el.addEventListener('click', () => {
                    const i = parseInt(el.dataset.i, 10);
                    map.setView([data[i].lat, data[i].lng], 16);
                    markers[i].openPopup();
                });
            });

            document.getElementById('locate').addEventListener('click', () => {
                navigator.geolocation.getCurrentPosition(
                    (p) => {
                        const here = [p.coords.latitude, p.coords.longitude];
                        L.circleMarker(here, { radius: 8, color: '#4F3E31', fillColor: '#6F5846', fillOpacity: 0.8 }).addTo(map);
                        map.setView(here, 15);
                    },
                    () => alert('Izin lokasi ditolak atau tidak tersedia.')
                );
            });
        });
    </script>
</x-app-layout>
