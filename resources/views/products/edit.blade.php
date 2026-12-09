@extends('layouts.app')
@section('title', 'Edit Produk')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Produk</h5>
</div>

<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">SKU <span class="text-danger">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                           class="form-control @error('sku') is-invalid @enderror">
                    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $product->nama) }}"
                           class="form-control @error('nama') is-invalid @enderror">
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Upload / Ganti Foto Produk --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Produk</label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0" style="width: 84px; height: 84px;">
                            @if($product->foto)
                                <img id="previewImg" src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama }}" class="w-100 h-100" style="object-fit: cover;">
                                <i class="bi bi-image text-muted fs-2 d-none" id="previewPlaceholder"></i>
                            @else
                                <i class="bi bi-image text-muted fs-2" id="previewPlaceholder"></i>
                                <img id="previewImg" src="" alt="Preview" class="d-none w-100 h-100" style="object-fit: cover;">
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <input type="file" name="foto" id="fotoInput" accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto(this)">
                            @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Kosongkan jika tidak ingin mengubah foto. Maksimal 2 MB.</div>
                            @if($product->foto)
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFoto">
                                    <label class="form-check-label small text-danger" for="hapusFoto">
                                        Hapus foto saat ini
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Beli <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $product->harga_beli) }}"
                               class="form-control @error('harga_beli') is-invalid @enderror" min="0" step="100">
                        @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga Jual <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $product->harga_jual) }}"
                               class="form-control @error('harga_jual') is-invalid @enderror" min="0" step="100">
                        @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}"
                           class="form-control @error('stok') is-invalid @enderror" min="0">
                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok Minimum <span class="text-danger">*</span></label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $product->stok_minimum) }}"
                           class="form-control @error('stok_minimum') is-invalid @enderror" min="0">
                    @error('stok_minimum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning px-4">
                    <i class="bi bi-save me-1"></i>Update
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewFoto(input) {
    const img = document.getElementById('previewImg');
    const placeholder = document.getElementById('previewPlaceholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            img.src = e.target.result;
            img.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
