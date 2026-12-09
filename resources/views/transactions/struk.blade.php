@extends('layouts.app')
@section('title', 'Struk Transaksi ' . $transaction->no_invoice)

@push('styles')
<style>
    .receipt-box {
        max-width: 380px;
        margin: 0 auto;
        background: #fff;
        padding: 24px;
        border-radius: 12px;
        border: 1px dashed #cbd5e1;
        font-family: 'Courier New', Courier, monospace;
        font-size: 13px;
    }
    .receipt-divider {
        border-top: 1px dashed #94a3b8;
        margin: 10px 0;
    }
    @media print {
        body { background: #fff !important; }
        .receipt-box { border: none !important; max-width: 100%; padding: 0; }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-center gap-2 mb-4 no-print flex-wrap">
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer-fill me-1"></i>Cetak Struk
    </button>
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
        <a href="{{ route('transactions.create') }}" class="btn btn-success">
            <i class="bi bi-cart-plus-fill me-1"></i>Transaksi Baru?
        </a>
    @endif
    <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Detail Transaksi
    </a>
</div>

<div class="receipt-box shadow-sm">
    <div class="text-center mb-2">
        <h5 class="fw-bold mb-0">TITIKJUAL POS</h5>
        <div class="small text-muted">Struk Pembelian Resmi</div>
    </div>

    <div class="receipt-divider"></div>

    <div class="d-flex justify-content-between">
        <span>No. Inv</span>
        <span class="fw-bold">{{ $transaction->no_invoice }}</span>
    </div>
    <div class="d-flex justify-content-between">
        <span>Tanggal</span>
        <span>{{ $transaction->tanggal->format('d/m/Y H:i') }}</span>
    </div>
    <div class="d-flex justify-content-between">
        <span>Kasir</span>
        <span>{{ $transaction->user->nama ?? '-' }}</span>
    </div>
    <div class="d-flex justify-content-between">
        <span>Pelanggan</span>
        <span>{{ $transaction->customer->nama ?? 'Umum' }}</span>
    </div>

    <div class="receipt-divider"></div>

    @foreach($transaction->items as $item)
    <div class="mb-2">
        <div class="fw-bold">{{ $item->product->nama ?? 'Produk' }}</div>
        <div class="d-flex justify-content-between">
            <span>{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="receipt-divider"></div>

    <div class="d-flex justify-content-between">
        <span>Subtotal</span>
        <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
    </div>
    @if($transaction->diskon > 0)
    <div class="d-flex justify-content-between">
        <span>Diskon</span>
        <span>- Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</span>
    </div>
    @endif
    <div class="d-flex justify-content-between fw-bold fs-6 mt-1">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>

    @if($transaction->payment)
    <div class="receipt-divider"></div>
    <div class="d-flex justify-content-between">
        <span>Bayar ({{ strtoupper($transaction->payment->metode) }})</span>
        <span>Rp {{ number_format($transaction->payment->jumlah_bayar, 0, ',', '.') }}</span>
    </div>
    <div class="d-flex justify-content-between fw-bold">
        <span>Kembalian</span>
        <span>Rp {{ number_format($transaction->payment->kembalian, 0, ',', '.') }}</span>
    </div>
    @endif

    <div class="receipt-divider"></div>
    <div class="text-center small mt-2">
        Terima kasih telah berbelanja!<br>
        Barang yang sudah dibeli tidak dapat ditukar.
    </div>
</div>
@endsection
