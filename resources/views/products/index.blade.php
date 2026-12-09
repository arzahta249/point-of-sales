@extends('layouts.app')
@section('title', auth()->user()->role === 'pemilik' ? 'Monitor Produk' : 'Kelola Produk')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-box-seam-fill me-2 text-primary"></i>
            {{ auth()->user()->role === 'pemilik' ? 'Data & Harga Produk' : 'Kelola Data Produk' }}
        </h5>
        <small class="text-muted">Daftar produk beserta harga jual, harga beli, dan ketersediaan stok</small>
    </div>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    @endif
</div>

{{-- Filter Dinamis --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Cari Nama / SKU</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Nama produk atau SKU...">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ ($categoryId ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Status Stok</label>
                <select name="stock_state" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="low" {{ ($stockState ?? '') === 'low' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="empty" {{ ($stockState ?? '') === 'empty' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
                @if($search || $categoryId || $stockState)
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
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
                        <th width="50">#</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center" width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $prod)
                    <tr>
                        <td>{{ $products->firstItem() + $loop->index }}</td>
                        <td><code>{{ $prod->sku }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 42px; height: 42px;">
                                    @if(!empty($prod->foto))
                                        <img src="{{ asset('storage/' . $prod->foto) }}" alt="{{ $prod->nama }}" class="w-100 h-100" style="object-fit: cover;">
                                    @else
                                        <i class="bi bi-box-seam text-muted"></i>
                                    @endif
                                </div>
                                <span class="fw-semibold">{{ $prod->nama }}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-secondary bg-opacity-75">{{ $prod->category->nama ?? '-' }}</span></td>
                        <td class="text-end text-muted">Rp {{ number_format($prod->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-success">
                            Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($prod->stok <= 0)
                                <span class="badge bg-dark">0 (Habis)</span>
                            @elseif($prod->stok <= $prod->stok_minimum)
                                <span class="badge bg-danger">{{ $prod->stok }}</span>
                                <i class="bi bi-exclamation-triangle-fill text-danger ms-1" title="Stok menipis!"></i>
                            @else
                                <span class="badge bg-success">{{ $prod->stok }}</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('products.show', $prod) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit', $prod) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $prod) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus produk {{ $prod->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-box fs-2 d-block mb-2"></i>Produk tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-white">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
