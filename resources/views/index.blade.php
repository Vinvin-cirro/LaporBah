
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - LaporBah!</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >
    <!-- Favicon LaporBah -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <style>
        /* =========================
        NOTIFICATION DROPDOWN
        ========================= */

        .notification-dropdown {
            position: relative;
        }

        .notification-button {
            position: relative;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 22px;
            transition: .2s ease;
        }

        .notification-button:hover,
        .notification-button:focus {
            background: rgba(255, 255, 255, .12);
            color: #ffe45c;
        }

        .notification-dot {
            position: absolute;
            top: 5px;
            right: 5px;
            width: 11px;
            height: 11px;
            background: #ffe45c;
            border: 2px solid #020d32;
            border-radius: 50%;
        }

        .notification-menu {
            width: 360px;
            max-width: calc(100vw - 30px);
            padding: 0;
            margin-top: 12px !important;
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(2, 13, 50, .18);
        }

        .notification-header {
            padding: 16px 18px;
            border-bottom: 1px solid #edf0f5;
        }

        .notification-list {
            max-height: 370px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 17px;
            color: #172441;
            text-decoration: none;
            border-bottom: 1px solid #f0f2f7;
            transition: background .2s ease;
        }

        .notification-item:hover {
            background: #f7f8fc;
            color: #172441;
        }

        .notification-item.unread {
            background: #fffdf2;
        }

        .notification-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #fff4c2;
            color: #927000;
            font-size: 17px;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .notification-message {
            font-size: 12px;
            color: #586987;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .notification-time {
            font-size: 11px;
            color: #8994a8;
        }

        .notification-item-dot {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            margin-top: 5px;
            border-radius: 50%;
            background: #ffe45c;
        }

        .notification-footer {
            display: block;
            padding: 13px;
            text-align: center;
            color: #927000;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background .2s ease;
        }

        .notification-footer:hover {
            background: #fff9df;
            color: #705500;
        }

        .notification-empty {
            padding: 30px 15px;
            text-align: center;
            color: #8994a8;
            font-size: 13px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            flex-shrink: 0;
            border: 2px solid rgba(255, 255, 255, 0.8);
        }
        body {
            background: #f5f7ff;
            color: #172441;
            font-family: Arial, sans-serif;
        }

        .topbar {
            background: #020d32;
            color: white;
        }

        .brand {
            text-decoration: none;
            margin-top: 10px;
        }

        .brand h1 {
            color: #ffe45c;
            font-size: 25px;
            font-weight: 700;
        }

        .brand p {
            color: #ffffff;
            font-size: 11px;
            margin-top: 2px;
        }

        .brand-logo {
            height: 64px;
            width: auto;
            object-fit: contain;
            margin-right: 24px;
            filter: drop-shadow(0 0 3px rgba(255, 255, 255, 0.25))
                drop-shadow(0 0 7px rgba(255, 255, 255, 0.05));
        }

        .nav-link {
            color: white;
            font-weight: 600;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffe45c;
        }

        .dashboard {
            padding-top: 28px;
            padding-bottom: 38px;
        }

        .page-title {
            font-size: 36px;
            font-weight: 700;
        }
        .text-kuning{
            color: #ffe45c !important;
        }
        .btn-kuning{
            background: #ffe45c;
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

        .footer {
            background: white;
            border-top: 1px solid #dfe5f1;
            padding: 22px 0;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 28px;
            }

            #securityMap {
                height: 320px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg topbar">
    <div class="container py-2">
        <img
            src="{{ asset('images/laporbah-logo.png') }}"
            alt="LaporBah!"
            class="brand-logo"
        >

        <a href="/" class="brand">
            <h1>LaporBah!</h1>
            <p>Untuk warga Medan</p>
        </a>

        <button
            class="navbar-toggler bg-light"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        
        <div class="collapse navbar-collapse" id="mainNavbar">
            <div class="navbar-nav mx-auto gap-lg-4">
                <a
                    class="nav-link active text-kuning"
                    href="{{ route('index') }}"
                >
                    Beranda
                </a>

                <a class="nav-link" href="#securityMap">
                    Peta Keamanan
                </a>

                <a class="nav-link" href="#">
                    Navigasi Aman
                </a>

                <a class="nav-link" href="#">
                    Statistik
                </a>
            </div>

            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">

                {{-- Tombol Lapor --}}
                <a href="{{ route('reports.categories') }}" class="btn btn-outline-light">
                    + Lapor
                </a>

                
                @auth

                    {{-- NOTIFICATION DROPDOWN --}}
                    <div class="dropdown notification-dropdown">

                        <button
                            class="notification-button"
                            type="button"
                            data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"
                            aria-expanded="false"
                            aria-label="Notifications"
                        >
                            <i class="bi bi-bell"></i>

                            @if ($unreadNotificationsCount > 0)
                                <span class="notification-dot"></span>
                            @endif
                        </button>

                        <div class="dropdown-menu dropdown-menu-end notification-menu">

                            {{-- HEADER --}}
                            <div class="notification-header d-flex justify-content-between align-items-center">

                                <h6 class="fw-bold mb-0">
                                    Notifications
                                </h6>

                                @if ($unreadNotificationsCount > 0)
                                    <small class="text-secondary">
                                        {{ $unreadNotificationsCount }} unread
                                    </small>
                                @endif

                            </div>

                            {{-- NOTIFICATION LIST --}}
                            <div class="notification-list">

                                @forelse ($notifications as $notification)

                                    <a
                                        href="{{ data_get($notification->data, 'url') ?: route('citizen.notifications') }}"
                                        class="notification-item {{ $notification->read_at === null ? 'unread' : '' }}"
                                    >

                                        <div class="notification-icon">
                                            <i class="bi bi-bell"></i>
                                        </div>

                                        <div class="notification-content">

                                            <div class="notification-title">
                                                {{ data_get($notification->data, 'title', 'Pembaruan notifikasi') }}
                                            </div>

                                            <p class="notification-message">
                                                {{ data_get($notification->data, 'message', 'Ada pembaruan terbaru untuk kamu.') }}
                                            </p>

                                            <div class="notification-time">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </div>

                                        </div>

                                        @if ($notification->read_at === null)
                                            <span class="notification-item-dot"></span>
                                        @endif

                                    </a>

                                @empty

                                    <div class="notification-empty">
                                        <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                                        Belum ada notifikasi.
                                    </div>

                                @endforelse

                            </div>

                            {{-- FOOTER --}}
                            <a
                                href="{{ route('citizen.notifications') }}"
                                class="notification-footer"
                            >
                                See all notifications
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </div>


                    {{-- PROFILE DROPDOWN --}}
                    <div class="dropdown">

                        <button
                            class="btn d-flex align-items-center gap-2 text-white border-0 dropdown-toggle profile-dropdown"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <img
                                src="{{ asset('images/default-profile.png') }}"
                                alt="Foto Profil"
                                class="profile-avatar"
                            >

                            <span class="fw-semibold">
                                {{ auth()->user()->name }}
                            </span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">

                            <li>
                                <a class="dropdown-item" href="{{ route('citizen.profile') }}">
                                    <i class="bi bi-person me-2"></i>
                                    Detail Profil
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('citizen.activities') }}">
                                    <i class="bi bi-clock-history me-2"></i>
                                    Aktivitas Saya
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="#">
                                    <i class="bi bi-gear me-2"></i>
                                    Pengaturan
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf

                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>

                @else

                    <a href="{{ route('login') }}" class="btn btn-md text-darkblue btn-kuning">
                        Login
                    </a>

                @endauth


            </div>
        </div>
    </div>
