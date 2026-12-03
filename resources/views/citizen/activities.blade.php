
@extends('layouts.citizen-report')

@section('title', 'Aktivitas Saya')

@section('content')

@php
    $categoryLabels = [
        'pju_rusak' => 'PJU Rusak',
        'area_gelap' => 'Area Gelap',
        'begal_curas' => 'Begal/Curas',
        'lain_lain' => 'Lain-lain',
    ];

    $statusLabels = [
        'pending' => 'Menunggu Verifikasi',
        'verifying' => 'Sedang Diperiksa',
        'awaiting_approval' => 'Menunggu Persetujuan',
        'verified' => 'Terverifikasi',
        'investigating' => 'Dalam Penanganan',
        'resolved' => 'Selesai',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="activity-page">

    {{-- PAGE HEADER --}}
    <div class="activity-header">
        <div>
            <span class="activity-eyebrow">AKUN WARGA</span>
            <h1>Aktivitas Saya</h1>
            <p>Pantau dan kelola seluruh laporan yang telah kamu kirim.</p>
        </div>

        <a href="{{ route('reports.create') }}" class="btn-create">
            <span>+</span> Buat Laporan
        </a>
    </div>

    {{-- STATISTICS --}}
    <div class="activity-stats">

        <div class="stat-card">
            <div class="stat-label">Total Laporan</div>
            <div class="stat-value">{{ $totalReports }}</div>
            <div class="stat-description">Seluruh laporan terkirim</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Dalam Penanganan</div>
            <div class="stat-value">{{ $processReports }}</div>
            <div class="stat-description">Sedang ditindaklanjuti</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Sedang Ditinjau</div>
            <div class="stat-value">{{ $reviewReports }}</div>
            <div class="stat-description">Menunggu pemeriksaan</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Selesai</div>
            <div class="stat-value">{{ $completedReports }}</div>
            <div class="stat-description">Laporan telah diselesaikan</div>
        </div>

    </div>

    {{-- REPORT TOOLBAR --}}
    <div class="activity-toolbar">

        <div class="toolbar-heading">
            <div>
                <h2>Riwayat Laporan</h2>
                <p>Kelola dan pantau perkembangan laporanmu.</p>
            </div>

            <span class="report-count">
                {{ $totalReports }} laporan
            </span>
        </div>

        <div class="toolbar-controls">

            <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">Semua</button>
                <button class="filter-tab" data-filter="review">Ditinjau</button>
                <button class="filter-tab" data-filter="process">Diproses</button>
                <button class="filter-tab" data-filter="done">Selesai</button>
            </div>

            <div class="search-box">
                <span>⌕</span>
                <input
                    type="text"
                    id="reportSearch"
                    placeholder="Cari nomor atau judul laporan..."
                >
            </div>

        </div>
    </div>

    {{-- REPORT LIST --}}
    <div class="activity-content">

        <div class="report-list" id="reportList">

            @forelse ($reports as $report)

                @php
                    $categoryLabel = $categoryLabels[$report->category] ?? 'Lain-lain';

                    $statusLabel = $statusLabels[$report->status]
                        ?? ucfirst($report->status);

                    $statusGroup = match ($report->status) {
                        'pending',
                        'verifying',
                        'awaiting_approval',
                        'verified' => 'review',

                        'investigating' => 'process',
                        'resolved' => 'done',

                        default => 'other',
                    };

                    $statusStyle = match ($statusGroup) {
                        'process' => 'process',
                        'done' => 'done',
                        default => 'review',
                    };

                    $location = $report->location_name
                        ?: ($report->kecamatan
                            ? $report->kecamatan . ', Kota Medan'
                            : 'Lokasi tidak tersedia');

                    $searchText = ($report->tracking_code ?? '')
                        . ' ' . $categoryLabel
                        . ' ' . $report->description
                        . ' ' . $location;
                @endphp

                <article
                    class="report-card"
                    data-status="{{ $statusGroup }}"
                    data-search="{{ strtolower($searchText) }}"
                >

                    <div class="report-card-top">

                        <div class="report-category">
                            <span class="category-dot
                                {{ $report->category === 'area_gelap' ? 'amber-dot' : '' }}
                                {{ $report->status === 'resolved' ? 'green-dot' : '' }}">
                            </span>

                            {{ $categoryLabel }}
                        </div>

                        <span class="status-badge {{ $statusStyle }}">
                            <span></span>
                            {{ $statusLabel }}
                        </span>

                    </div>

                    <h3>
                        {{ $report->tracking_code ?? 'Nomor laporan belum tersedia' }}
                    </h3>

                    <h4>
                        {{ \Illuminate\Support\Str::limit($report->description, 85) }}
                    </h4>

                    <div class="report-meta">
                        <span>⌖ {{ $location }}</span>

                        <span>
                            ◷ {{ $report->created_at->locale('id')->translatedFormat('j F Y · H.i') }} WIB
                        </span>
                    </div>

                    <div class="report-card-bottom">

                        <span class="report-updated">

                            @if ($report->status === 'resolved')
                                Diselesaikan
                            @else
                                Terakhir diperbarui
                            @endif

                            {{ $report->updated_at->locale('id')->translatedFormat('j F Y') }}

                        </span>

                        @if ($report->tracking_code)
                            <a
                                href="{{ route('reports.track', $report->tracking_code) }}"
                                class="report-detail"
                            >
                                Lihat detail <span>→</span>
                            </a>
                        @else
                            <span class="report-detail">
                                Detail tidak tersedia
                            </span>
                        @endif

                    </div>

                </article>

            @empty

                <div class="empty-state" id="emptyState">
                    <div class="empty-icon">⌕</div>
                    <h3>Belum Ada Laporan</h3>
                    <p>Laporan yang kamu kirim akan muncul di halaman ini.</p>
                </div>

            @endforelse

            @if ($reports->isNotEmpty())
                <div class="empty-state" id="emptyState" style="display:none;">
                    <div class="empty-icon">⌕</div>
                    <h3>Laporan tidak ditemukan</h3>
                    <p>Coba gunakan kata kunci atau filter status lainnya.</p>
                </div>
            @endif

        </div>

        {{-- SIDEBAR --}}
        <aside class="activity-sidebar">

            {{-- STATUS GUIDE --}}
            <div class="sidebar-card guide-card">

                <div class="sidebar-icon guide-icon">ⓘ</div>

                <h3>Memahami Status Laporan</h3>

                <p>
                    Setiap laporan akan melalui beberapa tahapan
                    sebelum dinyatakan selesai.
                </p>

                <div class="status-timeline">

                    <div class="timeline-item completed">
                        <span class="timeline-dot"></span>
                        <div>
                            <strong>Terkirim</strong>
                            <small>Laporan berhasil dikirim.</small>
                        </div>
                    </div>

                    <div class="timeline-item active">
                        <span class="timeline-dot"></span>
                        <div>
                            <strong>Menunggu Verifikasi</strong>
                            <small>Laporan menunggu pemeriksaan.</small>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div>
                            <strong>Sedang Ditinjau</strong>
                            <small>Laporan sedang dievaluasi.</small>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div>
                            <strong>Dalam Penanganan</strong>
                            <small>Instansi menindaklanjuti laporan.</small>
                        </div>
                    </div>

                    <div class="timeline-item last">
                        <span class="timeline-dot"></span>
                        <div>
                            <strong>Selesai</strong>
                            <small>Penanganan laporan telah selesai.</small>
                        </div>
                    </div>

                </div>

                <div class="guide-note">
                    Waktu penanganan bergantung pada kondisi dan kewenangan instansi terkait.
                </div>

            </div>

            {{-- PRIVACY CARD --}}
            <div class="privacy-note">

                <span class="privacy-icon">♧</span>

                <div>
                    <strong>Privasi tetap terjaga</strong>
                    <p>
                        Riwayat laporan ini hanya dapat dilihat oleh akunmu.
                        Identitas pelapor tidak ditampilkan pada informasi publik.
                    </p>
                </div>

            </div>

        </aside>

    </div>

</div>

@endsection

@push('styles')
<style>
    .activity-page {
        --navy: #071333;
        --navy-light: #17284d;
        --muted: #64748b;
        --border: #e1e7f0;
        --bg: #f5f7fc;
        --blue: #2563eb;
        --amber: #b66a0a;
        --green: #16834b;

        color: var(--navy);
        padding: 32px;
        max-width: 1440px;
        margin: 0 auto;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    .activity-page *,
    .activity-page *::before,
    .activity-page *::after {
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    /* HEADER */

    .activity-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 30px;
    }

    .activity-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #8794aa;
    }

    .activity-header h1 {
        font-size: 30px;
        font-weight: 700;
        margin: 7px 0;
        color: var(--navy);
    }

    .activity-header p,
    .toolbar-heading p {
        font-size: 14px;
        color: var(--muted);
        margin: 0;
        line-height: 1.6;
    }

    .btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        background: var(--navy);
        color: white;
        border-radius: 9px;
        padding: 12px 19px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-create:hover {
        background: #14264d;
        color: white;
        transform: translateY(-2px);
    }

    .btn-create span {
        font-size: 19px;
    }

    /* STATISTICS */

    .activity-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 36px;
    }

    .stat-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 21px;
        transition: .2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(7, 19, 51, .05);
    }

    .stat-label {
        font-size: 13px;
        color: #66758e;
        font-weight: 600;
        margin-bottom: 13px;
    }

    .stat-value {
        font-size: 31px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 5px;
    }

    .stat-description {
        color: #8794aa;
        font-size: 12px;
    }

    /* TOOLBAR */

    .activity-toolbar {
        margin-bottom: 20px;
    }

    .toolbar-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
        gap: 12px;
    }

    .toolbar-heading h2 {
        font-size: 19px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .toolbar-heading p {
        font-size: 12px;
    }

    .report-count {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        background: #eaf0f8;
        padding: 7px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .toolbar-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-tabs {
        display: flex;
        align-items: center;
        gap: 5px;
        background: #e9edf5;
        border-radius: 9px;
        padding: 4px;
    }

    .filter-tab {
        background: transparent;
        border: none;
        border-radius: 7px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 600;
        color: #63718a;
        cursor: pointer;
        transition: .2s;
        white-space: nowrap;
    }

    .filter-tab:hover {
        color: var(--navy);
    }

    .filter-tab.active {
        color: white;
        background: var(--navy);
        box-shadow: 0 2px 5px rgba(7, 19, 51, .12);
    }

    .search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 270px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 9px;
        padding: 0 14px;
        height: 43px;
    }

    .search-box span {
        font-size: 21px;
        color: #8996aa;
    }

    .search-box input {
        width: 100%;
        border: none;
        outline: none;
        font-size: 12px;
        color: var(--navy);
        background: transparent;
    }

    .search-box:focus-within {
        border-color: #8ba9df;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .07);
    }

    /* MAIN CONTENT */

    .activity-content {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, .85fr);
        gap: 22px;
        align-items: start;
    }

    .report-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 0;
    }

    .report-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 21px 22px;
        transition: .2s;
    }

    .report-card:hover {
        border-color: #c5d1e2;
        box-shadow: 0 8px 24px rgba(7, 19, 51, .045);
        transform: translateY(-2px);
    }

    .report-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 17px;
    }

    .report-category {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #718096;
        font-size: 12px;
        font-weight: 600;
    }

    .category-dot {
        width: 8px;
        height: 8px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #416bc1;
    }

    .amber-dot {
        background: #e5a332;
    }

    .green-dot {
        background: #21a36a;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-badge > span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-badge.process {
        background: #eaf2ff;
        color: #2862bb;
    }

    .status-badge.review {
        background: #fff4df;
        color: #a8660c;
    }

    .status-badge.done {
        background: #e8f7ee;
        color: #17834e;
    }

    .report-card h3 {
        font-size: 12px;
        font-weight: 600;
        color: #8794aa;
        margin: 0 0 6px;
    }

    .report-card h4 {
        font-size: 15px;
        font-weight: 600;
        color: var(--navy);
        margin: 0 0 13px;
        line-height: 1.5;
    }

    .report-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px 18px;
        color: #78869d;
        font-size: 12px;
    }

    .report-card-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #edf0f5;
        margin-top: 17px;
        padding-top: 13px;
        gap: 10px;
    }

    .report-updated {
        font-size: 11px;
        color: #96a1b2;
    }

    .report-detail {
        color: #142b54;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .report-detail:hover {
        color: #3267c5;
    }

    .report-detail span {
        margin-left: 4px;
    }

    /* EMPTY STATE */

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .empty-icon {
        font-size: 32px;
        color: #9aa7ba;
    }

    .empty-state h3 {
        font-size: 16px;
        font-weight: 600;
        margin: 12px 0 6px;
    }

    .empty-state p {
        font-size: 12px;
        color: var(--muted);
    }

    /* SIDEBAR */

    .activity-sidebar {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .sidebar-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 21px;
    }

    .sidebar-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 9px;
        font-size: 19px;
    }

    .sidebar-card h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .sidebar-card > p {
        color: #77859b;
        font-size: 12px;
        line-height: 1.7;
        margin: 0 0 22px;
    }

    /* TIMELINE */

    .guide-icon {
        background: #edf2fb;
        color: #355b9c;
        margin-bottom: 14px;
    }

    .status-timeline {
        padding-left: 5px;
    }

    .timeline-item {
        position: relative;
        display: flex;
        gap: 13px;
        padding-bottom: 21px;
    }

    .timeline-item:not(.last)::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 12px;
        width: 1px;
        height: calc(100% - 10px);
        background: #e0e6ef;
    }

    .timeline-dot {
        position: relative;
        z-index: 1;
        width: 11px;
        height: 11px;
        flex-shrink: 0;
        margin-top: 2px;
        border-radius: 50%;
        border: 2px solid #d6deea;
        background: white;
    }

    .timeline-item.completed .timeline-dot {
        background: #20a16a;
        border-color: #20a16a;
    }

    .timeline-item.active .timeline-dot {
        background: white;
        border: 3px solid #e4a23a;
        box-shadow: 0 0 0 3px #fff3dc;
    }

    .timeline-item strong {
        display: block;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .timeline-item small {
        display: block;
        color: #8a97a9;
        font-size: 11px;
        line-height: 1.5;
    }

    .timeline-item.active strong {
        color: #b47618;
    }

    .guide-note {
        padding: 12px;
        background: #f6f8fc;
        color: #78869b;
        border-radius: 8px;
        font-size: 11px;
        line-height: 1.7;
    }

    /* PRIVACY */

    .privacy-note {
        display: flex;
        gap: 12px;
        padding: 16px;
        background: #fff8e9;
        border: 1px solid #f3e6c9;
        border-radius: 12px;
    }

    .privacy-icon {
        color: #aa751e;
        font-size: 20px;
        flex-shrink: 0;
    }

    .privacy-note strong {
        font-size: 12px;
        font-weight: 600;
        color: #85520b;
    }

    .privacy-note p {
        margin: 5px 0 0;
        color: #99713b;
        font-size: 11px;
        line-height: 1.7;
    }

    /* TABLET */

    @media (max-width: 1100px) {
        .activity-content {
            grid-template-columns: minmax(0, 1.4fr) minmax(250px, .9fr);
        }

        .activity-stats {
            gap: 12px;
        }

        .stat-card {
            padding: 17px;
        }
    }

    @media (max-width: 850px) {
        .activity-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .activity-content {
            grid-template-columns: 1fr;
        }

        .activity-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .privacy-note {
            grid-column: span 2;
        }

        .toolbar-controls {
            align-items: stretch;
        }

        .filter-tabs {
            overflow-x: auto;
        }
    }

    /* MOBILE */

    @media (max-width: 600px) {
        .activity-page {
            padding: 24px 0 35px;
        }

        .activity-header {
            align-items: flex-start;
            gap: 12px;
        }

        .activity-header h1 {
            font-size: 25px;
        }

        .activity-header p {
            font-size: 12px;
            line-height: 1.6;
        }

        .btn-create {
            padding: 10px 12px;
            font-size: 11px;
        }

        .activity-stats {
            gap: 10px;
            margin-bottom: 28px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-label {
            font-size: 11px;
        }

        .stat-value {
            font-size: 26px;
        }

        .stat-description {
            font-size: 10px;
            line-height: 1.5;
        }

        .toolbar-heading h2 {
            font-size: 17px;
        }

        .toolbar-heading p {
            font-size: 11px;
        }

        .toolbar-controls {
            flex-direction: column;
        }

        .filter-tabs {
            width: 100%;
            justify-content: flex-start;
        }

        .filter-tab {
            padding: 9px 12px;
            font-size: 10px;
        }

        .search-box {
            width: 100%;
            min-width: 0;
        }

        .report-card {
            padding: 16px;
        }

        .report-card h4 {
            font-size: 14px;
        }

        .report-card-top {
            align-items: flex-start;
            flex-direction: column;
        }

        .report-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 7px;
        }

        .report-card-bottom {
            align-items: flex-start;
            flex-direction: column;
        }

        .activity-sidebar {
            display: flex;
        }

        .privacy-note {
            grid-column: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.filter-tab');
    const searchInput = document.getElementById('reportSearch');
    const cards = document.querySelectorAll('.report-card');
    const emptyState = document.getElementById('emptyState');

    let activeFilter = 'all';

    function filterReports() {

        const keyword = searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

        let visibleCount = 0;

        cards.forEach(card => {

            const status = card.dataset.status;
            const searchData = (card.dataset.search || '').toLowerCase();

            const matchesFilter =
                activeFilter === 'all' || status === activeFilter;

            const matchesSearch = searchData.includes(keyword);

            const isVisible = matchesFilter && matchesSearch;

            card.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }
    }

    tabs.forEach(tab => {

        tab.addEventListener('click', function () {

            tabs.forEach(item => item.classList.remove('active'));

            this.classList.add('active');

            activeFilter = this.dataset.filter;

            filterReports();
        });

    });

    if (searchInput) {
        searchInput.addEventListener('input', filterReports);
    }

});
</script>
@endpush
