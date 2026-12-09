@extends('layouts.app')
@section('title', 'Transaksi Baru (POS)')

@push('styles')
<style>
    .product-card {
        cursor: pointer;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.16s ease;
        background: #fff;
        user-select: none;
    }
    .product-card:hover {
        border-color: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.12);
    }
    .product-card:active {
        transform: scale(0.98);
    }
    .category-pill {
        cursor: pointer;
        white-space: nowrap;
    }
    .cart-scroll {
        max-height: 320px;
        overflow-y: auto;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0"><i class="bi bi-cart-plus-fill me-2 text-primary"></i>Kasir / Transaksi Baru</h5>
        <small class="text-muted">Pilih produk dari katalog untuk menambahkan ke keranjang</small>
    </div>
    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-receipt me-1"></i>Riwayat Transaksi
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger border-0 shadow-sm">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Gagal memproses transaksi:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- Alert dinamis untuk stok tidak cukup / pembayaran kurang --}}
<div id="posAlert" class="alert alert-danger border-0 shadow-sm d-none" role="alert">
    <i class="bi bi-exclamation-circle-fill me-2"></i>
    <span id="posAlertText"></span>
</div>

<form method="POST" action="{{ route('transactions.store') }}" id="trxForm">
    @csrf
    <div class="row g-4">
        {{-- KIRI: Katalog Produk Dinamis --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-7">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" id="searchProduct" class="form-control border-start-0"
                                       placeholder="Cari nama produk atau SKU...">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <select id="filterCategory" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-body bg-light bg-opacity-50" style="max-height: 600px; overflow-y: auto;">
                    <div class="row g-3" id="productGrid">
                        @forelse($products as $prod)
                        <div class="col-sm-6 col-md-4 product-item"
                             data-nama="{{ strtolower($prod->nama) }}"
                             data-sku="{{ strtolower($prod->sku) }}"
                             data-category="{{ $prod->category_id }}">
                            <div class="product-card p-3 h-100 d-flex flex-column justify-content-between"
                                 onclick="addToCart({{ $prod->id }}, '{{ addslashes($prod->nama) }}', {{ $prod->harga_jual }}, {{ $prod->stok }})">
                                <div>
                                    <div class="rounded-3 bg-light border mb-2 d-flex align-items-center justify-content-center overflow-hidden" style="height: 95px;">
                                        @if(!empty($prod->foto))
                                            <img src="{{ asset('storage/' . $prod->foto) }}" alt="{{ $prod->nama }}" class="w-100 h-100" style="object-fit: cover;">
                                        @else
                                            <i class="bi bi-box-seam text-muted fs-2 opacity-50"></i>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:.68rem">
                                            {{ $prod->category->nama ?? 'Umum' }}
                                        </span>
                                        <span class="badge bg-{{ $prod->stok <= $prod->stok_minimum ? 'danger' : 'success' }}" style="font-size:.7rem">
                                            Stok: {{ $prod->stok }}
                                        </span>
                                    </div>
                                    <div class="fw-bold text-dark small mb-1">{{ $prod->nama }}</div>
                                    <div class="text-muted" style="font-size:.72rem"><code>{{ $prod->sku }}</code></div>
                                </div>
                                <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-primary">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</span>
                                    <span class="btn btn-sm btn-primary py-0 px-2"><i class="bi bi-plus"></i></span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center text-muted py-5">
                            <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
                            Belum ada produk dengan stok tersedia.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: Keranjang & Pembayaran --}}
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-basket2-fill me-2 text-primary"></i>Keranjang Belanja</h6>
                    <button type="button" class="btn btn-sm btn-outline-danger d-none" id="btnClearCart" onclick="clearCart()">
                        <i class="bi bi-trash me-1"></i>Kosongkan
                    </button>
                </div>
                <div class="card-body p-0 cart-scroll">
                    <table class="table table-sm mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th class="text-center" width="95">Qty</th>
                                <th class="text-end pe-3">Subtotal</th>
                                <th width="36"></th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr id="empty-row">
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="bi bi-cart-x fs-2 d-block mb-2 opacity-50"></i>
                                    Keranjang masih kosong.<br><small>Klik produk di sebelah kiri untuk menambahkan.</small>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Pelanggan (Opsional)</label>
                        <select name="customer_id" class="form-select form-select-sm">
                            <option value="">Pelanggan Umum</option>
                            @foreach($customers as $cust)
                                <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                    {{ $cust->nama }} {{ $cust->no_hp ? '(' . $cust->no_hp . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal</span>
                        <span id="display-subtotal" class="fw-semibold">Rp 0</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Diskon (Rp)</span>
                        <input type="number" name="diskon" id="diskon" value="{{ old('diskon', 0) }}"
                               class="form-control form-control-sm text-end" style="width:130px"
                               min="0" step="500" oninput="hitung()">
                    </div>

                    <hr class="my-2">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold fs-6">TOTAL BAYAR</span>
                        <span id="display-total" class="fw-bold fs-4 text-primary">Rp 0</span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metode" id="metodeTunai" value="tunai" {{ old('metode', 'tunai') === 'tunai' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 btn-sm py-2" for="metodeTunai">
                                    <i class="bi bi-cash d-block fs-5"></i>Tunai
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metode" id="metodeTransfer" value="transfer" {{ old('metode') === 'transfer' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 btn-sm py-2" for="metodeTransfer">
                                    <i class="bi bi-bank d-block fs-5"></i>Transfer
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="metode" id="metodeQris" value="qris" {{ old('metode') === 'qris' ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary w-100 btn-sm py-2" for="metodeQris">
                                    <i class="bi bi-qr-code-scan d-block fs-5"></i>QRIS
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Jumlah Uang Pembayaran <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar"
                                   value="{{ old('jumlah_bayar', 0) }}"
                                   class="form-control fw-bold" min="0" step="500" oninput="hitungKembalian()">
                        </div>
                        <div class="d-flex gap-1 mt-2 flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="setUangPas()">Uang Pas</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addNominal(10000)">+10rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addNominal(20000)">+20rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addNominal(50000)">+50rb</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" onclick="addNominal(100000)">+100rb</button>
                        </div>
                    </div>

                    <div id="kembalianBox" class="alert alert-light border py-2 px-3 d-flex justify-content-between align-items-center mt-3 mb-3">
                        <span class="small fw-semibold" id="label-kembalian">Kembalian</span>
                        <span id="display-kembalian" class="fw-bold fs-6">Rp 0</span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg fw-bold" id="btnSubmit" disabled>
                            <i class="bi bi-check-circle-fill me-2"></i>Simpan &amp; Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let cart = {};
let subtotal = 0;
let currentTotal = 0;

function showPosAlert(msg) {
    const box = document.getElementById('posAlert');
    document.getElementById('posAlertText').textContent = msg;
    box.classList.remove('d-none');
    setTimeout(() => box.classList.add('d-none'), 4000);
}

// Pencarian & filter kategori real-time
function filterCatalog() {
    const q = document.getElementById('searchProduct').value.toLowerCase();
    const cat = document.getElementById('filterCategory').value;
    document.querySelectorAll('.product-item').forEach(el => {
        const matchText = el.dataset.nama.includes(q) || el.dataset.sku.includes(q);
        const matchCat  = !cat || el.dataset.category === cat;
        el.style.display = (matchText && matchCat) ? '' : 'none';
    });
}
document.getElementById('searchProduct').addEventListener('input', filterCatalog);
document.getElementById('filterCategory').addEventListener('change', filterCatalog);

function addToCart(id, nama, harga, stok) {
    if (cart[id]) {
        if (cart[id].qty >= stok) {
            showPosAlert(`Stok "${nama}" tidak cukup! Maksimal tersedia: ${stok} pcs.`);
            return;
        }
        cart[id].qty++;
        document.getElementById('qty-' + id).value = cart[id].qty;
    } else {
        if (stok < 1) {
            showPosAlert(`Stok "${nama}" habis!`);
            return;
        }
        cart[id] = { nama, harga, qty: 1, stok };
        renderRow(id);
    }
    updateSubtotalRow(id);
    hitung();
}

function renderRow(id) {
    const item = cart[id];
    const emptyRow = document.getElementById('empty-row');
    if (emptyRow) emptyRow.remove();
    document.getElementById('btnClearCart').classList.remove('d-none');

    const tr = document.createElement('tr');
    tr.id = 'row-' + id;
    tr.innerHTML = `
        <td class="ps-3">
            <div class="fw-semibold small">${item.nama}</div>
            <div class="text-muted" style="font-size:.72rem">@ Rp ${item.harga.toLocaleString('id-ID')}</div>
            <input type="hidden" name="items[${id}][product_id]" value="${id}">
        </td>
        <td class="text-center">
            <input type="number" id="qty-${id}" name="items[${id}][qty]"
                   value="${item.qty}" min="1" max="${item.stok}"
                   class="form-control form-control-sm text-center"
                   onchange="updateQty(${id}, this.value)">
        </td>
        <td class="text-end pe-3 fw-semibold small" id="sub-${id}">Rp 0</td>
        <td class="text-center">
            <button type="button" class="btn btn-sm text-danger p-0" onclick="removeItem(${id})">
                <i class="bi bi-x-circle-fill"></i>
            </button>
        </td>
    `;
    document.getElementById('cart-body').appendChild(tr);
}

function updateSubtotalRow(id) {
    const item = cart[id];
    const sub = item.harga * item.qty;
    document.getElementById('sub-' + id).textContent = 'Rp ' + sub.toLocaleString('id-ID');
}

function updateQty(id, val) {
    val = parseInt(val);
    if (isNaN(val) || val < 1) val = 1;
    if (val > cart[id].stok) {
        showPosAlert(`Stok "${cart[id].nama}" tidak cukup! Maksimal: ${cart[id].stok} pcs.`);
        val = cart[id].stok;
    }
    cart[id].qty = val;
    document.getElementById('qty-' + id).value = val;
    updateSubtotalRow(id);
    hitung();
}

function removeItem(id) {
    delete cart[id];
    const row = document.getElementById('row-' + id);
    if (row) row.remove();
    if (Object.keys(cart).length === 0) {
        clearCart();
        return;
    }
    hitung();
}

function clearCart() {
    cart = {};
    document.getElementById('btnClearCart').classList.add('d-none');
    document.getElementById('cart-body').innerHTML = `
        <tr id="empty-row">
            <td colspan="4" class="text-center text-muted py-5">
                <i class="bi bi-cart-x fs-2 d-block mb-2 opacity-50"></i>
                Keranjang masih kosong.<br><small>Klik produk di sebelah kiri untuk menambahkan.</small>
            </td>
        </tr>`;
    hitung();
}

function hitung() {
    subtotal = Object.values(cart).reduce((sum, i) => sum + i.harga * i.qty, 0);
    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
    currentTotal = Math.max(0, subtotal - diskon);

    document.getElementById('display-subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('display-total').textContent = 'Rp ' + currentTotal.toLocaleString('id-ID');
    hitungKembalian();
}

function setUangPas() {
    document.getElementById('jumlah_bayar').value = currentTotal;
    hitungKembalian();
}

function addNominal(amount) {
    const input = document.getElementById('jumlah_bayar');
    input.value = (parseFloat(input.value) || 0) + amount;
    hitungKembalian();
}

function hitungKembalian() {
    const bayar = parseFloat(document.getElementById('jumlah_bayar').value) || 0;
    const selisih = bayar - currentTotal;
    const box = document.getElementById('kembalianBox');
    const label = document.getElementById('label-kembalian');
    const disp = document.getElementById('display-kembalian');
    const btn = document.getElementById('btnSubmit');

    const hasItems = Object.keys(cart).length > 0;

    if (!hasItems) {
        box.className = 'alert alert-light border py-2 px-3 d-flex justify-content-between align-items-center mt-3 mb-3';
        label.textContent = 'Kembalian';
        disp.textContent = 'Rp 0';
        btn.disabled = true;
        return;
    }

    if (selisih < 0) {
        box.className = 'alert alert-danger py-2 px-3 d-flex justify-content-between align-items-center mt-3 mb-3';
        label.textContent = 'Pembayaran Kurang!';
        disp.textContent = '- Rp ' + Math.abs(selisih).toLocaleString('id-ID');
        btn.disabled = true;
    } else {
        box.className = 'alert alert-success py-2 px-3 d-flex justify-content-between align-items-center mt-3 mb-3';
        label.textContent = 'Kembalian';
        disp.textContent = 'Rp ' + selisih.toLocaleString('id-ID');
        btn.disabled = false;
    }
}
</script>
@endpush
