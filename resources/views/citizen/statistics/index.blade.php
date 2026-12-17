@extends('layouts.citizen-report')

@section('title', 'Statistik')

@section('content')
<style>
    .stats-page { padding: 30px 0 46px; }
    .stats-heading h1 { color:#172441; font-size: clamp(26px, 3vw, 36px); font-weight:750; margin-bottom:5px; }
    .stats-heading p { color:#647087; margin-bottom:24px; }
    .stats-filters { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:12px; margin-bottom:20px; }
    .stats-filters .form-select,.stats-filters .form-control { min-height:45px; border:1px solid #cbd2df; border-radius:10px; color:#172441; font-size:14px; }
    .stats-filters .period-buttons { grid-column:span 4; display:flex; gap:10px; }
    .period-buttons .btn { flex:1; min-height:45px; border:1px solid #cbd2df; border-radius:10px; color:#172441; background:#fff; font-size:14px; font-weight:600; }
    .period-buttons .btn.active { background:#020d32; color:#fff; border-color:#020d32; }
    .stats-filters .filter-category { grid-column:span 1; }
    .stats-filters .filter-district { grid-column:span 1; }
    .custom-dates { grid-column:1/-1; display:flex; align-items:end; gap:10px; }
    .custom-dates .date-field { max-width:190px; }
    .stats-card,.chart-card { background:#fff; border:1px solid #e0e5ed; border-radius:15px; box-shadow:0 1px 2px rgba(20,35,65,.02); }
    .stats-card { padding:17px 18px; min-height:110px; }
    .stats-card .label { color:#3f4859; font-size:13px; margin-bottom:7px; }
    .stats-card .value { color:#172441; font-size:29px; line-height:1.1; font-weight:750; }
    .stats-card .hint { color:#778195; font-size:12px; margin-top:10px; }
    .chart-card { padding:19px 20px; height:100%; }
    .chart-card h2 { color:#172441; font-size:17px; font-weight:700; margin:0 0 5px; }
    .chart-subtitle { color:#7a8495; font-size:12px; margin-bottom:15px; }
    .chart-wrap { position:relative; height:220px; }
    .district-list { display:flex; flex-direction:column; gap:15px; margin-top:20px; }
    .district-row { display:grid; grid-template-columns:115px minmax(40px,1fr) 30px; align-items:center; gap:12px; font-size:13px; color:#303b50; }
    .district-track { height:10px; background:#edf0f6; border-radius:10px; overflow:hidden; }
    .district-fill { height:100%; background:#061b49; border-radius:10px; }
    .district-count { text-align:right; font-weight:700; color:#172441; }
    .category-rows { display:flex; flex-direction:column; gap:16px; margin-top:24px; }
    .category-row { display:grid; grid-template-columns:125px 1fr 32px; align-items:center; gap:12px; font-size:13px; }
    .category-track { height:11px; background:#edf0f6; border-radius:10px; overflow:hidden; }
    .category-fill { height:100%; border-radius:10px; background:#1f63bd; }
    .category-fill.alt { background:#061b49; }
    .category-count { text-align:right; font-weight:700; }
    .stats-note { color:#6b7588; font-size:12px; line-height:1.6; margin-top:22px; }
    .empty-chart { height:100%; display:flex; align-items:center; justify-content:center; color:#8a93a3; font-size:13px; }
    @media(max-width: 991px) { .stats-filters { grid-template-columns:repeat(2,minmax(0,1fr)); } .stats-filters .period-buttons { grid-column:1/-1; flex-wrap:wrap; } .stats-filters .filter-category,.stats-filters .filter-district { grid-column:span 1; } }
    @media(max-width: 575px) { .stats-page { padding-top:22px; } .period-buttons { display:grid!important; grid-template-columns:repeat(2,1fr); } .custom-dates { flex-wrap:wrap; } .custom-dates .date-field { max-width:none; flex:1 1 140px; } .chart-card { padding:16px; } .district-row { grid-template-columns:95px minmax(30px,1fr) 25px; gap:8px; } .category-row { grid-template-columns:105px 1fr 25px; gap:8px; } }
</style>

<div class="container stats-page">
    <div class="stats-heading">
        <h1>Statistik komunitas</h1>
        <p>Ringkasan laporan warga, bukan angka kriminalitas terkonfirmasi.</p>
    </div>

    <form method="GET" action="{{ route('citizen.statistics') }}" id="statisticsFilter" class="stats-filters">
        <div class="period-buttons">
            <button type="submit" name="period" value="today" class="btn {{ $period === 'today' ? 'active' : '' }}">Hari ini</button>
            <button type="submit" name="period" value="week" class="btn {{ $period === 'week' ? 'active' : '' }}">Pekan ini</button>
            <button type="submit" name="period" value="month" class="btn {{ $period === 'month' ? 'active' : '' }}">Bulan ini</button>
            <button type="button" id="customPeriodButton" class="btn {{ $period === 'custom' ? 'active' : '' }}">Rentang khusus</button>
        </div>
        <select class="form-select filter-category" name="category" aria-label="Filter kategori" onchange="this.form.submit()">
            <option value="">Kategori: semua</option>
            @foreach(\App\Models\Report::CATEGORIES as $key => $label)
                <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select class="form-select filter-district" name="kecamatan" aria-label="Filter kecamatan" onchange="this.form.submit()">
            <option value="">Wilayah: Kota Medan</option>
            @foreach($availableKecamatan as $district)
                <option value="{{ $district }}" @selected($kecamatan === $district)>{{ $district }}</option>
            @endforeach
        </select>
        <div class="custom-dates {{ $period === 'custom' ? '' : 'd-none' }}" id="customDateFields">
            <div class="date-field"><label class="form-label small mb-1" for="start_date">Dari tanggal</label><input class="form-control" type="date" id="start_date" name="start_date" value="{{ request('start_date', $startDate->toDateString()) }}"></div>
            <div class="date-field"><label class="form-label small mb-1" for="end_date">Sampai tanggal</label><input class="form-control" type="date" id="end_date" name="end_date" value="{{ request('end_date', $endDate->toDateString()) }}"></div>
            <button type="submit" name="period" value="custom" class="btn btn-primary" style="background:#020d32;border-color:#020d32;min-height:42px">Terapkan</button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="stats-card"><div class="label">Total laporan</div><div class="value">{{ number_format($totalReports, 0, ',', '.') }}</div><div class="hint">Laporan warga · periode terpilih</div></div></div>
        @foreach($categoryStatistics as $item)
            <div class="col-6 col-lg-3"><div class="stats-card"><div class="label">{{ $item['label'] }}</div><div class="value">{{ number_format($item['total'], 0, ',', '.') }}</div><div class="hint">Laporan warga · periode terpilih</div></div></div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4"><section class="chart-card">
            <h2>Laporan per kategori</h2><div class="chart-subtitle">Proporsi kategori laporan warga</div>
            <div class="chart-wrap"><canvas id="categoryChart"></canvas></div>
            <div class="small text-muted mt-2 d-flex flex-wrap gap-3">
                @foreach($categoryStatistics as $item)
                    <span><i class="bi bi-square-fill me-1" style="color:{{ ['#061b49','#1f63bd','#ffe45c','#59677f'][$loop->index] }}"></i>{{ $item['label'] }} {{ $item['total'] }}</span>
                @endforeach
            </div>
        </section></div>
        <div class="col-lg-4"><section class="chart-card">
            <h2>Tren laporan warga</h2><div class="chart-subtitle">Jumlah laporan per hari</div>
            <div class="chart-wrap"><canvas id="trendChart"></canvas></div>
        </section></div>
        <div class="col-lg-4"><section class="chart-card">
            <h2>Laporan per wilayah</h2><div class="chart-subtitle">Berdasarkan kecamatan pada laporan</div>
            @if($districtStatistics->isNotEmpty())
                @php($maxDistrict = max(1, (int) $districtStatistics->max('total')))
                <div class="district-list">
                    @foreach($districtStatistics as $district)
                        <div class="district-row"><span>{{ $district->kecamatan }}</span><div class="district-track"><div class="district-fill" style="width:{{ ($district->total / $maxDistrict) * 100 }}%"></div></div><span class="district-count">{{ $district->total }}</span></div>
                    @endforeach
                </div>
            @else
                <div class="empty-chart">Belum ada data wilayah untuk filter ini.</div>
            @endif
        </section></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6"><section class="chart-card">
            <h2>Perbandingan laporan per kategori</h2><div class="chart-subtitle">Jumlah laporan pada periode terpilih</div>
            @php($maxCategory = max(1, (int) $categoryStatistics->max('total')))
            <div class="category-rows">
                @foreach($categoryStatistics as $item)
                    <div class="category-row"><span>{{ $item['label'] }}</span><div class="category-track"><div class="category-fill {{ $loop->even ? 'alt' : '' }}" style="width:{{ ($item['total'] / $maxCategory) * 100 }}%"></div></div><span class="category-count">{{ $item['total'] }}</span></div>
                @endforeach
            </div>
        </section></div>
        <div class="col-lg-6"><section class="chart-card">
            <h2>Wilayah dengan laporan terbanyak</h2><div class="chart-subtitle">Kecamatan dengan jumlah laporan tertinggi</div>
            @if($districtStatistics->isNotEmpty())
                <div class="table-responsive mt-3"><table class="table table-borderless align-middle mb-0"><thead><tr class="text-muted small"><th>Kecamatan</th><th class="text-end">Jumlah laporan</th></tr></thead><tbody>
                    @foreach($districtStatistics->take(5) as $district)
                        <tr><td>{{ $district->kecamatan }}</td><td class="text-end fw-semibold">{{ $district->total }}</td></tr>
                    @endforeach
                </tbody></table></div>
            @else
                <div class="empty-chart">Belum ada data kecamatan pada periode ini.</div>
            @endif
            <div class="stats-note">Jumlah laporan menunjukkan aktivitas pelaporan warga, bukan peringkat tingkat keamanan suatu wilayah.</div>
        </section></div>
    </div>

    <p class="stats-note mb-0">Periode: {{ $startDate->translatedFormat('d F Y') }} – {{ $endDate->translatedFormat('d F Y') }}. Statistik merupakan data agregat laporan warga. Jumlah laporan tidak membuktikan bahwa suatu wilayah aman atau tidak aman. Identitas pelapor tidak ditampilkan.</p>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const categoryLabels = @json($categoryStatistics->pluck('label')->values());
    const categoryValues = @json($categoryStatistics->pluck('total')->values());
    const trendLabels = @json($trendStatistics->pluck('label')->values());
    const trendValues = @json($trendStatistics->pluck('total')->values());

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: { labels: categoryLabels, datasets: [{ data: categoryValues, backgroundColor: ['#061b49', '#1f63bd', '#ffe45c', '#59677f'], borderWidth: 0, hoverOffset: 5 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: { labels: trendLabels, datasets: [{ label: 'Jumlah laporan', data: trendValues, borderColor: '#1f63bd', backgroundColor: 'rgba(31,99,189,.08)', fill: true, tension: .28, pointRadius: 3, pointBackgroundColor: '#1f63bd' }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });

    document.getElementById('customPeriodButton').addEventListener('click', function () {
        document.getElementById('customDateFields').classList.remove('d-none');
        document.getElementById('start_date').focus();
    });
</script>
@endpush
