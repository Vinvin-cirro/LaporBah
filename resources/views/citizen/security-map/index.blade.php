
@extends('layouts.citizen-report')

@section('title', 'Peta Keamanan')

@section('content')

<div class="security-page">

    {{-- HEADER --}}
    <div class="security-header">
        <h1>Peta Keamanan</h1>
        <p>Jelajahi laporan warga dan pembaruan resmi di Kota Medan.</p>
    </div>

    {{-- FILTER --}}
    <form action="{{ route('citizen.security-map') }}"
          method="GET"
          class="security-filters">

        <div class="filter-search">
            <i class="bi bi-search"></i>
            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari jalan atau kecamatan">
        </div>

        <select name="category" class="form-select">
            <option value="">Semua kategori</option>

            @foreach (\App\Models\Report::CATEGORIES as $value => $label)
                <option value="{{ $value }}"
                    @selected($selectedCategory === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>

        <select name="period" class="form-select">
            <option value="7" @selected($selectedPeriod === '7')>
                7 hari terakhir
            </option>
            <option value="30" @selected($selectedPeriod === '30')>
                30 hari terakhir
            </option>
            <option value="90" @selected($selectedPeriod === '90')>
                90 hari terakhir
            </option>
            <option value="all" @selected($selectedPeriod === 'all')>
                Semua waktu
            </option>
        </select>

        <select name="risk" class="form-select">
            <option value="">Semua tingkat</option>
            <option value="high" @selected($selectedRisk === 'high')>
                Tinggi
            </option>
            <option value="medium" @selected($selectedRisk === 'medium')>
                Sedang
            </option>
            <option value="low" @selected($selectedRisk === 'low')>
                Rendah
            </option>
            <option value="noise" @selected($selectedRisk === 'noise')>
                Data kurang
            </option>
        </select>

        <button type="button" id="myLocation" class="location-button">
            <i class="bi bi-crosshair"></i>
            Lokasi saya
        </button>

        <a href="{{ route('citizen.security-map') }}"
           class="reset-filter"
           title="Reset filter">
            <i class="bi bi-arrow-counterclockwise"></i>
        </a>

        <button type="submit" class="apply-filter">
            <i class="bi bi-funnel"></i>
            Terapkan
        </button>

    </form>


    {{-- MAP AND SUMMARY --}}
    <div class="row g-4 align-items-stretch">

        {{-- MAP --}}
        <div class="col-12 col-xl-8">

            <div class="map-card">

                <div class="map-heading">
                    <div>
                        <h5>Sebaran laporan wilayah</h5>
                        <p>
                            {{ number_format($statistics['total']) }}
                            laporan sesuai filter
                        </p>
                    </div>
                </div>

                <div id="citizenSecurityMap"></div>

                {{-- LEGEND --}}
                <div class="map-legend">

                    <div class="legend-items">

                        <span>
                            <i class="legend-dot high"></i>
                            Tinggi
                        </span>

                        <span>
                            <i class="legend-dot medium"></i>
                            Sedang
                        </span>

                        <span>
                            <i class="legend-dot low"></i>
                            Rendah
                        </span>

                        <span>
                            <i class="legend-dot noise"></i>
                            Data kurang
                        </span>

                    </div>

                    <small>
                        Tingkat aktivitas berdasarkan jumlah laporan warga.
                    </small>

                </div>

            </div>

        </div>


        {{-- SUMMARY --}}
        <div class="col-12 col-xl-4">

            <div class="summary-card">

                <div class="summary-header">
                    <h5>Ringkasan Wilayah</h5>

                    <button id="resetDistrict"
                            type="button"
                            class="summary-reset d-none">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset
                    </button>
                </div>


                <h3 id="districtName">
                    Seluruh Kota Medan
                </h3>


                <div id="districtRiskBadge" class="risk-badge neutral">
                    Ringkasan seluruh wilayah
                </div>


                <div class="total-reports">
                    <strong id="districtTotal">
                        {{ number_format($statistics['total']) }}
                        laporan warga
                    </strong>

                    <span>
                        Laporan sesuai filter yang dipilih
                    </span>
                </div>


                {{-- CATEGORY --}}
                <div class="summary-section">

                    <h6>Rincian kategori laporan</h6>

                    @foreach (\App\Models\Report::CATEGORIES as $value => $label)

                        <div class="summary-row">
                            <span>{{ $label }}</span>

                            <strong id="category_{{ $value }}">
                                {{ $statistics[$value] }}
                            </strong>
                        </div>

                    @endforeach

                </div>


                {{-- HANDLING --}}
                <div class="summary-section">

                    <h6>Status penanganan</h6>

                    <div class="summary-row">
                        <span>Sedang ditangani</span>
                        <strong id="districtInvestigating">
                            {{ $statistics['investigating'] }}
                        </strong>
                    </div>

                    <div class="summary-row">
                        <span>Selesai ditangani</span>
                        <strong id="districtResolved">
                            {{ $statistics['resolved'] }}
                        </strong>
                    </div>

                </div>


                {{-- LAST REPORT --}}
                <div class="summary-section last-report-section">

                    <h6>Pembaruan laporan</h6>

                    <p id="districtLastReport">
                        Belum ada laporan
                    </p>

                </div>


                <div class="summary-footer">
                    <span>
                        <i class="bi bi-info-circle"></i>
                        Data berdasarkan laporan yang telah terverifikasi.
                    </span>
                </div>

            </div>

        </div>

    </div>


    {{-- DISCLAIMER --}}
    <div class="security-notice">
        <i class="bi bi-exclamation-circle"></i>

        <span>
            Sedikit laporan tidak berarti suatu wilayah aman.
            Informasi ini menunjukkan aktivitas laporan warga,
            bukan jaminan keamanan maupun kondisi kriminalitas aktual.
        </span>
    </div>

</div>

@endsection


@push('styles')

<style>

    .security-page {
        max-width: 1440px;
        margin: auto;
        padding: 30px 24px 24px;
    }

    .security-header {
        margin-bottom: 24px;
    }

    .security-header h1 {
        font-size: 36px;
        font-weight: 750;
        color: #172441;
        margin-bottom: 5px;
    }

    .security-header p {
        font-size: 14px;
        color: #586987;
        margin: 0;
    }

    /* FILTER */

    .security-filters {
        display: grid;
        grid-template-columns: 1.5fr 1.1fr 1.1fr 1fr auto auto auto;
        gap: 12px;
        margin-bottom: 20px;
    }

    .security-filters select,
    .filter-search {
        min-width: 0;
        height: 46px;
        border: 1px solid #b9c5d9;
        border-radius: 10px;
        background: #fff;
        color: #172441;
        font-size: 13px;
    }

    .security-filters select {
        padding: 0 12px;
    }

    .filter-search {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 13px;
    }

    .filter-search i {
        color: #586987;
    }

    .filter-search input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        color: #172441;
        font-size: 13px;
    }

    .location-button,
    .reset-filter,
    .apply-filter {
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 14px;
        white-space: nowrap;
        font-size: 13px;
        font-weight: 600;
    }

    .location-button,
    .reset-filter {
        background: #fff;
        border: 1px solid #b9c5d9;
        color: #172441;
    }

    .reset-filter {
        width: 46px;
        text-decoration: none;
    }

    .location-button:hover,
    .reset-filter:hover {
        background: #f0f3fa;
    }

    .apply-filter {
        border: 0;
        background: #020d32;
        color: #fff;
    }

    .apply-filter:hover {
        background: #142657;
    }

    /* MAP CARD */

    .map-card,
    .summary-card {
        height: 100%;
        background: #fff;
        border: 1px solid #dfe5f1;
        border-radius: 16px;
        padding: 20px;
    }

    .map-card {
        display: flex;
        flex-direction: column;
        background: #f0f3f9;
    }

    .map-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .map-heading h5 {
        color: #172441;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .map-heading p {
        font-size: 12px;
        color: #586987;
        margin: 0;
    }

    #citizenSecurityMap {
        height: 520px;
        width: 100%;
        border-radius: 12px;
        z-index: 1;
    }

    /* MAP LABEL */

    .district-label {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: #34435e !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        text-shadow:
            1px 1px 2px white,
            -1px -1px 2px white,
            1px -1px 2px white,
            -1px 1px 2px white;
    }

    .district-label::before {
        display: none !important;
    }

    /* LEGEND */

    .map-legend {
        background: #fff;
        border: 1px solid #dfe5f1;
        border-radius: 10px;
        padding: 13px;
        margin-top: 12px;
    }

    .legend-items {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 18px;
        margin-bottom: 8px;
    }

    .legend-items span {
        font-size: 12px;
        font-weight: 600;
        color: #34435e;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .legend-dot.high { background: #dc5962; }
    .legend-dot.medium { background: #dca44c; }
    .legend-dot.low { background: #409b79; }
    .legend-dot.noise { background: #aab3c2; }

    .map-legend small {
        color: #71809a;
        font-size: 11px;
    }

    /* SUMMARY */

    .summary-card {
        display: flex;
        flex-direction: column;
    }

    .summary-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .summary-header h5 {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
        color: #172441;
    }

    .summary-reset {
        border: 0;
        background: transparent;
        color: #586987;
        font-size: 12px;
        font-weight: 600;
    }

    #districtName {
        font-size: 25px;
        font-weight: 750;
        margin-bottom: 12px;
        color: #172441;
    }

    .risk-badge {
        padding: 9px 12px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .risk-badge.high {
        color: #b4232e;
        background: #fdebec;
    }

    .risk-badge.medium {
        color: #97600c;
        background: #fff3dc;
    }

    .risk-badge.low {
        color: #18754f;
        background: #e6f5ed;
    }

    .risk-badge.noise,
    .risk-badge.neutral {
        color: #586987;
        background: #eef1f6;
    }

    .total-reports {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding-bottom: 17px;
        border-bottom: 1px solid #e1e7f0;
    }

    .total-reports strong {
        font-size: 21px;
        color: #172441;
    }

    .total-reports span {
        font-size: 12px;
        color: #586987;
    }

    .summary-section {
        padding: 17px 0;
        border-bottom: 1px solid #e1e7f0;
    }

    .summary-section h6 {
        font-size: 14px;
        font-weight: 700;
        color: #172441;
        margin-bottom: 12px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 6px 0;
        font-size: 13px;
    }

    .summary-row span {
        color: #586987;
    }

    .summary-row strong {
        color: #172441;
        font-weight: 700;
    }

    .last-report-section p {
        font-size: 13px;
        color: #586987;
        margin: 0;
    }

    .summary-footer {
        margin-top: auto;
        padding-top: 18px;
        font-size: 11px;
        color: #71809a;
        line-height: 1.6;
    }

    /* DISCLAIMER */

    .security-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 16px;
        margin-top: 20px;
        background: #fff4df;
        color: #96570d;
        border-radius: 11px;
        font-size: 13px;
        line-height: 1.6;
    }

    .security-notice i {
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* RESPONSIVE */

    @media (max-width: 1200px) {
        .security-filters {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 768px) {
        .security-page {
            padding: 24px 15px;
        }

        .security-header h1 {
            font-size: 28px;
        }

        .security-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-search {
            grid-column: span 2;
        }

        #citizenSecurityMap {
            height: 400px;
        }

        .map-card,
        .summary-card {
            padding: 15px;
        }

        .legend-items {
            gap: 12px;
        }
    }

    @media (max-width: 420px) {
        .security-filters {
            grid-template-columns: 1fr 1fr;
        }

        .security-filters select {
            font-size: 12px;
        }

        .location-button,
        .apply-filter {
            font-size: 12px;
        }
    }

</style>

@endpush

@push('scripts')

<script>
    // ======================================
    // DATA
    // ======================================

    const reports = @json($mapReports);
    const districtStats = @json($districtStats);

    const riskColors = {
        high: '#dc5962',
        medium: '#dca44c',
        low: '#409b79',
        noise: '#aab3c2'
    };

    const categoryColors = {
        pju_rusak: '#3976cf',
        area_gelap: '#dca44c',
        begal_curas: '#dc5962',
        lain_lain: '#8490a3'
    };

    const categoryLabels = {
        pju_rusak: 'PJU Rusak',
        area_gelap: 'Area Gelap',
        begal_curas: 'Begal/Curas',
        lain_lain: 'Lain-lain'
    };

    const statusLabels = {
        verified: 'Terverifikasi',
        investigating: 'Sedang ditangani',
        resolved: 'Selesai'
    };

    // ======================================
    // INITIALIZE MAP
    // ======================================

    const map = L.map('citizenSecurityMap').setView(
        [3.5952, 98.6722],
        12
    );

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    // ======================================
    // STATE
    // ======================================

    let selectedDistrictFeature = null;

    const districtLayers = [];
    const reportMarkers = [];

    const reportLayerGroup = L.layerGroup().addTo(map);

    // ======================================
    // HELPER
    // ======================================

    function normalizeName(name) {
        return String(name ?? '').trim().toLowerCase();
    }

    function getDistrictName(feature) {
        const p = feature.properties || {};

        return p.name ||
            p.NAME ||
            p.NAMOBJ ||
            p.kecamatan ||
            p.district ||
            p.name_3 ||
            p.WADMKC ||
            p.NAMKecamatan ||
            p.NAMKEC ||
            'Kecamatan';
    }

    function getDistrictStats(feature) {
        return districtStats[normalizeName(getDistrictName(feature))] || {
            name: getDistrictName(feature),
            total: 0,
            risk: 'noise',
            categories: {
                pju_rusak: 0,
                area_gelap: 0,
                begal_curas: 0,
                lain_lain: 0
            },
            investigating: 0,
            resolved: 0,
            latest: null
        };
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));
    }

    // ======================================
    // DISTRICT STYLE
    // ======================================

    function getDistrictStyle(feature) {
        const stats = getDistrictStats(feature);

        const selected =
            selectedDistrictFeature === feature;

        const color = riskColors[stats.risk] || riskColors.noise;

        return {
            color: selected ? '#020d32' : '#ffffff',
            weight: selected ? 3 : 2,
            fillColor: color,
            fillOpacity: selected ? 0.65 : 0.38
        };
    }

    function updateDistrictStyles() {
        districtLayers.forEach(item => {
            item.layer.setStyle(
                getDistrictStyle(item.feature)
            );
        });
    }

    // ======================================
    // SUMMARY
    // ======================================

    function updateSummary(feature = null) {

        const stats = feature
            ? getDistrictStats(feature)
            : null;

        const total = stats
            ? stats.total
            : reports.length;

        const categories = stats
            ? stats.categories
            : {
                pju_rusak: reports.filter(r => r.category === 'pju_rusak').length,
                area_gelap: reports.filter(r => r.category === 'area_gelap').length,
                begal_curas: reports.filter(r => r.category === 'begal_curas').length,
                lain_lain: reports.filter(r => r.category === 'lain_lain').length
            };

        const investigating = stats
            ? stats.investigating
            : reports.filter(r => r.status === 'investigating').length;

        const resolved = stats
            ? stats.resolved
            : reports.filter(r => r.status === 'resolved').length;

        // NAME
        document.getElementById('districtName').textContent =
            feature ? getDistrictName(feature) : 'Seluruh Kota Medan';

        // TOTAL
        document.getElementById('districtTotal').textContent =
            `${total.toLocaleString('id-ID')} laporan warga`;

        // CATEGORY
        Object.entries(categories).forEach(([key, value]) => {
            const element = document.getElementById(`category_${key}`);

            if (element) {
                element.textContent = value.toLocaleString('id-ID');
            }
        });

        // STATUS
        document.getElementById('districtInvestigating').textContent =
            investigating;

        document.getElementById('districtResolved').textContent =
            resolved;

        // LATEST
        document.getElementById('districtLastReport').textContent =
            stats?.latest || (
                feature
                    ? 'Belum ada laporan'
                    : reports.length > 0
                        ? reports[0].created_at + ' WIB'
                        : 'Belum ada laporan'
            );

        // RISK BADGE
        const badge = document.getElementById('districtRiskBadge');

        if (!feature) {
            badge.className = 'risk-badge neutral';
            badge.textContent = 'Ringkasan seluruh wilayah';
        } else {
            const labels = {
                high: 'Aktivitas laporan tinggi',
                medium: 'Aktivitas laporan sedang',
                low: 'Aktivitas laporan rendah',
                noise: 'Data laporan belum mencukupi'
            };

            badge.className = `risk-badge ${stats.risk}`;
            badge.textContent = labels[stats.risk];
        }

        // RESET
        document.getElementById('resetDistrict')
            .classList.toggle('d-none', !feature);

    }

    // ======================================
    // REPORT MARKERS
    // ======================================

    reports.forEach(report => {

        if (
            report.latitude === null ||
            report.longitude === null ||
            !Number.isFinite(Number(report.latitude)) ||
            !Number.isFinite(Number(report.longitude))
        ) {
            return;
        }

        const categoryColor =
            categoryColors[report.category] || '#8490a3';

        const marker = L.circleMarker(
            [
                Number(report.latitude),
                Number(report.longitude)
            ],
            {
                radius: 6,
                color: '#ffffff',
                fillColor: categoryColor,
                fillOpacity: 0.95,
                weight: 2
            }
        );

        const category =
            categoryLabels[report.category] || 'Lain-lain';

        const status =
            statusLabels[report.status] || report.status;

        marker.bindPopup(`
            <div style="min-width:180px">
                <strong>${escapeHtml(category)}</strong>
                <div class="small text-muted mt-1">
                    ${escapeHtml(report.location_name || 'Lokasi laporan')}
                </div>
                <hr class="my-2">
                <div class="small">
                    Status: ${escapeHtml(status)}
                </div>
                <div class="small">
                    Tanggal: ${escapeHtml(report.created_at)}
                </div>
            </div>
        `);

        reportMarkers.push({
            marker: marker,
            report: report
        });

    });

    // ======================================
    // DISTRICT FILTER FOR MARKERS
    // ======================================

    function updateMarkers() {

        reportLayerGroup.clearLayers();

        reportMarkers.forEach(item => {

            if (!selectedDistrictFeature) {
                reportLayerGroup.addLayer(item.marker);
                return;
            }

            const reportDistrict =
                normalizeName(item.report.kecamatan);

            const selectedDistrict =
                normalizeName(getDistrictName(selectedDistrictFeature));

            if (reportDistrict === selectedDistrict) {
                reportLayerGroup.addLayer(item.marker);
            }

        });

    }

    // ======================================
    // LOAD GEOJSON
    // ======================================

    fetch('/maps/medan-districts.geojson')

        .then(response => {
            if (!response.ok) {
                throw new Error('GeoJSON gagal dimuat');
            }

            return response.json();
        })

        .then(data => {

            const geojsonLayer = L.geoJSON(data, {

                style: function(feature) {
                    return getDistrictStyle(feature);
                },

                onEachFeature: function(feature, layer) {

                    const name = getDistrictName(feature);
                    const stats = getDistrictStats(feature);

                    // LABEL
                    layer.bindTooltip(
                        `${escapeHtml(name)} · ${stats.total}`,
                        {
                            permanent: true,
                            direction: 'center',
                            className: 'district-label'
                        }
                    );

                    // POPUP
                    layer.bindPopup(`
                        <div class="text-center">
                            <strong>${escapeHtml(name)}</strong>
                            <div class="small text-muted mt-1">
                                ${stats.total} laporan warga
                            </div>
                            <div class="small mt-2">
                                Klik wilayah untuk melihat ringkasan.
                            </div>
                        </div>
                    `);

                    // CLICK
                    layer.on('click', function() {

                        selectedDistrictFeature = feature;

                        updateDistrictStyles();
                        updateSummary(feature);
                        updateMarkers();

                        map.fitBounds(
                            layer.getBounds(),
                            {
                                padding: [30, 30],
                                maxZoom: 14
                            }
                        );

                    });

                    // HOVER
                    layer.on('mouseover', function() {

                        if (selectedDistrictFeature !== feature) {
                            layer.setStyle({
                                weight: 3,
                                fillOpacity: 0.65
                            });
                        }

                    });

                    layer.on('mouseout', function() {
                        layer.setStyle(getDistrictStyle(feature));
                    });

                    districtLayers.push({
                        feature: feature,
                        layer: layer
                    });

                }

            }).addTo(map);

            map.invalidateSize();

            // Fit map to Medan
            map.fitBounds(
                geojsonLayer.getBounds(),
                {
                    padding: [20, 20]
                }
            );

        })

        .catch(error => {
            console.error('Gagal memuat peta kecamatan:', error);
        });

    // ======================================
    // RESET DISTRICT
    // ======================================

    document.getElementById('resetDistrict')
        .addEventListener('click', function() {

            selectedDistrictFeature = null;

            updateDistrictStyles();
            updateSummary();
            updateMarkers();

            map.setView(
                [3.5952, 98.6722],
                12
            );

        });

    // ======================================
    // MY LOCATION
    // ======================================

    document.getElementById('myLocation')
        .addEventListener('click', function() {

            if (!navigator.geolocation) {
                alert('Browser tidak mendukung fitur lokasi.');
                return;
            }

            navigator.geolocation.getCurrentPosition(

                function(position) {

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    map.setView([lat, lng], 15);

                    L.circleMarker(
                        [lat, lng],
                        {
                            radius: 9,
                            color: '#ffffff',
                            fillColor: '#2563eb',
                            fillOpacity: 1,
                            weight: 3
                        }
                    )
                    .addTo(map)
                    .bindPopup('Lokasi kamu')
                    .openPopup();

                },

                function() {
                    alert('Tidak dapat mengakses lokasi. Periksa izin browser kamu.');
                }

            );

        });

    // ======================================
    // INITIAL SUMMARY
    // ======================================

    updateSummary();
    updateMarkers();

    window.addEventListener('resize', function() {
        map.invalidateSize();
    });

</script>

@endpush
