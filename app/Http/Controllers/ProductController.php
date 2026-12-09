<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search     = $request->input('search');
        $categoryId = $request->input('category_id');
        $stockState = $request->input('stock_state');

        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($stockState === 'low', fn ($q) => $q->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0))
            ->when($stockState === 'empty', fn ($q) => $q->where('stok', '<=', 0))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'stockState'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('nama')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'sku'          => ['required', 'string', 'max:100', 'unique:products,sku'],
            'nama'         => ['required', 'string', 'max:255'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'harga_beli'   => ['required', 'numeric', 'min:0'],
            'harga_jual'   => ['required', 'numeric', 'min:0', 'gte:harga_beli'],
            'stok'         => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required'  => 'Kategori wajib dipilih.',
            'category_id.exists'    => 'Kategori tidak valid.',
            'sku.required'          => 'SKU wajib diisi.',
            'sku.unique'            => 'SKU sudah digunakan.',
            'nama.required'         => 'Nama produk wajib diisi.',
            'foto.image'            => 'File harus berupa gambar.',
            'foto.mimes'            => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
            'harga_beli.required'   => 'Harga beli wajib diisi.',
            'harga_beli.numeric'    => 'Harga beli harus berupa angka.',
            'harga_jual.required'   => 'Harga jual wajib diisi.',
            'harga_jual.gte'        => 'Harga jual harus lebih besar atau sama dengan harga beli.',
            'stok.required'         => 'Stok wajib diisi.',
            'stok.integer'          => 'Stok harus berupa bilangan bulat.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
        ]);

        $data = $request->only(
            'category_id', 'sku', 'nama', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum'
        );

        if ($request->hasFile('foto') && Schema::hasColumn('products', 'foto')) {
            $data['foto'] = $request->file('foto')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load('category', 'stockLogs.user');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $categories = Category::orderBy('nama')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'sku'          => ['required', 'string', 'max:100', 'unique:products,sku,' . $product->id],
            'nama'         => ['required', 'string', 'max:255'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'harga_beli'   => ['required', 'numeric', 'min:0'],
            'harga_jual'   => ['required', 'numeric', 'min:0', 'gte:harga_beli'],
            'stok'         => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required'  => 'Kategori wajib dipilih.',
            'sku.required'          => 'SKU wajib diisi.',
            'sku.unique'            => 'SKU sudah digunakan.',
            'nama.required'         => 'Nama produk wajib diisi.',
            'foto.image'            => 'File harus berupa gambar.',
            'foto.mimes'            => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
            'harga_jual.gte'        => 'Harga jual harus lebih besar atau sama dengan harga beli.',
        ]);

        $data = $request->only(
            'category_id', 'sku', 'nama', 'harga_beli', 'harga_jual', 'stok', 'stok_minimum'
        );

        if ($request->hasFile('foto') && Schema::hasColumn('products', 'foto')) {
            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }
            $data['foto'] = $request->file('foto')->store('products', 'public');
        } elseif ($request->boolean('hapus_foto') && Schema::hasColumn('products', 'foto')) {
            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }
            $data['foto'] = null;
        }

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->transactionItems()->count() > 0) {
            return redirect()->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah digunakan dalam transaksi.');
        }

        if ($product->foto && Storage::disk('public')->exists($product->foto)) {
            Storage::disk('public')->delete($product->foto);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
