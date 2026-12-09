<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — TitikJual POS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 245px;
            --topbar-height: 68px;
            --sidebar-bg: #17213a;
            --sidebar-card: #1f2b49;
            --accent-blue: #2563eb;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f4f7fb;
            color: #1e293b;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease;
        }

        .brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            gap: 0.75rem;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.15rem;
        }

        .brand-text {
            color: #fff;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.2px;
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem 0.85rem;
        }

        .sidebar-menu::-webkit-scrollbar { width: 4px; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .sidebar .nav-link {
            color: #94a3b8;
            padding: 0.65rem 0.9rem;
            border-radius: 10px;
            margin-bottom: 4px;
            font-size: 0.88rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.16s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.07);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background: var(--accent-blue);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .sidebar-footer {
            padding: 0.9rem;
        }

        .store-card {
            background: var(--sidebar-card);
            border-radius: 14px;
            padding: 1rem 0.75rem;
            text-align: center;
            margin-bottom: 0.65rem;
        }

        .store-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(59, 130, 246, 0.18);
            color: #60a5fa;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            margin-bottom: 0.5rem;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            padding: 0.55rem;
            font-size: 0.85rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.16s ease;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.3);
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-height);
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1020;
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .topbar-search {
            max-width: 380px;
            width: 100%;
        }

        .topbar-search .form-control {
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 10px;
            padding-left: 2.4rem;
            font-size: 0.88rem;
            height: 40px;
        }

        .topbar-search .form-control:focus {
            background: #fff;
            border-color: #93c5fd;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .topbar-search .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 5;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: calc(var(--topbar-height) + 1.5rem) 1.75rem 2rem;
            min-height: 100vh;
        }

        /* Cards & Tables */
        .card {
            border: 1px solid #e8eef5;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            background: #fff;
        }

        .card-header {
            border-bottom: 1px solid #f1f5f9;
            border-top-left-radius: 16px !important;
            border-top-right-radius: 16px !important;
        }

        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            font-weight: 700;
            border-bottom: 1px solid #e2e8f0;
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
        }

        .table tbody td {
            vertical-align: middle;
            padding-top: 0.8rem;
            padding-bottom: 0.8rem;
        }

        .btn { border-radius: 9px; font-weight: 600; }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .topbar { left: 0; padding: 0 1rem; }
            .main-content { margin-left: 0; padding: calc(var(--topbar-height) + 1.25rem) 1rem 1.5rem; }
            .sidebar-backdrop {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1025;
            }
            .sidebar-backdrop.show { display: block; }
        }

        @media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>

@php
    $rawRole = auth()->user()->role;
    $role = $rawRole === 'sales' ? 'kasir' : $rawRole;
    $roleLabel = match($role) {
        'admin'   => 'Admin',
        'kasir'   => 'Sales',
        'pemilik' => 'Pemilik',
        default   => ucfirst($role),
    };
    $pendingApprovalCount = ($role === 'admin' && \Illuminate\Support\Facades\Schema::hasColumn('users', 'status'))
        ? \App\Models\User::where('status', 'pending')->count()
        : 0;
    $lowStockCount = \App\Models\Product::whereColumn('stok', '<=', 'stok_minimum')->count();
    $totalNotif = $pendingApprovalCount + (in_array($role, ['admin', 'pemilik']) ? $lowStockCount : 0);
