
@extends('layouts.citizen-report')

@section('title', 'Beranda')

@push('styles')
<style>
    .dashboard {
        padding-top: 28px;
        padding-bottom: 38px;
    }

    .muted {
        color: #586987;
    }

    .stat-card,
    .updates-card {
        background: white;
        border: 1px solid #dfe5f1;
        border-radius: 15px;
        padding: 18px;
        height: 100%;
    }

    .stat-number {
        font-size: 30px;
        font-weight: 700;
        margin: 5px 0;
    }

    .map-card {
        background: #eef2f8;
        border-radius: 17px;
        padding: 12px;
        height: 100%;
    }

    #securityMap {
        width: 100%;
        height: 390px;
        border-radius: 12px;
        z-index: 1;
    }

    .map-legend {
        background: white;
        border: 1px solid #dfe5f1;
        border-radius: 10px;
        padding: 12px;
        font-size: 13px;
        margin-top: 10px;
    }

    .legend-dot {
        display: inline-block;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        margin-right: 5px;
    }

    .update-item {
        padding: 15px 0;
        border-bottom: 1px solid #dfe5f1;
    }

    .update-item:last-child {
        border-bottom: none;
    }

    .update-label {
        display: inline-block;
        background: #eaf1ff;
        color: #155eef;
        border-radius: 7px;
        padding: 6px 10px;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .report-banner {
        background: #eaf1ff;
        border-radius: 16px;
        padding: 24px;
    }

    .btn-darkblue {
        background: #020d32;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 13px 20px;
        font-weight: 600;
    }

    .btn-darkblue:hover {
        background: #142653;
        color: white;
    }

    @media (max-width: 768px) {
        #securityMap {
            height: 320px;
        }
    }
</style>
@endpush


@section('content')

