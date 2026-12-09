@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 no-print">
    <div>
        <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-bar-graph-fill me-2 text-primary"></i>Laporan Penjualan</h5>
        <small class="text-muted">Filter laporan penjualan berdasarkan periode tanggal</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-dark">
        <i class="bi bi-printer me-1"></i>Cetak Laporan
    </button>
</div>

{{-- Filter Periode (Sesuai Flowchart Pemilik) --}}
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.sales') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-6 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel-fill me-1"></i>Tampilkan Laporan
                </button>
                <a href="{{ route('reports.sales', ['start_date' => now()->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary">
                    Hari Ini
                </a>
                <a href="{{ route('reports.sales', ['start_date' => now()->startOfWeek()->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary">
                    Minggu Ini
                </a>
                <a href="{{ route('reports.sales', ['start_date' => now()->startOfMonth()->toDateString(), 'end_date' => now()->toDateString()]) }}" class="btn btn-outline-secondary">
                    Bulan Ini
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Header Cetak --}}
<div class="mb-3 d-none d-print-block text-center">
    <h4 class="fw-bold mb-0">LAPORAN PENJUALAN TITIKJUAL POS</h4>
    <p class="text-muted">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
</div>

{{-- Ringkasan KPI Periode --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total Omzet</div>
                <div class="fs-5 fw-bold text-success mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Jumlah Transaksi</div>
                <div class="fs-5 fw-bold text-primary mt-1">{{ $totalTransaksi }} transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Rata-rata / Transaksi</div>
                <div class="fs-5 fw-bold text-info mt-1">Rp {{ number_format($rataRata, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold">Total Diskon Diberikan</div>
                <div class="fs-5 fw-bold text-danger mt-1">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Produk Terlaris --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2 text-warning"></i>5 Produk Terlaris</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-end">Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->product->nama ?? '(Produk Dihapus)' }}</td>
                            <td class="text-center"><span class="badge bg-primary">{{ $item->total_qty }} pcs</span></td>
                            <td class="text-end fw-semibold">Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada penjualan di periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Metode Pembayaran --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card-fill me-2 text-info"></i>Ringkasan Metode Pembayaran</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Metode</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentSummary as $pay)
                        <tr>
                            <td><span class="badge bg-secondary">{{ strtoupper($pay->metode) }}</span></td>
                            <td class="text-center">{{ $pay->jumlah }}x</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($pay->total, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Rincian Transaksi --}}
<div class="card">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-list-ul me-2 text-primary"></i>Rincian Transaksi Periode Ini</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Diskon</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Metode</th>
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
                        <td class="text-end">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ strtoupper($trx->payment->metode ?? '-') }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">Tidak ada transaksi pada periode yang dipilih.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white no-print">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
