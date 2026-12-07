@php
    $mapId = $mapId ?? 'map-picker';
    $latVal = old('latitude', $lat ?? '');
    $lngVal = old('longitude', $lng ?? '');
    $alamatInputId = $alamatInputId ?? 'alamat';
@endphp

<div class="mb-3">
    <label class="form-label small fw-semibold mb-1">{{ $label ?? 'Pin Lokasi di Peta' }}</label>
    <div class="input-group input-group-sm mb-2">
        <input type="text" id="{{ $mapId }}-search" class="form-control" placeholder="Cari nama jalan / desa / kota...">
        <button type="button" class="btn btn-outline-primary" id="{{ $mapId }}-btn-search">Cari</button>
        <button type="button" class="btn btn-outline-success" id="{{ $mapId }}-btn-gps">Lokasi Saya</button>
    </div>
    <div id="{{ $mapId }}" style="height: 260px; border-radius: 6px; border: 1px solid #ced4da; z-index: 1;"></div>
    <div class="row g-2 mt-1">
        <div class="col-6">
            <input type="text" name="latitude" id="{{ $mapId }}-lat" class="form-control form-control-sm bg-light" value="{{ $latVal }}" placeholder="Latitude" readonly>
        </div>
        <div class="col-6">
            <input type="text" name="longitude" id="{{ $mapId }}-lng" class="form-control form-control-sm bg-light" value="{{ $lngVal }}" placeholder="Longitude" readonly>
        </div>
    </div>
    <div class="form-text" id="{{ $mapId }}-status">Klik pada peta, geser pin, cari alamat, atau tekan "Lokasi Saya".</div>
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endpush
@endonce

@push('scripts')
<script>
(function() {
    const latInput = document.getElementById('{{ $mapId }}-lat');
    const lngInput = document.getElementById('{{ $mapId }}-lng');
    const searchInput = document.getElementById('{{ $mapId }}-search');
    const btnSearch = document.getElementById('{{ $mapId }}-btn-search');
    const btnGps = document.getElementById('{{ $mapId }}-btn-gps');
    const statusEl = document.getElementById('{{ $mapId }}-status');
    const alamatEl = document.getElementById('{{ $alamatInputId }}');

    const initLat = parseFloat(latInput.value) || -7.1507;
    const initLng = parseFloat(lngInput.value) || 111.8818;
    const hasInit = latInput.value !== '' && lngInput.value !== '';

    const map = L.map('{{ $mapId }}').setView([initLat, initLng], hasInit ? 16 : 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    let marker = null;

    function setPin(lat, lng, fetchAddress = false) {
        const latNum = parseFloat(lat);
        const lngNum = parseFloat(lng);
        latInput.value = latNum.toFixed(7);
        lngInput.value = lngNum.toFixed(7);

        if (!marker) {
            marker = L.marker([latNum, lngNum], { draggable: true }).addTo(map);
            marker.on('dragend', (e) => {
                const pos = e.target.getLatLng();
                setPin(pos.lat, pos.lng, true);
            });
        } else {
            marker.setLatLng([latNum, lngNum]);
        }
        map.setView([latNum, lngNum], Math.max(map.getZoom(), 16));

        if (fetchAddress && alamatEl && !alamatEl.value.trim()) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latNum}&lon=${lngNum}`)
                .then(r => r.json())
                .then(d => {
                    if (d && d.display_name && !alamatEl.value.trim()) {
                        alamatEl.value = d.display_name;
                    }
                })
                .catch(() => {});
        }
    }

    if (hasInit) {
        setPin(initLat, initLng, false);
    }

    map.on('click', (e) => {
        setPin(e.latlng.lat, e.latlng.lng, true);
        statusEl.textContent = 'Lokasi dipilih. Geser pin jika perlu penyesuaian.';
    });

    async function doSearch() {
        const q = searchInput.value.trim();
        if (!q) return;
        statusEl.textContent = 'Mencari lokasi...';
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=id&q=${encodeURIComponent(q)}`);
            const data = await res.json();
            if (data && data.length > 0) {
                setPin(data[0].lat, data[0].lon, false);
                if (alamatEl && !alamatEl.value.trim()) {
                    alamatEl.value = data[0].display_name;
                }
                statusEl.textContent = 'Ditemukan: ' + data[0].display_name;
            } else {
                statusEl.textContent = 'Lokasi tidak ditemukan. Coba kata kunci lain atau klik langsung di peta.';
            }
        } catch (err) {
            statusEl.textContent = 'Gagal mencari alamat. Pastikan koneksi internet aktif.';
        }
    }

    btnSearch.addEventListener('click', doSearch);
    searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            doSearch();
        }
    });

    btnGps.addEventListener('click', () => {
        if (!navigator.geolocation) {
            statusEl.textContent = 'Browser tidak mendukung GPS.';
            return;
        }
        statusEl.textContent = 'Mengambil lokasi perangkat...';
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                setPin(pos.coords.latitude, pos.coords.longitude, true);
                statusEl.textContent = 'Lokasi saat ini berhasil diambil.';
            },
            () => {
                statusEl.textContent = 'Izin lokasi ditolak atau GPS tidak aktif.';
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });
})();
</script>
@endpush