<div class="container dashboard">

    {{-- SUCCESS NOTIFICATION --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm mb-4"
             role="alert">

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>

            <h6 class="fw-bold mb-2">
                {{ session('success') }}
            </h6>

            <p class="mb-2">
                Tracking Code laporan kamu:
            </p>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <strong class="fs-5" id="trackingCode">
                    {{ session('tracking_code') }}
                </strong>

                <button type="button"
                        class="btn btn-sm btn-outline-success"
                        onclick="copyTrackingCode()">
                    <i class="bi bi-clipboard me-1"></i>
                    Salin kode
                </button>

                <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="copyTrackingLink()">
                    <i class="bi bi-link-45deg me-1"></i>
                    Salin link
                </button>

            </div>

            <small class="d-block mt-2">
                Simpan kode atau link ini untuk memantau perkembangan laporan.
            </small>

        </div>
    @endif


    {{-- WELCOME --}}
    <div class="mb-4">
        <p class="muted">
            @auth
                Selamat datang, {{ auth()->user()->name }}.
            @else
                Selamat datang.
            @endauth

            Bantu Medan lebih aman.
        </p>
    </div>


    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        @foreach (\App\Models\Report::CATEGORIES as $key => $label)

            <div class="col-6 col-lg-3">
                <div class="stat-card">

                    <div>{{ $label }}</div>

                    <div class="stat-number">
                        {{ $statistics[$key] }}
                    </div>

                    <small class="muted">
                        Laporan warga · pekan ini
                    </small>

                </div>
            </div>

        @endforeach

    </div>


    {{-- MAP AND UPDATES --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">

            <div class="map-card">

                <div id="securityMap"></div>

                <div class="map-legend">

                    <span class="me-3">
                        <span class="legend-dot bg-primary"></span>
                        PJU Rusak
                    </span>

                    <span class="me-3">
                        <span class="legend-dot bg-warning"></span>
                        Area Gelap
                    </span>

                    <span class="me-3">
                        <span class="legend-dot bg-danger"></span>
                        Begal/Curas
                    </span>

                    <span class="me-3">
                        <span class="legend-dot bg-secondary"></span>
                        Lain-lain
                    </span>

                    <span class="muted">
                        Titik menunjukkan lokasi laporan, bukan kepastian tingkat bahaya.
                    </span>

                </div>

            </div>

        </div>


        <div class="col-lg-4">

            <div class="updates-card">

                <h4 class="fw-bold mb-1">
                    Pembaruan sekitar
                </h4>

                <p class="muted small">
                    Informasi penanganan wilayah
                </p>

                @forelse ($updates as $update)

                    <div class="update-item">

                        <span class="update-label">
                            Pembaruan resmi
                        </span>

                        <h6 class="fw-bold">
                            {{ $update->area?->name ?? 'Pembaruan wilayah' }}
                        </h6>

                        <p class="mb-2">
                            {{ $update->action_description }}
                        </p>

                        <small class="muted">
                            {{ $update->created_at?->format('d M, H.i') }} WIB
                        </small>

                    </div>

                @empty

                    <div class="py-4 text-center muted">
                        Belum ada pembaruan wilayah.
                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- MY REPORTS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h4 class="fw-bold mb-1">
                        Laporan Saya
                    </h4>

                    <p class="text-secondary mb-0">
                        Pantau laporan yang pernah kamu kirim.
                    </p>
                </div>

                <a href="{{ route('reports.categories') }}"
                   class="btn btn-outline-dark">
                    + Buat laporan
                </a>

            </div>


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Tracking Code</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @auth

                            @forelse ($myReports as $report)

                                <tr>

                                    <td class="fw-semibold">
                                        {{ $report->tracking_code }}
                                    </td>

                                    <td>
                                        {{ $report->category_label }}
                                    </td>

                                    <td>
                                        {{ $report->location_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $report->created_at->format('d M Y') }}
                                    </td>

                                    <td>

                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'verifying' => 'info',
                                                'awaiting_approval' => 'warning',
                                                'verified' => 'primary',
                                                'investigating' => 'primary',
                                                'resolved' => 'success',
                                                'rejected' => 'danger',
                                            ];

                                            $statusLabels = [
                                                'pending' => 'Menunggu',
                                                'verifying' => 'Sedang diperiksa',
                                                'awaiting_approval' => 'Menunggu persetujuan',
                                                'verified' => 'Terverifikasi',
                                                'investigating' => 'Diproses',
                                                'resolved' => 'Selesai',
                                                'rejected' => 'Ditolak',
                                            ];
                                        @endphp

                                        <span class="badge text-bg-{{ $statusColors[$report->status] ?? 'secondary' }}">
                                            {{ $statusLabels[$report->status] ?? $report->status }}
                                        </span>

                                    </td>

                                    <td>

                                        <a href="{{ url('/reports/track/' . $report->tracking_code) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Detail
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5">

                                        <h6 class="fw-bold">
                                            Belum ada laporan
                                        </h6>

                                        <p class="text-secondary mb-0">
                                            Laporan yang kamu kirim akan muncul di sini.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        @else

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <h6 class="fw-bold">
                                        Login untuk melihat laporan
                                    </h6>

                                    <p class="text-secondary mb-3">
                                        Masuk ke akunmu untuk melihat daftar laporan yang pernah kamu kirim.
                                    </p>

                                    <a href="{{ route('login') }}"
                                       class="btn btn-darkblue btn-sm">
                                        Login Sekarang
                                    </a>

                                </td>
                            </tr>

                        @endauth

                    </tbody>

                </table>

            </div>


            @auth
                <div class="d-flex justify-content-end">
                    {{ $myReports->links() }}
                </div>
            @endauth

        </div>

    </div>


    {{-- REPORT CTA --}}
    <div class="report-banner d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3">

        <div>

            <h4 class="fw-bold">
                Ada masalah di sekitarmu?
            </h4>

            <p class="mb-0">
                Laporkan dengan aman. Jangan sertakan identitas korban
                atau data pribadi orang lain.
            </p>

        </div>

        <a href="{{ route('reports.categories') }}"
           class="btn btn-darkblue">
            + Buat laporan warga
        </a>

    </div>

</div>

@endsection


@push('scripts')
<script>
    // COPY TRACKING CODE
    function copyTrackingCode() {
        const element = document.getElementById('trackingCode');

        if (!element) return;

        navigator.clipboard.writeText(element.innerText.trim())
            .then(() => {
                alert('Tracking Code berhasil disalin!');
            })
            .catch(() => {
                alert('Gagal menyalin Tracking Code.');
            });
    }


    // COPY TRACKING LINK
    function copyTrackingLink() {
        const element = document.getElementById('trackingCode');

        if (!element) return;

        const trackingCode = element.innerText.trim();

        const trackingUrl =
            `${window.location.origin}/reports/track/${trackingCode}`;

        navigator.clipboard.writeText(trackingUrl)
            .then(() => {
                alert('Link pelacakan berhasil disalin!');
            })
            .catch(() => {
                alert('Gagal menyalin link pelacakan.');
            });
    }


    // SECURITY MAP
    const map = L.map('securityMap').setView([3.5952, 98.6722], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);


    // DATA LAPORAN DARI CONTROLLER
    const reports = @json($mapReports);


    // BATAS WILAYAH MEDAN
    const medanBounds = L.latLngBounds(
        [3.43, 98.52],
        [3.78, 98.82]
    );


    // WARNA KATEGORI
    const categoryColors = {
        pju_rusak: '#0d6efd',
        area_gelap: '#f0ad00',
        begal_curas: '#dc3545',
        lain_lain: '#6c757d'
    };

    const categoryLabels = {
        pju_rusak: 'PJU Rusak',
        area_gelap: 'Area Gelap',
        begal_curas: 'Begal/Curas',
        lain_lain: 'Lain-lain'
    };


    // TAMPILKAN MARKER
    reports.forEach(report => {

        const lat = Number(report.latitude);
        const lng = Number(report.longitude);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            !medanBounds.contains([lat, lng])
        ) {
            return;
        }

        const color = categoryColors[report.category] || '#6c757d';

        L.circleMarker([lat, lng], {
            radius: 8,
            color: color,
            fillColor: color,
            fillOpacity: 0.8
        })
        .bindPopup(`
            <strong>${categoryLabels[report.category] || 'Laporan'}</strong>
            <br>
            ${report.location_name ?? 'Lokasi laporan'}
            <br>
            Status: ${report.status}
        `)
        .addTo(map);

    });
</script>
@endpush
