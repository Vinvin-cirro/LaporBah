@extends('layouts.superadmin')
@section('title','Pengaturan Sistem')
@section('breadcrumb','Pengaturan Sistem')
@section('content')
<div class="mb-4"><h3 class="fw-bold mb-1">Pengaturan Sistem</h3><p class="text-muted mb-0">Atur identitas dan informasi umum yang ditampilkan aplikasi.</p></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="row g-3">
<div class="col-12 col-xl-8"><div class="card"><div class="card-body p-4">
<h5 class="fw-bold mb-1">Identitas Aplikasi</h5><p class="text-muted small mb-4">Pengaturan ini disimpan pada database dan dapat diperbarui kapan saja.</p>
<form method="POST" action="{{ route('superadmin.settings.update') }}">@csrf @method('PUT')
<div class="mb-3"><label class="form-label fw-semibold">Nama aplikasi</label><input name="app_name" class="form-control" maxlength="80" required value="{{ old('app_name',$settings['app_name'] ?? 'LaporBah!') }}"></div>
<div class="mb-3"><label class="form-label fw-semibold">Tagline</label><input name="tagline" class="form-control" maxlength="160" value="{{ old('tagline',$settings['tagline'] ?? 'Untuk warga Medan') }}"></div>
<div class="mb-3"><label class="form-label fw-semibold">Nama wilayah / kota</label><input name="city_name" class="form-control" maxlength="100" required value="{{ old('city_name',$settings['city_name'] ?? 'Kota Medan') }}"></div>
<div class="mb-4"><label class="form-label fw-semibold">Pengumuman publik</label><textarea name="public_notice" class="form-control" rows="3" maxlength="500" placeholder="Opsional: informasi yang ingin disampaikan kepada pengguna">{{ old('public_notice',$settings['public_notice'] ?? '') }}</textarea><div class="form-text">Disimpan sebagai teks pengumuman. Penayangan pada halaman publik dapat dihubungkan pada tahap berikutnya.</div></div>
<button class="btn btn-primary px-4"><i class="bi bi-save me-1"></i>Simpan Pengaturan</button>
</form>
</div></div></div>
<div class="col-12 col-xl-4"><div class="card"><div class="card-body">
<h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2"></i>Kontrol Administrator</h6>
<p class="text-muted small">Halaman ini hanya dapat diakses oleh akun dengan role superadmin.</p>
<hr><div class="small text-muted mb-1">Akses saat ini</div><div class="fw-semibold">{{ auth()->user()->email }}</div><span class="badge text-bg-dark mt-2">Superadmin</span>
<hr><div class="small text-muted">Pengaturan teknis server, kredensial database, dan konfigurasi keamanan tidak diubah dari halaman ini.</div>
</div></div></div>
</div>
@endsection
