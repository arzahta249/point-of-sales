@extends('layouts.app')
@section('title', 'Data Pelanggan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-vcard-fill me-2 text-primary"></i>Kelola Data Pelanggan</h5>
        <small class="text-muted">Tambah, cari, ubah, dan hapus data pelanggan</small>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
        </a>
    @endif
</div>

{{-- Pencarian Nama atau No HP (Sesuai Flowchart 4) --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('customers.index') }}" class="row g-2 align-items-center">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control"
                           placeholder="Masukkan Nama atau No. HP pelanggan...">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Cari Pelanggan</button>
                @if(!empty($search))
                    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60">#</th>
                        <th>Nama Pelanggan</th>
                        <th>No. HP</th>
                        <th class="text-center">Total Transaksi</th>
                        @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                            <th class="text-center" width="160">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $cust)
                    <tr>
                        <td>{{ $customers->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $cust->nama }}</td>
                        <td>{!! $cust->no_hp ? e($cust->no_hp) : '<span class="text-muted">-</span>' !!}</td>
                        <td class="text-center">
                            <span class="badge bg-info bg-opacity-75">{{ $cust->transactions_count }} transaksi</span>
                        </td>
                        @if(in_array(auth()->user()->role, ['admin', 'kasir']))
                        <td class="text-center">
                            <a href="{{ route('customers.edit', $cust) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('customers.destroy', $cust) }}" class="d-inline"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan {{ $cust->nama }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="bi bi-person-x fs-2 d-block mb-2"></i>Data pelanggan tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($customers->hasPages())
    <div class="card-footer bg-white">
        {{ $customers->links() }}
    </div>
    @endif
</div>
@endsection
