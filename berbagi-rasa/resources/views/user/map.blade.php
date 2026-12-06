<x-app-layout>
    <div class="relative">
        <div id="map" class="w-full" style="height: calc(100vh - 8rem)"></div>

        <button type="button" id="locate" class="absolute right-3 top-3 z-[500] rounded-md bg-krem px-3 py-2 text-sm font-semibold text-hijau-tua shadow">
            <i class="ti ti-current-location"></i> Lokasi saya
        </button>

        @if ($businesses->isEmpty())
            <div class="absolute inset-x-4 bottom-4 z-[500] rounded-lg border border-coklat bg-krem p-3 text-sm text-gray-700 shadow">
                Belum ada warung dengan makanan tersedia saat ini.
            </div>
        @endif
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

            data.forEach((b) => {
                const box = document.createElement('div');

                const title = document.createElement('strong');
                title.textContent = b.name;
                box.appendChild(title);

                const addr = document.createElement('div');
                addr.textContent = b.address;
                box.appendChild(addr);

                const list = document.createElement('ul');
                b.foods.forEach((f) => {
                    const li = document.createElement('li');
                    li.textContent = f.name + ' (sisa ' + f.left + ')';
                    list.appendChild(li);
                });
                box.appendChild(list);

                const link = document.createElement('a');
                link.href = b.url;
                link.textContent = 'Lihat profil dan ambil';
                link.style.color = '#4A6317';
                link.style.fontWeight = '600';
                box.appendChild(link);

                L.marker([b.lat, b.lng]).addTo(map).bindPopup(box);
            });

            document.getElementById('locate').addEventListener('click', () => {
                navigator.geolocation.getCurrentPosition(
                    (p) => {
                        const here = [p.coords.latitude, p.coords.longitude];
                        L.circleMarker(here, { radius: 8, color: '#4A6317', fillColor: '#6B8E23', fillOpacity: 0.8 }).addTo(map);
                        map.setView(here, 15);
                    },
                    () => alert('Izin lokasi ditolak atau tidak tersedia.')
                );
            });
        });
    </script>
</x-app-layout>
