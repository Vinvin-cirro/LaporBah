@extends('layouts.superadmin')
@section('title','Dashboard Superadmin')
@section('breadcrumb','Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div><h3 class="fw-bold mb-1">Dashboard Superadmin</h3><p class="text-muted mb-0">Pusat kendali dan pemantauan aplikasi LAPOR BAH!.</p></div>
    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</span>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="row g-3 mb-4">
    @foreach([
        ['Total Akun',$statistics['total_users'],'bi-people','#e8efff','#2457bd'],
        ['Total Laporan',$statistics['total_reports'],'bi-file-earmark-text','#e9f5ff','#1477ad'],
        ['Menunggu Verifikasi',$statistics['pending_reports'],'bi-hourglass-split','#fff5dc','#b77908'],
        ['Sedang Ditangani',$statistics['investigating_reports'],'bi-shield-check','#e8f7f3','#16856d'],
    ] as $item)
    <div class="col-12 col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body d-flex justify-content-between align-items-center">
        <div><div class="text-muted small mb-2">{{ $item[0] }}</div><h3 class="fw-bold mb-0">{{ number_format($item[1]) }}</h3></div>
        <div class="stat-icon" style="background:{{ $item[3] }};color:{{ $item[4] }}"><i class="bi {{ $item[2] }}"></i></div>
    </div></div></div>
    @endforeach
</div>
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7"><div class="card h-100"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="fw-bold mb-1">Komposisi Akun</h5><p class="text-muted small mb-0">Jumlah akun berdasarkan peran</p></div><a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-primary">Kelola akun</a></div>
        @foreach([['Warga','citizens','#2563eb'],['Petugas','officers','#0d9488'],['Governance','governance','#d97706'],['Superadmin','superadmins','#64748b']] as $role)
            @php($count=$statistics[$role[1]])
            <div class="mb-3"><div class="d-flex justify-content-between small mb-1"><span>{{ $role[0] }}</span><strong>{{ number_format($count) }}</strong></div><div class="progress" style="height:9px"><div class="progress-bar" style="width:{{ $statistics['total_users'] ? $count/$statistics['total_users']*100 : 0 }}%;background:{{ $role[2] }}"></div></div></div>
        @endforeach
    </div></div></div>
    <div class="col-12 col-lg-5"><div class="card h-100"><div class="card-body"><h5 class="fw-bold mb-3">Ringkasan Operasional</h5>
        @foreach([['Petugas terdaftar',$statistics['officers'],'bi-person-badge'],['Penugasan aktif',$statistics['active_assignments'],'bi-clipboard-check'],['Area terdata',$statistics['areas'],'bi-geo-alt'],['Laporan selesai',$statistics['resolved_reports'],'bi-check-circle']] as $item)
        <div class="d-flex justify-content-between align-items-center border-bottom py-3"><span class="text-muted"><i class="bi {{ $item[2] }} me-2"></i>{{ $item[0] }}</span><strong>{{ number_format($item[1]) }}</strong></div>
        @endforeach
    </div></div></div>
</div>
<div class="row g-3">
    <div class="col-12 col-xl-7"><div class="card"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="fw-bold mb-1">Laporan Terbaru</h5><p class="text-muted small mb-0">Aktivitas laporan yang masuk</p></div><a href="{{ route('governance.reports.index') }}" class="btn btn-sm btn-outline-primary">Semua laporan</a></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
        @forelse($recentReports as $report)<tr><td class="fw-semibold">{{ $report->tracking_code ?? '#'.$report->id }}</td><td>{{ $report->category_label ?? $report->category }}</td><td><span class="badge text-bg-light">{{ ucfirst($report->status) }}</span></td><td class="small text-muted">{{ $report->created_at?->format('d/m/Y') }}</td></tr>
        @empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada laporan.</td></tr>@endforelse
        </tbody></table></div>
    </div></div></div>
    <div class="col-12 col-xl-5"><div class="card"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="fw-bold mb-1">Akun Terbaru</h5><p class="text-muted small mb-0">Pendaftaran akun terakhir</p></div><a href="{{ route('superadmin.users') }}" class="btn btn-sm btn-outline-primary">Lihat akun</a></div>
        @forelse($recentUsers as $user)<div class="d-flex align-items-center justify-content-between border-bottom py-2"><div><div class="fw-semibold">{{ $user->name }}</div><small class="text-muted">{{ $user->email }}</small></div><span class="badge text-bg-light">{{ ucfirst($user->role) }}</span></div>@empty<p class="text-muted">Belum ada akun.</p>@endforelse
    </div></div></div>
</div>
<div class="alert alert-light border mt-4 small mb-0"><i class="bi bi-info-circle me-2"></i>Data pada dashboard merupakan ringkasan aktivitas aplikasi. Jumlah laporan bukan angka kriminalitas terkonfirmasi.</div>
@endsection
