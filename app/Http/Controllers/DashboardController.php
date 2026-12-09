<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $role = $user->role === 'sales' ? 'kasir' : $user->role;

        // Filter periode dinamis: 1 (Hari Ini), 7 (7 Hari Terakhir), 30 (30 Hari Terakhir)
        $period = (int) $request->input('period', 7);
        if (! in_array($period, [1, 7, 30], true)) {
            $period = 7;
        }

        $endDate       = Carbon::today()->endOfDay();
        $startDate     = Carbon::today()->subDays($period - 1)->startOfDay();
        $prevEndDate   = $startDate->copy()->subSecond();
        $prevStartDate = $startDate->copy()->subDays($period)->startOfDay();

        $trxScope = function ($query) use ($role, $user) {
            $query->where('status', 'lunas');
            if ($role === 'kasir') {
                $query->where('user_id', $user->id);
            }
        };

        // ── 1. KPI Cards + Persentase Pertumbuhan ────────────────────────────
        $totalPenjualan = (float) Transaction::whereBetween('tanggal', [$startDate, $endDate])
            ->tap($trxScope)
            ->sum('total');

        $prevPenjualan = (float) Transaction::whereBetween('tanggal', [$prevStartDate, $prevEndDate])
            ->tap($trxScope)
            ->sum('total');

        $jumlahTransaksi = Transaction::whereBetween('tanggal', [$startDate, $endDate])
            ->tap($trxScope)
            ->count();

        $prevTransaksi = Transaction::whereBetween('tanggal', [$prevStartDate, $prevEndDate])
            ->tap($trxScope)
            ->count();

        $produkTerjual = (int) TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate, $trxScope) {
            $q->whereBetween('tanggal', [$startDate, $endDate])->tap($trxScope);
        })->sum('qty');

        $prevProdukTerjual = (int) TransactionItem::whereHas('transaction', function ($q) use ($prevStartDate, $prevEndDate, $trxScope) {
            $q->whereBetween('tanggal', [$prevStartDate, $prevEndDate])->tap($trxScope);
        })->sum('qty');

        $totalPelanggan = Customer::count();

        $calcGrowth = function ($curr, $prev): float {
            if ($prev <= 0) {
                return $curr > 0 ? 100.0 : 0.0;
            }
            return round((($curr - $prev) / $prev) * 100, 1);
        };

        $growthPenjualan = $calcGrowth($totalPenjualan, $prevPenjualan);
        $growthTransaksi = $calcGrowth($jumlahTransaksi, $prevTransaksi);
        $growthProduk    = $calcGrowth($produkTerjual, $prevProdukTerjual);

        // ── 2. Grafik Penjualan (Omset & Jumlah Transaksi) ───────────────────
        $chartLabels    = [];
        $chartOmset     = [];
        $chartTransaksi = [];

        for ($i = $period - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $period === 7
                ? $date->translatedFormat('D')
                : $date->translatedFormat('d M');

            $dayQuery = Transaction::whereDate('tanggal', $date)->tap($trxScope);
            $chartOmset[]     = (float) (clone $dayQuery)->sum('total');
            $chartTransaksi[] = (int) (clone $dayQuery)->count();
        }

        // ── 3. Kategori Terlaris (Donut Chart) ───────────────────────────────
        $catRaw = TransactionItem::join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.tanggal', [$startDate, $endDate])
            ->where('transactions.status', 'lunas')
            ->when($role === 'kasir', fn ($q) => $q->where('transactions.user_id', $user->id))
            ->select('categories.nama', DB::raw('SUM(transaction_items.qty) as total_qty'))
            ->groupBy('categories.id', 'categories.nama')
            ->orderByDesc('total_qty')
            ->limit(4)
            ->get();

        $totalCatQty = $catRaw->sum('total_qty');
        $catColors   = ['#2563eb', '#10b981', '#8b5cf6', '#f59e0b'];
        $topCategories = $catRaw->values()->map(function ($row, $idx) use ($totalCatQty, $catColors) {
            return [
                'nama'   => $row->nama,
                'qty'    => (int) $row->total_qty,
                'persen' => $totalCatQty > 0 ? round(($row->total_qty / $totalCatQty) * 100) : 0,
                'color'  => $catColors[$idx % count($catColors)],
            ];
        });

        // ── 4. Produk Terlaris (Progress Bar List) ───────────────────────────
        $prodRaw = TransactionItem::select('product_id', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('transaction', function ($q) use ($startDate, $endDate, $trxScope) {
                $q->whereBetween('tanggal', [$startDate, $endDate])->tap($trxScope);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(4)
            ->get();

        $maxProdQty = max(1, (int) ($prodRaw->first()?->total_qty ?? 1));
        $topProducts = $prodRaw->map(function ($item) use ($maxProdQty) {
            return [
                'nama'   => $item->product->nama ?? 'Produk',
                'foto'   => $item->product->foto ?? null,
                'qty'    => (int) $item->total_qty,
                'persen' => round(($item->total_qty / $maxProdQty) * 100),
            ];
        });

        // ── 5. Transaksi Terbaru ─────────────────────────────────────────────
        $transaksiTerbaru = Transaction::with(['user', 'customer', 'payment'])
            ->when($role === 'kasir', fn ($q) => $q->where('user_id', $user->id))
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        // ── 6. Peringatan Stok Menipis & Pending Approval ────────────────────
        $stokMenipis = Product::with('category')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $pendingSales = ($role === 'admin' && Schema::hasColumn('users', 'status'))
            ? User::where('status', 'pending')->count()
            : 0;

        $aktivitasStok = StockLog::with(['product', 'user'])
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'period',
            'totalPenjualan',
            'jumlahTransaksi',
            'produkTerjual',
            'totalPelanggan',
            'growthPenjualan',
            'growthTransaksi',
            'growthProduk',
            'chartLabels',
            'chartOmset',
            'chartTransaksi',
            'topCategories',
            'topProducts',
            'transaksiTerbaru',
            'stokMenipis',
            'pendingSales',
            'aktivitasStok'
        ));
    }
}
