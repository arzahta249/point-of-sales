<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $products = Product::with('category')
            ->when($search, fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"))
            ->when($status === 'habis', fn ($q) => $q->where('stok', '<=', 0))
            ->when($status === 'menipis', fn ($q) => $q->whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0))
            ->when($status === 'aman', fn ($q) => $q->whereColumn('stok', '>', 'stok_minimum'))
            ->orderBy('stok')
            ->paginate(10)
            ->withQueryString();

        $stockLogs = StockLog::with(['product', 'user'])
            ->orderByDesc('tanggal')
            ->limit(10)
            ->get();

        $jumlahMenipis = Product::whereColumn('stok', '<=', 'stok_minimum')->count();

        return view('stock.index', compact('products', 'stockLogs', 'jumlahMenipis', 'status', 'search'));
    }

    public function create(): View
    {
        $products = Product::with('category')->orderBy('nama')->get();
        return view('stock.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'tipe'       => ['required', 'in:masuk,keluar,penyesuaian'],
            'qty'        => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists'   => 'Produk tidak valid.',
            'tipe.required'       => 'Tipe stok wajib dipilih.',
            'tipe.in'             => 'Tipe stok tidak valid.',
            'qty.required'        => 'Jumlah wajib diisi.',
            'qty.integer'         => 'Jumlah harus berupa bilangan bulat.',
            'qty.min'             => 'Jumlah minimal 1.',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->tipe === 'keluar' && $product->stok < $request->qty) {
            return back()->withErrors(['qty' => "Stok tidak mencukupi. Stok tersedia: {$product->stok}"])
                ->withInput();
        }

        match ($request->tipe) {
            'masuk'       => $product->increment('stok', $request->qty),
            'keluar'      => $product->decrement('stok', $request->qty),
            'penyesuaian' => $product->update(['stok' => $request->qty]),
        };

        StockLog::create([
            'product_id' => $product->id,
            'user_id'    => auth()->id(),
            'tipe'       => $request->tipe,
            'qty'        => $request->qty,
            'tanggal'    => now(),
        ]);

        return redirect()->route('stock.index')
            ->with('success', 'Stok berhasil diperbarui dan dicatat dalam log.');
    }

    public function logs(Request $request): View
    {
        $tipe = $request->input('tipe');

        $stockLogs = StockLog::with(['product', 'user'])
            ->when($tipe, fn ($q) => $q->where('tipe', $tipe))
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('stock.logs', compact('stockLogs', 'tipe'));
    }
}
