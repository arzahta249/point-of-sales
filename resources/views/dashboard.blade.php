@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
    .stat-card {
        border: 0;
        border-radius: 16px;
        padding: 1.25rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }
    .stat-blue   { background: linear-gradient(135deg, #eef5ff 0%, #e0edff 100%); }
    .stat-green  { background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); }
    .stat-purple { background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); }
    .stat-orange { background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #fff;
        flex-shrink: 0;
    }
    .chart-toggle .btn {
        font-size: 0.78rem;
        padding: 0.3rem 0.85rem;
        border-radius: 8px;
    }
    .donut-wrapper {
        position: relative;
        width: 155px;
        height: 155px;
        margin: 0 auto;
    }
    .donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }
    .method-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.3rem 0.65rem;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')
@php
    $rawRole = auth()->user()->role;
    $role = $rawRole === 'sales' ? 'kasir' : $rawRole;
@endphp

{{-- Header Dashboard + Filter Periode Dinamis --}}
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1 text-dark">Dashboard</h3>
        <p class="text-muted small mb-0">
            @if($role === 'kasir')
                Ringkasan penjualan dan transaksi Anda sebagai Sales
            @else
                Ringkasan penjualan dan aktivitas toko Anda
            @endif
        </p>
    </div>

    <div class="d-flex align-items-center gap-2">
        <form method="GET" action="{{ route('dashboard') }}" id="periodForm">
            <div class="input-group input-group-sm shadow-sm" style="border-radius: 10px; overflow: hidden;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-calendar3"></i></span>
                <select name="period" class="form-select border-start-0 fw-semibold bg-white" onchange="document.getElementById('periodForm').submit()">
                    <option value="1"  {{ $period === 1  ? 'selected' : '' }}>Hari Ini</option>
                    <option value="7"  {{ $period === 7  ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="30" {{ $period === 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                </select>
            </div>
        </form>
        @if(in_array($role, ['admin', 'kasir']))
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm px-3 py-2 shadow-sm">
                <i class="bi bi-cart-plus-fill me-1"></i>Transaksi Baru
            </a>
        @endif
    </div>
</div>

{{-- Peringatan Persetujuan Sales (Khusus Admin) --}}
@if($role === 'admin' && $pendingSales > 0)
<div class="alert alert-info border-0 shadow-sm d-flex justify-content-between align-items-center mb-3">
    <div class="small">
        <i class="bi bi-person-check-fill me-2"></i>
        Terdapat <strong>{{ $pendingSales }} akun Sales baru</strong> yang menunggu persetujuan Anda.
    </div>
    <a href="{{ route('users.index', ['status' => 'pending']) }}" class="btn btn-info text-white btn-sm fw-bold">Tinjau</a>
</div>
@endif

{{-- Peringatan Stok Menipis (Sesuai Flowchart Pemilik & Admin) --}}
@if(in_array($role, ['admin', 'pemilik']) && $stokMenipis->count() > 0)
<div class="alert alert-warning border-0 shadow-sm d-flex justify-content-between align-items-center mb-4">
    <div class="small">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Peringatan Stok:</strong> Terdapat <strong>{{ $stokMenipis->count() }} produk</strong> dengan stok di bawah batas minimum.
    </div>
    <a href="{{ route('stock.index', ['status' => 'menipis']) }}" class="btn btn-warning btn-sm fw-bold">Cek Stok</a>
</div>
@endif

{{-- 4 KPI CARDS (Sesuai Referensi RetailPro) --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-blue h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #3b82f6;">
                    <i class="bi bi-cart-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small fw-medium">Total Penjualan</div>
                    <div class="fs-5 fw-bold text-dark">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                    <div class="small fw-semibold {{ $growthPenjualan >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="bi bi-arrow-{{ $growthPenjualan >= 0 ? 'up' : 'down' }}"></i>
                        {{ $growthPenjualan >= 0 ? '+' : '' }}{{ $growthPenjualan }}%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-green h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #10b981;">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small fw-medium">Jumlah Transaksi</div>
                    <div class="fs-5 fw-bold text-dark">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div>
                    <div class="small fw-semibold {{ $growthTransaksi >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="bi bi-arrow-{{ $growthTransaksi >= 0 ? 'up' : 'down' }}"></i>
                        {{ $growthTransaksi >= 0 ? '+' : '' }}{{ $growthTransaksi }}%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #8b5cf6;">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small fw-medium">Produk Terjual</div>
                    <div class="fs-5 fw-bold text-dark">{{ number_format($produkTerjual, 0, ',', '.') }}</div>
                    <div class="small fw-semibold {{ $growthProduk >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="bi bi-arrow-{{ $growthProduk >= 0 ? 'up' : 'down' }}"></i>
                        {{ $growthProduk >= 0 ? '+' : '' }}{{ $growthProduk }}%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-orange h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: #f97316;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="text-muted small fw-medium">Pelanggan Terdaftar</div>
                    <div class="fs-5 fw-bold text-dark">{{ number_format($totalPelanggan, 0, ',', '.') }}</div>
                    <a href="{{ route('customers.index') }}" class="small fw-semibold text-warning-emphasis text-decoration-none">
                        Kelola Pelanggan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- BARIS TENGAH: Grafik Penjualan & Kategori Terlaris --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up me-2 text-primary"></i>Grafik Penjualan</h6>
                <div class="btn-group chart-toggle bg-light p-1 rounded-3" role="group">
                    <button type="button" class="btn btn-primary" id="btnOmset" onclick="switchChart('omset')">Omset</button>
                    <button type="button" class="btn btn-light text-muted" id="btnTransaksi" onclick="switchChart('transaksi')">Transaksi</button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="salesLineChart" height="110"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Kategori Terlaris</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                @if($topCategories->count() > 0)
                    <div class="row align-items-center g-3">
                        <div class="col-sm-6">
                            <div class="donut-wrapper">
                                <canvas id="categoryDonutChart"></canvas>
                                <div class="donut-center">
                                    <span class="fs-4 fw-bold text-dark">{{ $topCategories->first()['persen'] }}%</span>
                                    <span class="text-muted" style="font-size: .72rem;">{{ $topCategories->first()['nama'] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            @foreach($topCategories as $cat)
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <span class="d-flex align-items-center gap-2 text-truncate">
                                    <span class="rounded-circle flex-shrink-0" style="width:9px;height:9px;background:{{ $cat['color'] }};"></span>
                                    <span class="text-truncate">{{ $cat['nama'] }}</span>
                                </span>
                                <span class="fw-bold ms-2">{{ $cat['persen'] }}%</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="text-center text-muted py-4 small">
                        <i class="bi bi-pie-chart fs-2 d-block mb-2 opacity-50"></i>
                        Belum ada data penjualan kategori pada periode ini.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- BARIS BAWAH: Produk Terlaris & Transaksi Terbaru --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-trophy-fill me-2 text-warning"></i>Produk Terlaris</h6>
                <a href="{{ route('products.index') }}" class="small fw-semibold text-decoration-none">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                @forelse($topProducts as $idx => $prod)
                <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'mb-3 pb-2 border-bottom border-light' : '' }}">
                    <span class="badge bg-light text-muted border rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:28px;height:28px;">
                        {{ $idx + 1 }}
                    </span>
                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 40px; height: 40px;">
                        @if(!empty($prod['foto']))
                            <img src="{{ asset('storage/' . $prod['foto']) }}" alt="{{ $prod['nama'] }}" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <i class="bi bi-box-seam text-muted"></i>
                        @endif
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark">{{ $prod['nama'] }}</span>
                            <span class="text-muted" style="font-size:.75rem;">Terjual {{ $prod['qty'] }} pcs</span>
                        </div>
                        <div class="progress" style="height: 7px; border-radius: 99px; background: #e2e8f0;">
                            <div class="progress-bar bg-primary" style="width: {{ $prod['persen'] }}%; border-radius: 99px;"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">
                    Belum ada produk terjual pada periode ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-file-earmark-text-fill me-2 text-primary"></i>Transaksi Terbaru</h6>
                <a href="{{ route('transactions.index') }}" class="small fw-semibold text-decoration-none">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No. Transaksi</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center pe-3">Metode</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiTerbaru as $trx)
                            @php
                                $metode = strtolower($trx->payment->metode ?? 'tunai');
                                $mStyle = match($metode) {
                                    'qris'     => 'background:#eef2ff;color:#4f46e5;',
                                    'tunai'    => 'background:#ecfdf5;color:#059669;',
                                    'transfer' => 'background:#f5f3ff;color:#7c3aed;',
                                    default    => 'background:#f1f5f9;color:#475569;',
                                };
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('transactions.show', $trx) }}" class="fw-bold text-dark text-decoration-none small">
                                        {{ $trx->no_invoice }}
                                    </a>
                                </td>
                                <td class="small text-muted">{{ $trx->tanggal->format('d M Y, H:i') }}</td>
                                <td class="text-end fw-bold small">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                <td class="text-center pe-3">
                                    <span class="method-badge" style="{{ $mStyle }}">
                                        {{ strtoupper($metode) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4 small">Belum ada transaksi tercatat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const labels    = @json($chartLabels);
const omsetData = @json($chartOmset);
const trxData   = @json($chartTransaksi);

const lineCtx = document.getElementById('salesLineChart');
let salesChart = null;

if (lineCtx) {
    const ctx2d = lineCtx.getContext('2d');
    const gradient = ctx2d.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

    salesChart = new Chart(lineCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Omset (Rp)',
                data: omsetData,
                borderColor: '#2563eb',
                backgroundColor: gradient,
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: (ctx) => currentMode === 'omset'
                            ? 'Rp ' + Number(ctx.raw).toLocaleString('id-ID')
                            : ctx.raw + ' Transaksi'
                    }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: (v) => currentMode === 'omset'
                            ? 'Rp ' + Number(v).toLocaleString('id-ID')
                            : v
                    }
                }
            }
        }
    });
}

let currentMode = 'omset';
function switchChart(mode) {
    currentMode = mode;
    const btnO = document.getElementById('btnOmset');
    const btnT = document.getElementById('btnTransaksi');

    if (mode === 'omset') {
        btnO.className = 'btn btn-primary';
        btnT.className = 'btn btn-light text-muted';
        salesChart.data.datasets[0].data = omsetData;
        salesChart.data.datasets[0].label = 'Omset (Rp)';
    } else {
        btnT.className = 'btn btn-primary';
        btnO.className = 'btn btn-light text-muted';
        salesChart.data.datasets[0].data = trxData;
        salesChart.data.datasets[0].label = 'Jumlah Transaksi';
    }
    salesChart.update();
}

@if($topCategories->count() > 0)
const donutCtx = document.getElementById('categoryDonutChart');
if (donutCtx) {
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: @json($topCategories->pluck('nama')),
            datasets: [{
                data: @json($topCategories->pluck('qty')),
                backgroundColor: @json($topCategories->pluck('color')),
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            cutout: '72%',
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
}
@endif
</script>
@endpush
