<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search    = $request->input('search');
        $metode    = $request->input('metode');
        $tanggal   = $request->input('tanggal');

        $query = Transaction::with(['user', 'customer', 'payment'])
            ->when($search, fn ($q) => $q->where('no_invoice', 'like', "%{$search}%"))
            ->when($tanggal, fn ($q) => $q->whereDate('tanggal', $tanggal))
            ->when($metode, fn ($q) => $q->whereHas('payment', fn ($p) => $p->where('metode', $metode)))
            ->orderByDesc('tanggal');

        if (in_array(auth()->user()->role, ['kasir', 'sales'], true)) {
            $query->where('user_id', auth()->id());
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions', 'search', 'metode', 'tanggal'));
    }

    public function create(): View
    {
        $customers  = Customer::orderBy('nama')->get();
        $categories = Category::orderBy('nama')->get();
        $products   = Product::with('category')->where('stok', '>', 0)->orderBy('nama')->get();

        return view('transactions.create', compact('customers', 'categories', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_id'        => ['nullable', 'exists:customers,id'],
            'diskon'             => ['nullable', 'numeric', 'min:0'],
            'metode'             => ['required', 'in:tunai,transfer,qris'],
            'jumlah_bayar'       => ['required', 'numeric', 'min:0'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty'        => ['required', 'integer', 'min:1'],
        ], [
            'metode.required'           => 'Metode pembayaran wajib dipilih.',
            'metode.in'                 => 'Metode pembayaran tidak valid.',
            'jumlah_bayar.required'     => 'Jumlah bayar wajib diisi.',
            'items.required'            => 'Minimal 1 item produk harus dipilih.',
            'items.*.product_id.exists' => 'Produk tidak valid.',
            'items.*.qty.min'           => 'Qty minimal 1.',
        ]);

        try {
            $transaction = DB::transaction(function () use ($request) {
                $subtotal  = 0;
                $itemsData = [];

                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stok < $item['qty']) {
                        throw new \RuntimeException("Stok {$product->nama} tidak mencukupi. Stok tersedia: {$product->stok}.");
                    }

                    $hargaSatuan  = $product->harga_jual;
                    $itemSubtotal = $hargaSatuan * $item['qty'];
                    $subtotal    += $itemSubtotal;

                    $itemsData[] = [
                        'product'      => $product,
                        'qty'          => $item['qty'],
                        'harga_satuan' => $hargaSatuan,
                        'subtotal'     => $itemSubtotal,
                    ];
                }

                $diskon = (float) ($request->diskon ?? 0);
                if ($diskon > $subtotal) {
                    throw new \RuntimeException('Diskon tidak boleh melebihi subtotal belanja.');
                }

                $total       = $subtotal - $diskon;
                $jumlahBayar = (float) $request->jumlah_bayar;

                // Cek kecukupan pembayaran sesuai flowchart
                if ($jumlahBayar < $total) {
                    $kurang = number_format($total - $jumlahBayar, 0, ',', '.');
                    throw new \RuntimeException("Pembayaran tidak cukup! Kekurangan pembayaran: Rp {$kurang}.");
                }

                $kembalian = $jumlahBayar - $total;
                $noInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

                $transaction = Transaction::create([
                    'user_id'     => auth()->id(),
                    'customer_id' => $request->customer_id,
                    'no_invoice'  => $noInvoice,
                    'tanggal'     => now(),
                    'subtotal'    => $subtotal,
                    'diskon'      => $diskon,
                    'total'       => $total,
                    'status'      => 'lunas',
                ]);

                foreach ($itemsData as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $item['product']->id,
                        'qty'            => $item['qty'],
                        'harga_satuan'   => $item['harga_satuan'],
                        'subtotal'       => $item['subtotal'],
                    ]);

                    // Kurangi stok produk
                    $item['product']->decrement('stok', $item['qty']);

                    // Catat stock log
                    StockLog::create([
                        'product_id' => $item['product']->id,
                        'user_id'    => auth()->id(),
                        'tipe'       => 'keluar',
                        'qty'        => $item['qty'],
                        'tanggal'    => now(),
                    ]);
                }

                Payment::create([
                    'transaction_id' => $transaction->id,
                    'metode'         => $request->metode,
                    'jumlah_bayar'   => $jumlahBayar,
                    'kembalian'      => $kembalian,
                ]);

                return $transaction;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['payment' => $e->getMessage()])->withInput();
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil disimpan! Struk siap dicetak.');
    }

    public function show(Transaction $transaction): View
    {
        if (in_array(auth()->user()->role, ['kasir', 'sales'], true) && $transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak dapat melihat transaksi kasir lain.');
        }

        $transaction->load(['user', 'customer', 'items.product', 'payment']);
        return view('transactions.show', compact('transaction'));
    }

    public function struk(Transaction $transaction): View
    {
        if (in_array(auth()->user()->role, ['kasir', 'sales'], true) && $transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak dapat mencetak struk transaksi kasir lain.');
        }

        $transaction->load(['user', 'customer', 'items.product', 'payment']);
        return view('transactions.struk', compact('transaction'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction) {
            foreach ($transaction->items as $item) {
                $item->product->increment('stok', $item->qty);

                StockLog::create([
                    'product_id' => $item->product_id,
                    'user_id'    => auth()->id(),
                    'tipe'       => 'masuk',
                    'qty'        => $item->qty,
                    'tanggal'    => now(),
                ]);
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan.');
    }
}
