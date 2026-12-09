<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — TitikJual POS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #1e3a8a 0%, #0f172a 60%, #020617 100%);
            color: #f8fafc;
            display: flex;
            align-items: center;
            padding: 2.5rem 1rem;
        }
        .role-card {
            background: rgba(255, 255, 255, 0.98);
            color: #1e293b;
            border: 0;
            border-radius: 20px;
            transition: transform 0.22s ease, box-shadow 0.22s ease;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        }
        .role-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 45px rgba(37, 99, 235, 0.3);
        }
        .role-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
        }
        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 0.45rem 1rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container" style="max-width: 880px;">
        <div class="text-center mb-5">
            <div class="brand-pill mb-3">
                <i class="bi bi-shop text-info"></i>
                <span>TitikJual Point of Sale</span>
            </div>
            <h1 class="fw-bold display-6 mb-2">Selamat Datang di TitikJual</h1>
            <p class="text-white-50 mx-auto" style="max-width: 560px;">
                Silakan pilih peran Anda di bawah ini untuk masuk ke sistem atau mendaftarkan akun baru.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            {{-- 1. PELANGGAN --}}
            <div class="col-md-6">
                <div class="card role-card h-100 p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="role-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-bag-heart-fill"></i>
                            </div>
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">Pelanggan</span>
                        </div>
                        <h4 class="fw-bold mb-2">Masuk sebagai Pelanggan</h4>
                        <p class="text-muted small mb-4">
                            Lihat katalog produk &amp; harga terbaru, cek ketersediaan stok, serta pantau riwayat transaksi belanja Anda di toko kami.
                        </p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Pendaftaran akun langsung aktif</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-success me-2"></i>Akses katalog produk &amp; harga</li>
                            <li><i class="bi bi-check2-circle text-success me-2"></i>Pantau riwayat belanja pribadi</li>
                        </ul>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('login', ['role' => 'pelanggan']) }}" class="btn btn-info text-white btn-lg fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Pelanggan
                        </a>
                        <a href="{{ route('register', ['role' => 'pelanggan']) }}" class="btn btn-outline-info fw-semibold">
                            Daftar Akun Pelanggan
                        </a>
                    </div>
                </div>
            </div>

            {{-- 2. SALES / KASIR --}}
            <div class="col-md-6">
                <div class="card role-card h-100 p-4 p-md-5 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="role-icon bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-cart-check-fill"></i>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">Sales / Kasir</span>
                        </div>
                        <h4 class="fw-bold mb-2">Masuk sebagai Sales</h4>
                        <p class="text-muted small mb-4">
                            Melayani transaksi penjualan di kasir, mengecek stok barang, mengelola data pelanggan, dan mencetak struk pembelian.
                        </p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Transaksi kasir &amp; cetak struk</li>
                            <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Kelola &amp; cari data pelanggan</li>
                            <li><i class="bi bi-shield-exclamation text-warning me-2"></i>Daftar baru butuh <strong>persetujuan Admin</strong></li>
                        </ul>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('login', ['role' => 'kasir']) }}" class="btn btn-primary btn-lg fw-bold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sales / Kasir
                        </a>
                        <a href="{{ route('register', ['role' => 'kasir']) }}" class="btn btn-outline-primary fw-semibold">
                            Daftar Akun Sales
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