</nav>



<main class="container dashboard">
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
    <div class="mb-4">
        <!-- <h1 class="page-title">Beranda</h1> -->

        <p class="muted">
            @auth
                Selamat datang, {{ auth()->user()->name }}.
            @else
                Selamat datang.
            @endauth

            Bantu Medan lebih aman.
        </p>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        @foreach (\App\Models\Report::CATEGORIES as $key => $label)
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div>{{ $label }}</div>
                    <div class="stat-number">{{ $statistics[$key] }}</div>
                    <small class="muted">Laporan warga · pekan ini</small>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Map and Updates -->
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="map-card">
                <div id="securityMap"></div>

                <div class="map-legend">
                    <span class="me-3"><span class="legend-dot bg-primary"></span> PJU Rusak</span>
                    <span class="me-3"><span class="legend-dot bg-warning"></span> Area Gelap</span>
                    <span class="me-3"><span class="legend-dot bg-danger"></span> Begal/Curas</span>
                    <span class="me-3"><span class="legend-dot bg-secondary"></span> Lain-lain</span>
                    <span class="muted">Titik menunjukkan lokasi laporan, bukan kepastian tingkat bahaya.</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="updates-card">
                <h4 class="fw-bold mb-1">Pembaruan sekitar</h4>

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

    <!-- My Reports -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-1">Laporan Saya</h4>

                    <p class="text-secondary mb-0">
                        Pantau laporan yang pernah kamu kirim.
                    </p>
                </div>

                <a href="{{ route('reports.categories') }}" class="btn btn-outline-dark">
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
                                                'verified' => 'info',
                                                'investigating' => 'primary',
                                                'resolved' => 'success',
                                                'rejected' => 'danger',
                                            ];

                                            $statusLabels = [
                                                'pending' => 'Menunggu',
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
                                        <a
                                            href="{{ url('/reports/track/' . $report->tracking_code) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <h6 class="fw-bold">Belum ada laporan</h6>

                                        <p class="text-secondary mb-0">
                                            Laporan yang kamu kirim akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        @else
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <h6 class="fw-bold">Login untuk melihat laporan</h6>

                                    <p class="text-secondary mb-3">
                                        Masuk ke akunmu untuk melihat daftar laporan yang pernah kamu kirim.
                                    </p>

                                    <a href="{{ route('login') }}" class="btn btn-darkblue btn-sm">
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

    <!-- Report CTA -->
    <div class="report-banner d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3">

        <div>
            <h4 class="fw-bold">Ada masalah di sekitarmu?</h4>

            <p class="mb-0">
                Laporkan dengan aman. Jangan sertakan identitas korban
                atau data pribadi orang lain.
            </p>
        </div>

        <a href="{{ route('reports.categories') }}" class="btn btn-darkblue">
            + Buat laporan warga
        </a>

    </div>

</main>

<footer class="footer">
    <div class="container d-flex flex-column flex-md-row
                justify-content-between gap-3">

        <div>
            <strong>LaporBah! · Bersama untuk Medan</strong>

            <p class="muted small mb-0">
                Bukan layanan darurat. Utamakan keselamatan diri.
            </p>
        </div>

        <div class="small">
            <a href="#" class="text-decoration-none text-dark me-3">Bantuan</a>
            <a href="#" class="text-decoration-none text-dark me-3">Tentang</a>
            <a href="#" class="text-decoration-none text-dark me-3">Ketentuan</a>
            <a href="#" class="text-decoration-none text-dark">Privasi</a>
        </div>
        <small class="text-muted">
            © 2026 LaporBah · Developed by Elsya Vindy
        </small>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    function copyTrackingLink() {
        const trackingCode = document.getElementById('trackingCode').innerText.trim();

        const trackingUrl = `${window.location.origin}/reports/track/${trackingCode}`;

        navigator.clipboard.writeText(trackingUrl)
            .then(() => {
                alert('Link pelacakan berhasil disalin!');
            })
            .catch(() => {
                alert('Gagal menyalin link pelacakan.');
            });
    }
    // Pusat peta Kota Medan
    const map = L.map('securityMap').setView([3.5952, 98.6722], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Data laporan dari Laravel Controller
    const reports = @json($mapReports);

    // Perkiraan batas tampilan wilayah Medan
    const medanBounds = L.latLngBounds(
        [3.43, 98.52],
        [3.78, 98.82]
    );

    reports.forEach(report => {
        const lat = Number(report.latitude);
        const lng = Number(report.longitude);

        // Abaikan koordinat yang tidak valid atau di luar Medan
        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            !medanBounds.contains([lat, lng])
        ) {
            return;
        }

        const categoryColors = { pju_rusak: '#0d6efd', area_gelap: '#f0ad00', begal_curas: '#dc3545', lain_lain: '#6c757d' };
        const color = categoryColors[report.category] || '#6c757d';

        L.circleMarker([lat, lng], {
            radius: 8,
            color: color,
            fillColor: color,
            fillOpacity: 0.8
        })
        .bindPopup(`
            <strong>${({pju_rusak:'PJU Rusak', area_gelap:'Area Gelap', begal_curas:'Begal/Curas', lain_lain:'Lain-lain'})[report.category] || 'Laporan'}</strong>
            <br>
            ${report.location_name ?? 'Lokasi laporan'}
            <br>
            Status: ${report.status}
        `)
        .addTo(map);
    });
</script>

</body>
</html>
    