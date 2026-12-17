<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Superadmin') - LaporBah!</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root{--navy:#020d32;--yellow:#ffed78;--page:#f5f7ff;--ink:#182542}
        body{background:var(--page);color:var(--ink);font-family:Arial,sans-serif}
        .sa-shell{min-height:100vh}.sa-sidebar{width:258px;min-width:258px;background:var(--navy);color:#fff;position:sticky;top:0;height:100vh;overflow-y:auto}
        .sa-brand{padding:24px 22px 18px}.sa-brand img{width:38px;height:38px;object-fit:contain}
        .sa-section{padding:18px 24px 7px;color:#aab4cc;font-size:11px;font-weight:700;letter-spacing:.08em}
        .sa-link{display:flex;align-items:center;gap:13px;margin:4px 12px;padding:12px 14px;border-radius:10px;color:#fff;text-decoration:none;font-size:14px}
        .sa-link:hover{background:#14234c;color:#fff}.sa-link.active{background:var(--yellow);color:var(--navy);font-weight:700}
        .sa-link i{font-size:18px}.sa-main{min-width:0;min-height:100vh;flex:1;display:flex;flex-direction:column}
        .sa-top{height:76px;background:#fff;border-bottom:1px solid #e5e9f2}
        .sa-content{padding:30px 32px;flex:1}.sa-footer{padding:0 32px 20px;color:#64748b;font-size:12px}
        .card{border:1px solid #e7eaf1;border-radius:14px}.stat-icon{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;font-size:20px}
        @media(max-width:768px){.sa-sidebar{width:76px;min-width:76px}.sa-brand{padding:20px 18px}.sa-brand .brand-text,.sa-section,.sa-link span,.sa-profile{display:none}.sa-link{justify-content:center;padding:13px 8px}.sa-content{padding:20px 14px}.sa-footer{padding:0 14px 16px}}
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex sa-shell">
    <aside class="sa-sidebar d-flex flex-column">
        <div class="sa-brand">
            <a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none text-white">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('images/laporbah-logo.png') }}" alt="LaporBah!">
                    <span class="brand-text fw-bold fs-4 text-warning">LaporBah!</span>
                </div>
                <div class="brand-text small mt-2 fw-semibold">PANEL SUPERADMIN</div>
            </a>
        </div>
        <div class="sa-section">OVERVIEW</div>
        <nav>
            <a href="{{ route('superadmin.dashboard') }}" class="sa-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid"></i><span>Dashboard</span></a>
        </nav>
        <div class="sa-section">PENGELOLAAN</div>
        <nav class="flex-grow-1">
            <a href="{{ route('superadmin.users') }}" class="sa-link {{ request()->routeIs('superadmin.users*') ? 'active' : '' }}"><i class="bi bi-people"></i><span>Manajemen Akun</span></a>
            <a href="{{ route('superadmin.reports.index') }}" class="sa-link {{ request()->is('superadmin/reports*') ? 'active' : '' }}"><i class="bi bi-clipboard-data"></i><span>Manajemen Laporan</span></a>
            <a href="{{ route('superadmin.map') }}" class="sa-link {{ request()->is('superadmin/map') ? 'active' : '' }}"><i class="bi bi-map"></i><span>Peta Monitoring</span></a>
            <a href="{{ route('superadmin.teams.index') }}" class="sa-link {{ request()->is('superadmin/teams*') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i><span>Manajemen Tim</span></a>
            <a href="{{ route('superadmin.operations') }}" class="sa-link {{ request()->is('superadmin/operations*') ? 'active' : '' }}"><i class="bi bi-person-workspace"></i><span>Operasional Lapangan</span></a>
            <a href="{{ route('superadmin.statistics') }}" class="sa-link {{ request()->is('superadmin/statistics*') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i><span>Statistik</span></a>
            <a href="{{ route('superadmin.settings') }}" class="sa-link {{ request()->routeIs('superadmin.settings*') ? 'active' : '' }}"><i class="bi bi-gear"></i><span>Pengaturan Sistem</span></a>
        </nav>
        <div class="sa-profile p-4 mt-auto">
            <div class="fw-semibold">{{ auth()->user()->name }}</div>
            <small class="text-white-50">Superadmin</small>
            <form action="{{ route('logout') }}" method="POST" class="mt-3">@csrf
                <button class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
            </form>
        </div>
    </aside>
    <div class="sa-main">
        <header class="sa-top d-flex align-items-center justify-content-between px-4">
            <div class="small fw-semibold">LaporBah! <span class="text-secondary mx-1">/</span> @yield('breadcrumb','Dashboard')</div>
            <div class="text-end"><div class="fw-semibold small">{{ auth()->user()->name }}</div><small class="text-secondary">Administrator Sistem</small></div>
        </header>
        <main class="sa-content">@yield('content')</main>
        <footer class="sa-footer d-flex justify-content-between flex-wrap gap-2"><span>LaporBah! · Sistem Pemantauan Laporan Warga</span><span>Panel Superadmin</span></footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
