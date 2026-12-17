@extends('layouts.superadmin')
@section('title','Manajemen Akun')
@section('breadcrumb','Manajemen Akun')
@section('content')
<div class="mb-4"><h3 class="fw-bold mb-1">Manajemen Akun</h3><p class="text-muted mb-0">Lihat akun terdaftar dan atur peran pengguna LAPOR BAH!.</p></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="row g-3 mb-4">
@foreach([['Semua Akun',$counts->sum()],['Warga',$counts['citizen']??0],['Petugas',$counts['officer']??0],['Governance',$counts['governance']??0],['Superadmin',$counts['superadmin']??0]] as $card)
<div class="col-6 col-md"><div class="card"><div class="card-body py-3"><div class="small text-muted">{{ $card[0] }}</div><div class="fs-4 fw-bold">{{ number_format($card[1]) }}</div></div></div></div>
@endforeach
</div>
<div class="card"><div class="card-body">
<form method="GET" class="row g-2 mb-3">
<div class="col-12 col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email..."></div>
<div class="col-8 col-md-3"><select name="role" class="form-select"><option value="">Semua peran</option>@foreach(['citizen'=>'Warga','officer'=>'Petugas','governance'=>'Governance','superadmin'=>'Superadmin'] as $key=>$label)<option value="{{ $key }}" @selected(request('role')===$key)>{{ $label }}</option>@endforeach</select></div>
<div class="col-4 col-md-3 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a href="{{ route('superadmin.users') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="table-responsive"><table class="table align-middle">
<thead class="table-light"><tr><th>Pengguna</th><th>Wilayah</th><th>Peran</th><th>Bergabung</th><th class="text-end">Tindakan</th></tr></thead><tbody>
@forelse($users as $user)
<tr><td><div class="fw-semibold">{{ $user->name }}</div><small class="text-muted">{{ $user->email }}</small></td><td>{{ $user->kecamatan ?: '—' }}</td>
<td>
@if($user->id === auth()->id())<span class="badge text-bg-dark">Superadmin (Anda)</span>
@else
<form method="POST" action="{{ route('superadmin.users.role',$user) }}" class="d-flex gap-2">@csrf @method('PATCH')
<select name="role" class="form-select form-select-sm" style="min-width:135px">@foreach(['citizen'=>'Warga','officer'=>'Petugas','governance'=>'Governance','superadmin'=>'Superadmin'] as $key=>$label)<option value="{{ $key }}" @selected($user->role===$key)>{{ $label }}</option>@endforeach</select><button class="btn btn-sm btn-outline-primary">Simpan</button>
</form>
@endif
</td><td class="small text-muted">{{ $user->created_at?->format('d/m/Y') }}</td>
<td class="text-end">@if($user->id !== auth()->id() && !$user->reports()->exists())<form method="POST" action="{{ route('superadmin.users.destroy',$user) }}" onsubmit="return confirm('Hapus akun {{ addslashes($user->name) }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>@else<span class="text-muted small">—</span>@endif</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-5">Akun tidak ditemukan.</td></tr>@endforelse
</tbody></table></div>
{{ $users->links() }}
</div></div>
<div class="alert alert-warning border-0 mt-3 small"><i class="bi bi-shield-exclamation me-2"></i>Perubahan peran langsung memengaruhi hak akses akun. Akun yang memiliki riwayat laporan tidak dapat dihapus agar riwayat pelaporan tetap terjaga.</div>
@endsection
