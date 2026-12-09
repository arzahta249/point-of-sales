@extends('layouts.app')
@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Riwayat Transaksi</h5>
        <small class="text-muted">Daftar transaksi penjualan yang tercatat dalam sistem</small>
    </div>
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
        <a href="{{ route('transactions.create') }}" class="btn btn-success">
            <i class="bi bi-cart-plus-fill me-1"></i> Transaksi Baru
        </a>
    @endif
</div>

{{-- Filter Dinamis --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari No. Invoice</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="INV-...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Metode Bayar</label>
                <select name="metode" class="form-select">
                    <option value="">Semua Metode</option>
                    <option value="tunai" {{ ($metode ?? '') === 'tunai' ? 'selected' : '' }}>Tunai</option>
                    <option value="transfer" {{ ($metode ?? '') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="qris" {{ ($metode ?? '') === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
                @if($search || $tanggal || $metode)
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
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
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Metode</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td>
                            <a href="{{ route('transactions.show', $trx) }}" class="fw-bold text-decoration-none">
                                {{ $trx->no_invoice }}
                            </a>
                        </td>
                        <td class="small">{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
                        <td>{{ $trx->user->nama ?? '-' }}</td>
                        <td>{{ $trx->customer->nama ?? 'Pelanggan Umum' }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($trx->payment)
                                <span class="badge bg-secondary">{{ strtoupper($trx->payment->metode) }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-{{ $trx->status === 'lunas' ? 'success' : 'warning' }}">
                                {{ ucfirst($trx->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('transactions.show', $trx) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('transactions.struk', $trx) }}" class="btn btn-sm btn-outline-secondary" title="Cetak Struk">
                                <i class="bi bi-printer"></i>
                            </a>
                            @if(auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('transactions.destroy', $trx) }}" class="d-inline"
                                  onsubmit="return confirm('Batalkan transaksi {{ $trx->no_invoice }}? Stok akan dikembalikan.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>Belum ada transaksi yang sesuai.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
