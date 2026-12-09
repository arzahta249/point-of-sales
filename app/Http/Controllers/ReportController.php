<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Laporan Penjualan dengan filter berdasarkan periode tanggal (Flowchart Pemilik).
     */
    public function sales(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', Carbon::now()->toDateString());

        $baseQuery = Transaction::whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->where('status', 'lunas');

        $totalOmzet     = (clone $baseQuery)->sum('total');
        $totalDiskon    = (clone $baseQuery)->sum('diskon');
        $totalTransaksi = (clone $baseQuery)->count();
        $rataRata       = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

        $transactions = (clone $baseQuery)
            ->with(['user', 'customer', 'payment'])
            ->orderByDesc('tanggal')
            ->paginate(15)
            ->withQueryString();

        // Produk terlaris pada periode tersebut
        $topProducts = TransactionItem::select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_penjualan')
            )
            ->whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->whereDate('tanggal', '>=', $startDate)
                  ->whereDate('tanggal', '<=', $endDate)
                  ->where('status', 'lunas');
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Ringkasan per metode pembayaran
        $paymentSummary = Transaction::join('payments', 'transactions.id', '=', 'payments.transaction_id')
            ->whereDate('transactions.tanggal', '>=', $startDate)
            ->whereDate('transactions.tanggal', '<=', $endDate)
            ->where('transactions.status', 'lunas')
            ->select('payments.metode', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(transactions.total) as total'))
            ->groupBy('payments.metode')
            ->get();

        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'totalOmzet',
            'totalDiskon',
            'totalTransaksi',
            'rataRata',
            'transactions',
            'topProducts',
            'paymentSummary'
        ));
    }
}
