@extends('layouts.app')
@section('title', auth()->user()->role === 'pemilik' ? 'Pengguna & Aktivitas Admin' : 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-people-fill me-2 text-primary"></i>
            {{ auth()->user()->role === 'pemilik' ? 'Data Pengguna & Monitor Aktivitas (Admin, Sales, Pelanggan)' : 'Kelola Pengguna & Persetujuan Sales' }}
        </h5>
        <small class="text-muted">Daftar akun pengguna sistem beserta status persetujuan dan aktivitasnya</small>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
        </a>
    @endif
</div>

{{-- PANEL PERSETUJUAN AKUN SALES (Khusus Admin & Monitor Pemilik) --}}
@if($pendingUsers->count() > 0)
<div class="card border-warning mb-4">
    <div class="card-header bg-warning bg-opacity-10 py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-warning-emphasis">
            <i class="bi bi-hourglass-split me-2"></i>Menunggu Persetujuan Admin ({{ $pendingUsers->count() }} akun)
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role Diajukan</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="text-end">Keputusan Admin</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingUsers as $pUser)
                    <tr>
                        <td class="fw-semibold">{{ $pUser->nama }}</td>
                        <td><code>{{ $pUser->username }}</code></td>
                        <td><span class="badge bg-primary">SALES / KASIR</span></td>
                        @if(auth()->user()->role === 'admin')
                        <td class="text-end">
                            <form method="POST" action="{{ route('users.approve', $pUser) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success fw-semibold">
                                    <i class="bi bi-check-lg me-1"></i>Setujui
                                </button>
                            </form>
                            <form method="POST" action="{{ route('users.reject', $pUser) }}" class="d-inline"
                                  onsubmit="return confirm('Tolak pendaftaran akun {{ $pUser->nama }}?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-x-lg me-1"></i>Tolak
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Filter Dinamis --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Nama / Username</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Cari pengguna...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Filter Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ ($role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ ($role ?? '') === 'kasir' ? 'selected' : '' }}>Sales / Kasir</option>
                    <option value="pemilik" {{ ($role ?? '') === 'pemilik' ? 'selected' : '' }}>Pemilik</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Filter Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ ($status ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="ditolak" {{ ($status ?? '') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
                @if($search || $role || $status)
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Daftar Semua Pengguna</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th class="text-center">Role</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aktivitas</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="text-center" width="120">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $usr)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $usr->nama }}</td>
                                <td><code>{{ $usr->username }}</code></td>
                                <td class="text-center">
                                    @php
                                        $colors = ['admin' => 'danger', 'kasir' => 'primary', 'pemilik' => 'warning', 'pelanggan' => 'info'];
                                    @endphp
                                    <span class="badge bg-{{ $colors[$usr->role] ?? 'secondary' }} {{ $usr->role === 'pemilik' ? 'text-dark' : '' }}">
                                        {{ strtoupper($usr->role === 'kasir' ? 'SALES / KASIR' : $usr->role) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @php $st = $usr->status ?? 'aktif'; @endphp
                                    <span class="badge bg-{{ $st === 'aktif' ? 'success' : ($st === 'pending' ? 'warning text-dark' : 'danger') }}">
                                        {{ ucfirst($st) }}
                                    </span>
                                </td>
                                <td class="text-center small text-muted">
                                    {{ $usr->transactions_count }} trx • {{ $usr->stock_logs_count }} log
                                </td>
                                @if(auth()->user()->role === 'admin')
                                <td class="text-center">
                                    <a href="{{ route('users.edit', $usr) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if($usr->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $usr) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus pengguna {{ $usr->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">Pengguna tidak ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Monitor Aktivitas Admin / Stok --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-activity me-2 text-info"></i>Monitor Aktivitas Terbaru</h6>
            </div>
            <div class="card-body p-0">
                @forelse($recentActivities as $act)
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small fw-semibold">{{ $act->user->nama ?? '-' }}</div>
                        <div class="text-muted" style="font-size:.73rem">
                            {{ ucfirst($act->tipe) }} stok: <strong>{{ $act->product->nama ?? '-' }}</strong>
                        </div>
                        <div class="text-muted" style="font-size:.7rem">{{ \Carbon\Carbon::parse($act->tanggal)->format('d/m/Y H:i') }}</div>
                    </div>
                    <span class="badge bg-{{ $act->tipe === 'masuk' ? 'success' : ($act->tipe === 'keluar' ? 'danger' : 'info') }}">
                        {{ $act->qty }}
                    </span>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada aktivitas tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
