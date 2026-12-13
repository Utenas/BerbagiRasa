import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import '@tabler/icons-webfont/dist/tabler-icons.min.css';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

window.Alpine = Alpine;
Alpine.start();

L.Icon.Default.mergeOptions({ iconUrl, iconRetinaUrl, shadowUrl });
window.L = L;