@endphp

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-bag-check-fill"></i>
        </div>
        <span class="brand-text">TitikJual</span>
    </div>

    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(in_array($role, ['admin', 'kasir']))
                <li class="nav-item">
                    <a href="{{ route('transactions.create') }}" class="nav-link @if(request()->routeIs('transactions.create')) active @endif">
                        <i class="bi bi-cart-fill"></i>
                        <span>Penjualan (POS)</span>
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('transactions.index') }}" class="nav-link @if(request()->routeIs('transactions.index', 'transactions.show', 'transactions.struk')) active @endif">
                    <i class="bi bi-receipt-cutoff"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('products.index') }}" class="nav-link @if(request()->routeIs('products.*')) active @endif">
                    <i class="bi bi-box-seam-fill"></i>
                    <span>Produk</span>
                </a>
            </li>

            @if(in_array($role, ['admin', 'pemilik']))
                <li class="nav-item">
                    <a href="{{ route('categories.index') }}" class="nav-link @if(request()->routeIs('categories.*')) active @endif">
                        <i class="bi bi-grid-fill"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('stock.index') }}" class="nav-link @if(request()->routeIs('stock.*')) active @endif">
                        <i class="bi bi-boxes"></i>
                        <span>Manajemen Stok</span>
                    </a>
                </li>
            @endif

            <li class="nav-item">
                <a href="{{ route('customers.index') }}" class="nav-link @if(request()->routeIs('customers.*')) active @endif">
                    <i class="bi bi-people-fill"></i>
                    <span>Pelanggan</span>
                </a>
            </li>

            @if(in_array($role, ['admin', 'pemilik']))
                <li class="nav-item">
                    <a href="{{ route('reports.sales') }}" class="nav-link @if(request()->routeIs('reports.sales')) active @endif">
                        <i class="bi bi-bar-chart-fill"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link justify-content-between @if(request()->routeIs('users.*')) active @endif">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-badge-fill"></i>
                            <span>Pengguna</span>
                        </span>
                        @if($pendingApprovalCount > 0)
                            <span class="badge bg-warning text-dark rounded-pill">{{ $pendingApprovalCount }}</span>
                        @endif
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="store-card">
            <div class="store-avatar">
                <i class="bi bi-shop-window"></i>
            </div>
            <div class="text-white fw-semibold small text-truncate">TitikJual POS</div>
            <div class="text-white-50" style="font-size: 0.72rem;">
                Selamat datang,<br>
                <span class="text-white fw-semibold">{{ auth()->user()->nama }} ({{ $roleLabel }})</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mb-0">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-left me-2"></i>Keluar
            </button>
        </form>
    </div>
</aside>

<!-- Topbar -->
<header class="topbar">
    <div class="d-flex align-items-center gap-3 flex-grow-1">
        <button class="btn btn-light d-lg-none border" id="btnToggleSidebar" type="button">
            <i class="bi bi-list fs-5"></i>
        </button>
        <form action="{{ route('products.index') }}" method="GET" class="position-relative topbar-search d-none d-sm-block">
            <i class="bi bi-search search-icon"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari produk...">
        </form>
    </div>

    <div class="d-flex align-items-center gap-3">
        @if(in_array($role, ['admin', 'kasir']) && !request()->routeIs('transactions.create'))
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-cart-plus me-1"></i><span class="d-none d-md-inline">Transaksi Baru</span>
            </a>
        @endif

        {{-- Lonceng Notifikasi --}}
        <div class="dropdown">
            <button class="btn btn-light position-relative rounded-circle p-2 border-0" data-bs-toggle="dropdown" aria-expanded="false" style="width:40px;height:40px;">
                <i class="bi bi-bell text-secondary fs-5"></i>
                @if($totalNotif > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.65rem;">
                        {{ $totalNotif }}
                    </span>
                @endif
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 280px;">
                <li class="dropdown-header fw-bold text-dark">Notifikasi Sistem</li>
                @if($pendingApprovalCount > 0)
                    <li>
                        <a class="dropdown-item rounded py-2 small" href="{{ route('users.index', ['status' => 'pending']) }}">
                            <i class="bi bi-person-check-fill text-primary me-2"></i>
                            <strong>{{ $pendingApprovalCount }} akun Sales</strong> menunggu persetujuan
                        </a>
                    </li>
                @endif
                @if(in_array($role, ['admin', 'pemilik']) && $lowStockCount > 0)
                    <li>
                        <a class="dropdown-item rounded py-2 small" href="{{ route('stock.index', ['status' => 'menipis']) }}">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                            <strong>{{ $lowStockCount }} produk</strong> stok menipis
                        </a>
                    </li>
                @endif
                @if($totalNotif === 0)
                    <li class="text-center text-muted small py-3">Tidak ada notifikasi baru.</li>
                @endif
            </ul>
        </div>

        {{-- Profil User --}}
        <div class="dropdown">
            <button class="btn btn-light border-0 d-flex align-items-center gap-2 py-1 px-2 rounded-pill" data-bs-toggle="dropdown">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width:32px;height:32px;font-size:.82rem;">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
                <span class="small fw-semibold d-none d-md-inline">{{ $roleLabel }}</span>
                <i class="bi bi-chevron-down small text-muted"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li class="px-3 py-2">
                    <div class="fw-bold small">{{ auth()->user()->nama }}</div>
                    <div class="text-muted" style="font-size:.75rem;">{{ '@' . auth()->user()->username }} • {{ $roleLabel }}</div>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger small fw-semibold">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-octagon-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleBtn = document.getElementById('btnToggleSidebar');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });
    }
    if (backdrop) {
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }
</script>
@stack('scripts')
</body>
</html>
