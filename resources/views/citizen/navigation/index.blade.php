@extends('layouts.citizen-report')

@section('title', 'Navigasi Aman')

@push('styles')
<style>
    .navigation-page { padding: 30px 0 38px; }
    .navigation-header { margin-bottom: 24px; }
    .navigation-header h1 { color: #172441; font-size: clamp(28px, 3vw, 38px); font-weight: 750; margin-bottom: 7px; }
    .navigation-header p { color: #586987; margin: 0; }
    .navigation-grid { display: grid; grid-template-columns: minmax(320px, 390px) minmax(0, 1fr); gap: 24px; align-items: stretch; }
    .navigation-panel, .navigation-map-card { background: #fff; border: 1px solid #dfe5f1; border-radius: 15px; }
    .navigation-panel { padding: 20px; display: flex; flex-direction: column; gap: 15px; }
    .navigation-panel h2 { font-size: 21px; font-weight: 700; margin: 0 0 1px; }
    .nav-field-wrap { position: relative; }
    .nav-field { width: 100%; border: 1px solid transparent; background: #f0f3f9; border-radius: 10px; padding: 13px 14px; color: #172441; font-size: 14px; outline: none; }
    .nav-field:focus { border-color: #9aaccb; background: #fff; }
    .nav-field::placeholder { color: #64748b; }
    .suggestions { position: absolute; top: calc(100% + 5px); left: 0; right: 0; z-index: 1200; display: none; background: #fff; border: 1px solid #dfe5f1; border-radius: 10px; box-shadow: 0 10px 25px rgba(2,13,50,.12); overflow: hidden; }
    .suggestions button { display: block; width: 100%; border: 0; border-bottom: 1px solid #edf0f5; background: #fff; color: #172441; text-align: left; padding: 10px 12px; font-size: 13px; }
    .suggestions button:hover { background: #f5f7ff; }
    .manual-link { border: 0; padding: 0; background: transparent; color: #172441; font-weight: 650; font-size: 13px; text-align: left; }
    .manual-link:hover { color: #1764cc; }
    .mode-options { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; }
    .mode-option { border: 1px solid #b9c5d8; border-radius: 10px; background: #fff; color: #172441; padding: 11px 8px; font-size: 13px; font-weight: 650; }
    .mode-option.active { background: #020d32; border-color: #020d32; color: #fff; }
    .avoid-box { border: 1px solid #e2e8f2; border-radius: 12px; padding: 14px; }
    .avoid-title { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
    .avoid-help { color: #64748b; font-size: 12px; margin-bottom: 12px; line-height: 1.5; }
    .avoid-option { display: flex; gap: 10px; align-items: flex-start; padding: 9px 0; border-top: 1px solid #edf0f5; }
    .avoid-option:first-of-type { border-top: 0; }
    .avoid-option input { width: 17px; height: 17px; margin-top: 2px; accent-color: #020d32; flex: 0 0 auto; }
    .avoid-option strong { display: block; font-size: 13px; }
    .avoid-option small { display: block; color: #64748b; font-size: 11px; line-height: 1.4; margin-top: 2px; }
    .period-select { width: 100%; border: 1px solid #dfe5f1; border-radius: 9px; padding: 9px 11px; color: #172441; background: #fff; font-size: 13px; }
    .route-results { display: flex; flex-direction: column; gap: 10px; }
    .route-card { border: 1px solid #dfe5f1; border-radius: 12px; padding: 13px 14px; cursor: pointer; transition: .15s ease; }
    .route-card:hover, .route-card.selected { border-color: #7da6e8; box-shadow: 0 0 0 2px rgba(37,99,235,.08); }
    .route-card.recommended { background: #eaf2ff; border-color: #d7e5ff; }
    .route-card-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .route-card-title { font-size: 14px; font-weight: 700; }
    .route-card-meta { font-size: 16px; font-weight: 750; margin-top: 7px; }
    .route-card-note { color: #586987; font-size: 11px; margin-top: 5px; }
    .route-pill { font-size: 10px; font-weight: 700; border-radius: 20px; padding: 4px 8px; background: #e7f6ed; color: #167344; white-space: nowrap; }
    .route-pill.warning { background: #fff1d6; color: #9a5700; }
    .primary-route-btn { border: 0; border-radius: 10px; background: #020d32; color: #fff; padding: 13px; font-weight: 650; font-size: 14px; width: 100%; margin-top: auto; }
    .primary-route-btn:hover { background: #10245b; }
    .primary-route-btn:disabled { opacity: .55; cursor: not-allowed; }
    .map-column { min-width: 0; display: flex; flex-direction: column; gap: 18px; }
    .navigation-map-card { padding: 12px; background: #f0f3f9; border: 0; }
    #safeNavigationMap { width: 100%; height: 480px; border-radius: 11px; background: #e8edf5; }
    .map-tools { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 4px 4px 10px; }
    .map-tools strong { font-size: 14px; }
    .map-tools small { color: #64748b; }
    .map-legend { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding: 12px 13px; margin-top: 10px; background: #fff; border: 1px solid #dfe5f1; border-radius: 10px; }
    .legend-items { display: flex; gap: 15px; flex-wrap: wrap; font-size: 11px; font-weight: 650; }
    .legend-items span { display: inline-flex; align-items: center; gap: 6px; }
    .legend-dot { width: 9px; height: 9px; display: inline-block; border-radius: 50%; }
    .legend-high { background: #dc5555; }.legend-medium { background: #e7a32a; }.legend-low { background: #24966a; }
    .map-legend small { color: #64748b; font-size: 10px; }
    .route-tabs { display: flex; gap: 22px; flex-wrap: wrap; padding: 13px 7px 2px; }
    .route-tab { border: 0; background: transparent; color: #586987; padding: 0; font-size: 12px; font-weight: 700; }
    .route-tab.active { color: #1764cc; }
    .navigation-notice { border-radius: 14px; background: #fff4df; color: #965000; padding: 18px 20px; font-size: 13px; line-height: 1.55; }
    .navigation-notice strong { display: block; margin-bottom: 5px; }
    .navigation-status { color: #586987; font-size: 12px; min-height: 18px; }
    .leaflet-popup-content { margin: 10px 12px; }
    .leaflet-control-attribution { font-size: 9px !important; }
    @media (max-width: 991.98px) { .navigation-grid { grid-template-columns: 1fr; } #safeNavigationMap { height: 390px; } }
    @media (max-width: 575.98px) { .navigation-page { padding-top: 22px; } .navigation-panel { padding: 16px; } #safeNavigationMap { height: 330px; } .map-legend { align-items: flex-start; } }
</style>
@endpush

@section('content')
<div class="container navigation-page">
    <div class="navigation-header">
        <h1>Navigasi Aman</h1>
        <p>Bandingkan rute berdasarkan laporan keamanan warga yang tersedia.</p>
    </div>

    <div class="navigation-grid">
        <section class="navigation-panel" aria-label="Pengaturan navigasi">
            <h2>Dari mana ke mana?</h2>

            <div class="nav-field-wrap">
                <input id="originInput" class="nav-field" type="text" placeholder="Lokasi awal atau gunakan GPS" autocomplete="off">
                <div id="originSuggestions" class="suggestions"></div>
            </div>
            <div class="nav-field-wrap">
                <input id="destinationInput" class="nav-field" type="text" placeholder="Masukkan lokasi tujuan" autocomplete="off">
                <div id="destinationSuggestions" class="suggestions"></div>
            </div>
            <button type="button" class="manual-link" id="useGpsButton"><i class="bi bi-crosshair me-1"></i>Gunakan lokasi GPS saya</button>
            <div class="navigation-status" id="locationStatus">Kamu juga bisa memilih titik awal dan tujuan dengan klik pada peta.</div>

            <div>
                <div class="small fw-bold mb-2">Preferensi perjalanan</div>
                <div class="mode-options" role="group" aria-label="Jenis transportasi">
                    <button type="button" class="mode-option" data-mode="foot">Jalan kaki</button>
                    <button type="button" class="mode-option active" data-mode="motorcycle">Motor</button>
                    <button type="button" class="mode-option" data-mode="car">Mobil</button>
                </div>
            </div>

            <div class="avoid-box">
                <div class="avoid-title">Hindari area berdasarkan laporan</div>
                <div class="avoid-help">Pilih kategori laporan yang ingin dihindari. Sistem akan menandai titik laporan terpilih dengan zona penghindaran awal sekitar 300 meter.</div>

                <label class="avoid-option">
                    <input type="checkbox" name="avoid_category" value="area_gelap" checked>
                    <span><strong><i class="bi bi-lightbulb text-warning me-1"></i>Area Gelap</strong><small>Area dengan laporan penerangan jalan atau kondisi gelap.</small></span>
                </label>
                <label class="avoid-option">
                    <input type="checkbox" name="avoid_category" value="begal_curas" checked>
                    <span><strong><i class="bi bi-shield-exclamation text-danger me-1"></i>Begal / Curas</strong><small>Area dengan laporan begal atau pencurian dengan kekerasan.</small></span>
                </label>
                <label class="avoid-option">
                    <input type="checkbox" name="avoid_category" value="pju_rusak">
                    <span><strong><i class="bi bi-cone-striped text-secondary me-1"></i>PJU Rusak</strong><small>Area dengan laporan lampu penerangan jalan rusak.</small></span>
                </label>
                <label class="avoid-option">
                    <input type="checkbox" name="avoid_category" value="lain_lain">
                    <span><strong><i class="bi bi-three-dots text-secondary me-1"></i>Laporan Lainnya</strong><small>Kategori laporan lain yang telah diverifikasi.</small></span>
                </label>
            </div>

            <div>
                <label for="reportPeriod" class="small fw-bold mb-2">Periode laporan yang dipertimbangkan</label>
                <select id="reportPeriod" class="period-select">
                    <option value="30">30 hari terakhir</option>
                    <option value="7">7 hari terakhir</option>
                    <option value="90" selected>90 hari terakhir</option>
                    <option value="all">Semua waktu</option>
                </select>
            </div>

            <div class="route-results" id="routeResults">
                <div class="route-card">
                    <div class="route-card-title">Belum ada rute</div>
                    <div class="route-card-note">Masukkan lokasi awal dan tujuan, lalu tekan Cari rute.</div>
                </div>
            </div>

            <button type="button" id="findRoutesButton" class="primary-route-btn">Cari rute <i class="bi bi-arrow-right ms-1"></i></button>
        </section>

        <section class="map-column">
            <div class="navigation-map-card">
                <div class="map-tools">
                    <div><strong>Peta navigasi</strong><br><small id="mapSummary">Peta Kota Medan · pilih titik awal dan tujuan</small></div>
                    <button type="button" id="clearMapButton" class="btn btn-sm btn-outline-secondary bg-white">Reset titik</button>
                </div>
                <div id="safeNavigationMap" role="application" aria-label="Peta navigasi aman"></div>
                <div class="route-tabs" id="routeTabs">
                    <button type="button" class="route-tab active" data-route-index="recommended">Rute rekomendasi</button>
                    <button type="button" class="route-tab" data-route-index="fastest">Tercepat</button>
                    <button type="button" class="route-tab" data-route-index="alternative">Alternatif</button>
                </div>
                <div class="map-legend">
                    <div class="legend-items">
                        <span><i class="legend-dot legend-high"></i>Area laporan terpilih</span>
                        <span><i class="legend-dot legend-medium"></i>Radius pemeriksaan</span>
                        <span><i class="legend-dot legend-low"></i>Rute pilihan</span>
                    </div>
                    <small>Lingkaran menunjukkan radius analisis dari titik laporan.</small>
                </div>
            </div>

            <div class="navigation-notice">
                <strong><i class="bi bi-info-circle me-1"></i>Rute berdasarkan laporan yang tersedia, bukan jaminan keselamatan.</strong>
                Data laporan warga tidak selalu mencakup seluruh kondisi lapangan. Tetap waspada, patuhi kondisi jalan, dan jangan mengoperasikan layar saat berkendara.
            </div>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const map = L.map('safeNavigationMap').setView([3.5952, 98.6722], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    const reportUrl = @json(route('citizen.navigation.reports'));
    const routeUrl = @json(route('citizen.navigation.routes'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const avoidanceRadius = 300;
    let origin = null;
    let destination = null;
    let originMarker = null;
    let destinationMarker = null;
    let routeLayers = [];
    let reportLayers = [];
    let reportData = [];
    let routeOptions = { recommended: null, fastest: null, alternative: null };
    let selectedRoute = 'recommended';
    let activeMode = 'motorcycle';
    let mapClickMode = 'destination';
    let searchTimers = {};

    const $ = (id) => document.getElementById(id);
    const originInput = $('originInput');
    const destinationInput = $('destinationInput');
    const statusEl = $('locationStatus');
    const resultsEl = $('routeResults');

    function setStatus(message) { statusEl.textContent = message; }
    function clearLayerGroup(items) { items.forEach(layer => map.removeLayer(layer)); items.length = 0; }

    function setPoint(kind, latlng, label) {
        const point = { lat: Number(latlng.lat), lng: Number(latlng.lng), label: label || (kind === 'origin' ? 'Lokasi awal' : 'Tujuan') };
        if (kind === 'origin') {
            origin = point;
            if (originMarker) map.removeLayer(originMarker);
            originMarker = L.marker([point.lat, point.lng], { draggable: true }).addTo(map).bindPopup('<b>Lokasi awal</b>');
            originMarker.on('dragend', event => {
                const p = event.target.getLatLng(); origin = { lat: p.lat, lng: p.lng, label: 'Lokasi awal (manual)' };
            });
            if (!label || label === 'Lokasi awal' || label.includes('GPS')) originInput.value = label || 'Lokasi awal dipilih di peta';
        } else {
            destination = point;
            if (destinationMarker) map.removeLayer(destinationMarker);
            destinationMarker = L.marker([point.lat, point.lng], { draggable: true }).addTo(map).bindPopup('<b>Tujuan</b>');
            destinationMarker.on('dragend', event => {
                const p = event.target.getLatLng(); destination = { lat: p.lat, lng: p.lng, label: 'Tujuan (manual)' };
            });
            if (!label || label === 'Tujuan') destinationInput.value = label || 'Tujuan dipilih di peta';
        }
    }

    function resetRoutes() {
        clearLayerGroup(routeLayers);
        routeOptions = { recommended: null, fastest: null, alternative: null };
        resultsEl.innerHTML = '<div class="route-card"><div class="route-card-title">Belum ada rute</div><div class="route-card-note">Pilih lokasi awal dan tujuan, lalu cari rute kembali.</div></div>';
    }

    function setRouteLayers(routeKey) {
        clearLayerGroup(routeLayers);
        const route = routeOptions[routeKey];
        if (!route) return;
        const coordinates = route.geometry.coordinates.map(pair => [pair[1], pair[0]]);
        const line = L.polyline(coordinates, { color: '#1764cc', weight: 6, opacity: .92 }).addTo(map);
        routeLayers.push(line);
        map.fitBounds(line.getBounds(), { padding: [35, 35] });
        selectedRoute = routeKey;
        document.querySelectorAll('.route-tab').forEach(button => button.classList.toggle('active', button.dataset.routeIndex === routeKey));
        document.querySelectorAll('.route-card').forEach(card => card.classList.toggle('selected', card.dataset.routeKey === routeKey));
    }

    function haversine(a, b) {
        const R = 6371000, rad = Math.PI / 180;
        const dLat = (b.lat - a.lat) * rad, dLng = (b.lng - a.lng) * rad;
        const x = Math.sin(dLat/2)**2 + Math.cos(a.lat*rad)*Math.cos(b.lat*rad)*Math.sin(dLng/2)**2;
        return 2 * R * Math.asin(Math.sqrt(x));
    }

    function pointToSegmentDistance(point, a, b) {
        const latScale = 111320;
        const lngScale = 111320 * Math.cos(point.lat * Math.PI / 180);
        const px = point.lng * lngScale, py = point.lat * latScale;
        const ax = a[0] * lngScale, ay = a[1] * latScale;
        const bx = b[0] * lngScale, by = b[1] * latScale;
        const dx = bx - ax, dy = by - ay;
        const length = dx*dx + dy*dy;
        const t = length ? Math.max(0, Math.min(1, ((px-ax)*dx + (py-ay)*dy) / length)) : 0;
        return Math.hypot(px - (ax + t*dx), py - (ay + t*dy));
    }

    function routeRisk(route) {
        const coords = route.geometry.coordinates;
        const nearby = reportData.filter(report => {
            const point = { lat: report.latitude, lng: report.longitude };
            for (let i = 0; i < coords.length - 1; i++) {
                if (pointToSegmentDistance(point, coords[i], coords[i+1]) <= avoidanceRadius) return true;
            }
            return false;
        });
        return { count: nearby.length, reports: nearby };
    }

    async function loadReports() {
        const categories = [...document.querySelectorAll('input[name="avoid_category"]:checked')].map(input => input.value);
        if (!categories.length) { reportData = []; clearLayerGroup(reportLayers); return; }
        const params = new URLSearchParams({ period: $('reportPeriod').value });
        categories.forEach(category => params.append('categories[]', category));
        const response = await fetch(`${reportUrl}?${params.toString()}`, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) throw new Error('Data laporan tidak dapat dimuat.');
        const payload = await response.json();
        reportData = payload.data || [];
        clearLayerGroup(reportLayers);
        reportData.forEach(report => {
            const color = report.category === 'begal_curas' ? '#dc5555' : report.category === 'area_gelap' ? '#d99a24' : '#64748b';
            const circle = L.circle([report.latitude, report.longitude], {
                radius: avoidanceRadius, color, weight: 1, fillColor: color, fillOpacity: .10
            }).addTo(map);
            circle.bindPopup(`<strong>${escapeHtml(report.category_label)}</strong><br>${escapeHtml(report.location_name || report.kecamatan || 'Lokasi laporan')}<br><small>Status: ${escapeHtml(report.status)}</small>`);
            reportLayers.push(circle);
        });
        $('mapSummary').textContent = `${reportData.length} titik laporan terpilih · radius analisis ${avoidanceRadius} m`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    }

    function formatDistance(meters) { return meters >= 1000 ? `${(meters/1000).toFixed(1).replace('.', ',')} km` : `${Math.round(meters)} m`; }
    function formatDuration(seconds, distance) {
        let minutes = seconds / 60;
        if (activeMode === 'foot') minutes = (distance / 1000) / 4.5 * 60;
        if (activeMode === 'motorcycle') minutes = (distance / 1000) / 25 * 60;
        if (activeMode === 'car') minutes = (distance / 1000) / 30 * 60;
        return `${Math.max(1, Math.round(minutes))} menit`;
    }

    function renderRouteCards() {
        const entries = [
            ['recommended', 'Direkomendasikan', routeOptions.recommended],
            ['fastest', 'Tercepat', routeOptions.fastest],
            ['alternative', 'Alternatif', routeOptions.alternative],
        ].filter(entry => entry[2]);
        if (!entries.length) {
            resultsEl.innerHTML = '<div class="route-card"><div class="route-card-title">Rute tidak ditemukan</div><div class="route-card-note">Coba titik tujuan lain atau kurangi kategori area yang dihindari.</div></div>';
            return;
        }
        const noSafeRouteNotice = !routeOptions.recommended
            ? '<div class="route-card"><div class="route-card-title">Rute aman belum ditemukan</div><div class="route-card-note">Belum ada kandidat yang lolos validasi radius penghindaran. Rute tercepat di bawah tetap dapat dilihat, tetapi masih berisiko.</div></div>'
            : '';
        resultsEl.innerHTML = noSafeRouteNotice + entries.map(([key, title, route]) => {
            const risk = route.risk;
            const safe = route.avoid_compliant === true || risk.count === 0;
            const duration = formatDuration(route.duration, route.distance);
            const note = safe ? 'Menghindari seluruh titik laporan terpilih dalam radius analisis.' : `${risk.count} titik laporan terpilih masih dekat rute; penghindaran belum terpenuhi.`;
            return `<div class="route-card ${key === 'recommended' ? 'recommended' : ''} ${selectedRoute === key ? 'selected' : ''}" data-route-key="${key}" role="button" tabindex="0">
                <div class="route-card-top"><span class="route-card-title">${title}</span><span class="route-pill ${safe ? '' : 'warning'}">${safe ? 'Area dihindari' : 'Masih berisiko'}</span></div>
                <div class="route-card-meta">${duration} &nbsp;·&nbsp; ${formatDistance(route.distance)}</div>
                <div class="route-card-note">${note}</div>
            </div>`;
        }).join('');
        resultsEl.querySelectorAll('.route-card[data-route-key]').forEach(card => {
            const choose = () => setRouteLayers(card.dataset.routeKey);
            card.addEventListener('click', choose);
            card.addEventListener('keydown', event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); choose(); } });
        });
    }

    async function findRoutes() {
        if (!origin || !destination) { setStatus('Tentukan lokasi awal dan tujuan terlebih dahulu.'); return; }
        const button = $('findRoutesButton');
        button.disabled = true; button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mencari rute...';
        resetRoutes();
        try {
            await loadReports();
            const categories = [...document.querySelectorAll('input[name="avoid_category"]:checked')].map(input => input.value);
            const response = await fetch(routeUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    origin: { latitude: origin.lat, longitude: origin.lng },
                    destination: { latitude: destination.lat, longitude: destination.lng },
                    categories,
                    period: $('reportPeriod').value
                })
            });
            const payload = await response.json();
            if (!response.ok) throw new Error(payload.message || 'Layanan pencarian rute sedang tidak tersedia.');
            if (!payload.fastest) throw new Error('Rute tidak ditemukan untuk titik tersebut.');

            routeOptions.recommended = payload.recommended || null;
            routeOptions.fastest = payload.fastest;
            routeOptions.alternative = payload.alternative || null;
            selectedRoute = routeOptions.recommended ? 'recommended' : 'fastest';
            renderRouteCards();
            setRouteLayers(selectedRoute);
            setStatus(payload.message || 'Perhitungan rute selesai.');
            $('mapSummary').textContent = `${reportData.length} titik laporan · zona penghindaran ${payload.avoid_radius_meters || avoidanceRadius} m · ${payload.detour_iterations || 0} iterasi detour`;
        } catch (error) {
            setStatus(error.message || 'Terjadi kesalahan saat mencari rute.');
            resultsEl.innerHTML = `<div class="route-card"><div class="route-card-title">Pencarian gagal</div><div class="route-card-note">${escapeHtml(error.message)}</div></div>`;
        } finally {
            button.disabled = false; button.innerHTML = 'Cari rute <i class="bi bi-arrow-right ms-1"></i>';
        }
    }

    async function searchPlaces(input, suggestions, kind) {
        const query = input.value.trim();
        if (query.length < 3) { suggestions.style.display = 'none'; return; }
        try {
            const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&countrycodes=id&q=${encodeURIComponent(query)}`;
            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('Pencarian lokasi gagal.');
            const places = await response.json();
            suggestions.innerHTML = '';
            places.forEach(place => {
                const item = document.createElement('button');
                item.type = 'button'; item.textContent = place.display_name;
                item.addEventListener('click', () => {
                    const point = { lat: Number(place.lat), lng: Number(place.lon) };
                    setPoint(kind, point, place.display_name);
                    input.value = place.display_name;
                    suggestions.style.display = 'none';
                    map.setView([point.lat, point.lng], 15);
                });
                suggestions.appendChild(item);
            });
            suggestions.style.display = places.length ? 'block' : 'none';
        } catch (error) { setStatus('Pencarian alamat tidak tersedia. Kamu masih bisa memilih titik langsung pada peta.'); }
    }

    [[originInput, $('originSuggestions'), 'origin'], [destinationInput, $('destinationSuggestions'), 'destination']].forEach(([input, box, kind]) => {
        input.addEventListener('input', () => {
            clearTimeout(searchTimers[kind]);
            searchTimers[kind] = setTimeout(() => searchPlaces(input, box, kind), 650);
        });
        input.addEventListener('focus', () => { mapClickMode = kind; });
    });

    map.on('click', event => {
        const kind = mapClickMode;
        setPoint(kind, event.latlng, kind === 'origin' ? 'Lokasi awal dipilih di peta' : 'Tujuan dipilih di peta');
        setStatus(`Titik ${kind === 'origin' ? 'awal' : 'tujuan'} dipilih pada peta. Marker dapat digeser untuk menyesuaikan posisi.`);
    });

    $('useGpsButton').addEventListener('click', () => {
        if (!navigator.geolocation) { setStatus('Browser tidak mendukung GPS.'); return; }
        setStatus('Mengambil lokasi GPS...');
        navigator.geolocation.getCurrentPosition(position => {
            const point = { lat: position.coords.latitude, lng: position.coords.longitude };
            setPoint('origin', point, 'Lokasi GPS saya');
            map.setView([point.lat, point.lng], 16);
            setStatus('Lokasi GPS berhasil didapatkan. Pastikan titiknya sudah sesuai.');
        }, error => {
            const messages = { 1: 'Izin lokasi ditolak. Aktifkan izin lokasi pada browser.', 2: 'Lokasi tidak tersedia. Coba lagi.', 3: 'Pengambilan lokasi terlalu lama. Coba lagi.' };
            setStatus(messages[error.code] || 'Tidak dapat mengambil lokasi GPS.');
        }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 10000 });
    });

    document.querySelectorAll('.mode-option').forEach(button => button.addEventListener('click', () => {
        document.querySelectorAll('.mode-option').forEach(item => item.classList.remove('active'));
        button.classList.add('active'); activeMode = button.dataset.mode;
        if (routeOptions.recommended) { renderRouteCards(); setRouteLayers(selectedRoute); }
    }));

    document.querySelectorAll('input[name="avoid_category"], #reportPeriod').forEach(input => input.addEventListener('change', () => {
        resetRoutes(); setStatus('Preferensi berubah. Cari rute kembali untuk menerapkan filter.');
    }));

    document.querySelectorAll('.route-tab').forEach(button => button.addEventListener('click', () => {
        const key = button.dataset.routeIndex;
        if (routeOptions[key]) setRouteLayers(key);
        else if (key === 'recommended' && !routeOptions.recommended) setStatus('Rute aman belum ditemukan. Rute tercepat masih memiliki paparan area risiko.');
        else setStatus('Rute alternatif tersebut tidak tersedia dari layanan routing.');
    }));

    $('findRoutesButton').addEventListener('click', findRoutes);
    $('clearMapButton').addEventListener('click', () => {
        origin = null; destination = null;
        if (originMarker) map.removeLayer(originMarker);
        if (destinationMarker) map.removeLayer(destinationMarker);
        originMarker = destinationMarker = null;
        originInput.value = ''; destinationInput.value = '';
        resetRoutes(); map.setView([3.5952, 98.6722], 12);
        setStatus('Titik awal dan tujuan direset. Klik peta untuk memilih titik tujuan atau fokuskan kolom untuk memilih titik awal.');
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.nav-field-wrap')) {
            $('originSuggestions').style.display = 'none';
            $('destinationSuggestions').style.display = 'none';
        }
    });
})();
</script>
@endpush
