<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;

// ─── Halaman Awal / Portal Pemilihan Role ─────────────────────────────────────
Route::get('/', [AuthController::class, 'portal'])->name('portal');

// ─── Auth (Login & Register Publik: Pelanggan & Sales) ──────────────────────
Route::get('/login',     [AuthController::class, 'loginForm'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::get('/register',  [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// ─── Auth Khusus Internal (Admin & Pemilik) ──────────────────────────────────
Route::get('/admin',  [AuthController::class, 'adminLoginForm'])->name('admin.login');
Route::post('/admin', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// ─── Rute Terproteksi (Wajib Login) ───────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard Dinamis per Role (Admin, Kasir/Sales, Pemilik, Pelanggan)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── 1. ADMIN ONLY (Kelola Master Data, User, Persetujuan Sales, Kategori, Stok)
    Route::middleware(['role:admin'])->group(function () {
        // Kelola Pengguna & Persetujuan Sales
        Route::get('/users/create',          [UserController::class, 'create'])->name('users.create');
        Route::post('/users',                [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit',     [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}',          [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/approve',[UserController::class, 'approve'])->name('users.approve');
        Route::patch('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');
        Route::delete('/users/{user}',       [UserController::class, 'destroy'])->name('users.destroy');

        // Kelola Kategori Produk
        Route::get('/categories/create',          [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories',                [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}',      [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}',   [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Kelola Produk
        Route::get('/products/create',         [ProductController::class, 'create'])->name('products.create');
        Route::post('/products',               [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}',      [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}',   [ProductController::class, 'destroy'])->name('products.destroy');

        // Kelola Stok
        Route::get('/stock/tambah', [StockController::class, 'create'])->name('stock.create');
        Route::post('/stock',       [StockController::class, 'store'])->name('stock.store');

        // Batalkan Transaksi
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    });

    // ── 2. ADMIN & KASIR/SALES (Transaksi Baru & Kelola Pelanggan) ────────────
    Route::middleware(['role:admin,kasir'])->group(function () {
        Route::get('/customers/create',          [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers',                [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}',      [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}',   [CustomerController::class, 'destroy'])->name('customers.destroy');

        // Transaksi Penjualan Baru
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions',       [TransactionController::class, 'store'])->name('transactions.store');
    });

    // ── 3. ADMIN & PEMILIK (Pemilik Bisa Lihat SEMUA Data Termasuk Admin) ─────
    Route::middleware(['role:admin,pemilik'])->group(function () {
        Route::get('/users',      [UserController::class, 'index'])->name('users.index');
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/stock',      [StockController::class, 'index'])->name('stock.index');
        Route::get('/stock/logs', [StockController::class, 'logs'])->name('stock.logs');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    });

    // ── 4. ADMIN, KASIR & PEMILIK (Pelanggan List + Riwayat Transaksi) ────────
    Route::middleware(['role:admin,kasir,pemilik'])->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/transactions',                     [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}',       [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{transaction}/struk', [TransactionController::class, 'struk'])->name('transactions.struk');
    });

    // ── 5. PRODUK & DETAIL (Admin, Sales/Kasir, Pemilik) ──────────────────────
    Route::middleware(['role:admin,kasir,pemilik'])->group(function () {
        Route::get('/products',           [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    });
});
