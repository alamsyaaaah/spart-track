
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Spart-Track</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #ff6b2c;
            --primary-dark: #e85a20;
            --sidebar-width: 250px;
        }

        body {
            background: #f5f6f8;
            color: #252b36;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #e9ecef;
            padding: 24px 16px;
            overflow-y: auto;
            z-index: 1030;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            font-size: 21px;
            font-weight: 700;
            color: #252b36;
            text-decoration: none;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-size: 22px;
        }

        .menu-label {
            margin: 12px 10px 10px;
            color: #9298a2;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #687080;
            font-weight: 500;
            text-decoration: none;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #fff0e9;
            color: var(--primary-dark);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            height: 76px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .content {
            padding: 30px 32px;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .muted {
            color: #858c98;
        }

        .stat-card {
            height: 100%;
            background: #fff;
            border: 1px solid #eceef1;
            border-radius: 14px;
            padding: 22px;
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(25, 35, 50, .06);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 21px;
        }

        .icon-orange { background: #fff0e9; color: #f36b32; }
        .icon-blue { background: #eaf2ff; color: #4779db; }
        .icon-green { background: #e7f7ef; color: #23945f; }
        .icon-purple { background: #f1eaff; color: #8254ce; }

        .stat-label {
            margin-top: 18px;
            color: #7b8290;
            font-size: 13px;
        }

        .stat-number {
            margin-top: 5px;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
        }

        .section-card {
            background: #fff;
            border: 1px solid #eceef1;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border: 1px solid #eceef1;
            border-radius: 11px;
            text-decoration: none;
            color: #252b36;
            transition: background .2s ease;
        }

        .quick-link:hover {
            background: #fff8f4;
            border-color: #ffd4c1;
        }

        .quick-link i {
            color: var(--primary);
            font-size: 22px;
        }

        .btn-orange {
            background: var(--primary);
            color: #fff;
            border: none;
        }

        .btn-orange:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fff0e9;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                padding: 14px 16px;
                border-right: none;
                border-bottom: 1px solid #e9ecef;
            }

            .brand {
                padding-bottom: 10px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 4px;
            }

            .menu-label {
                margin-top: 12px;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 0 20px;
                height: 65px;
            }

            .content {
                padding: 24px 20px;
            }
        }

        @media (max-width: 575.98px) {
            .content {
                padding: 20px 14px;
            }

            .topbar {
                padding: 0 14px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-number {
                font-size: 26px;
            }

            .sidebar-menu {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-icon">
                <i class="bi bi-box-seam"></i>
            </span>
            <span>Spart-Track</span>
        </a>

        <div class="menu-label">Menu Utama</div>

        <nav class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="nav-link active">
                <i class="bi bi-grid-1x2"></i>
                Dashboard
            </a>

            <a href="{{ route('spareparts.index') }}" class="nav-link">
                <i class="bi bi-boxes"></i>
                Data Sparepart
            </a>

            <a href="{{ route('stok.index') }}" class="nav-link">
                <i class="bi bi-clipboard-data"></i>
                Stok Inventaris
            </a>

            <a href="{{ route('toko.index') }}" class="nav-link">
                <i class="bi bi-shop"></i>
                Data Toko
            </a>

            <a href="{{ route('rak.index') }}" class="nav-link">
                <i class="bi bi-grid"></i>
                Data Rak
            </a>
        </nav>

        <div class="menu-label mt-4">Akun</div>

        <form action="{{ route('logout') }}" method="POST" class="px-1">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <header class="topbar">
            <div class="fw-semibold">Ringkasan Inventaris</div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="muted small">Administrator</div>
                </div>
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>

        <div class="content">
            <div class="mb-4">
                <div class="page-title">Dashboard</div>
                <p class="muted mb-0">
                    Selamat datang kembali! Berikut ringkasan inventaris Spart-Track.
                </p>
            </div>

            <!-- Statistik -->
            <div class="row g-3 mb-4">

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-orange">
                                <i class="bi bi-box-seam"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Master</span>
                        </div>
                        <div class="stat-label">Total Jenis Sparepart</div>
                        <div class="stat-number">{{ $totalSparepart }}</div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-blue">
                                <i class="bi bi-shop"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Lokasi</span>
                        </div>
                        <div class="stat-label">Total Toko</div>
                        <div class="stat-number">{{ $totalToko }}</div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-green">
                                <i class="bi bi-boxes"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Inventaris</span>
                        </div>
                        <div class="stat-label">Total Stok Seluruh Toko</div>
                        <div class="stat-number">
                            {{ number_format($totalStok, 0, ',', '.') }}
                            <span class="fs-6 fw-normal muted">buah</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-purple">
                                <i class="bi bi-cart-plus"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Masuk</span>
                        </div>
                        <div class="stat-label">Transaksi Pembelian</div>
                        <div class="stat-number">{{ $totalPembelian }}</div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-orange">
                                <i class="bi bi-cart-check"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Keluar</span>
                        </div>
                        <div class="stat-label">Transaksi Penjualan</div>
                        <div class="stat-number">{{ $totalPenjualan }}</div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="stat-icon icon-blue">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <span class="badge rounded-pill text-bg-light">Distribusi</span>
                        </div>
                        <div class="stat-label">Total Transfer</div>
                        <div class="stat-number">{{ $totalTransfer }}</div>
                    </div>
                </div>

            </div>

            <!-- Akses Cepat -->
            <div class="row g-3">
                <div class="col-12 col-xl-7">
                    <section class="section-card">
                        <h5 class="fw-bold mb-1">Akses Cepat</h5>
                        <p class="muted mb-3">Pilih menu untuk mengelola inventaris.</p>

                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <a href="{{ route('spareparts.index') }}" class="quick-link">
                                    <i class="bi bi-box-seam"></i>
                                    <span>
                                        <span class="d-block fw-semibold">Data Sparepart</span>
                                        <span class="small muted">Kelola data barang</span>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6">
                                <a href="{{ route('stok.index') }}" class="quick-link">
                                    <i class="bi bi-clipboard-data"></i>
                                    <span>
                                        <span class="d-block fw-semibold">Stok Inventaris</span>
                                        <span class="small muted">Pantau stok per toko</span>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6">
                                <a href="{{ route('toko.index') }}" class="quick-link">
                                    <i class="bi bi-shop"></i>
                                    <span>
                                        <span class="d-block fw-semibold">Data Toko</span>
                                        <span class="small muted">Kelola lokasi toko</span>
                                    </span>
                                </a>
                            </div>

                            <div class="col-12 col-md-6">
                                <a href="{{ route('rak.index') }}" class="quick-link">
                                    <i class="bi bi-grid"></i>
                                    <span>
                                        <span class="d-block fw-semibold">Data Rak</span>
                                        <span class="small muted">Kelola penyimpanan</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-12 col-xl-5">
                    <section class="section-card">
                        <h5 class="fw-bold mb-1">Informasi Sistem</h5>
                        <p class="muted mb-3">Ringkasan pengelolaan inventaris.</p>

                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="stat-icon icon-green flex-shrink-0">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Sistem Terproteksi</div>
                                <div class="small muted">
                                    Akses dashboard memerlukan login dan role Admin.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="stat-icon icon-orange flex-shrink-0">
                                <i class="bi bi-database-check"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Data Inventaris</div>
                                <div class="small muted">
                                    Statistik ditampilkan berdasarkan data dari database Spart-Track.
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <footer class="text-center muted small mt-4">
                &copy; {{ date('Y') }} Spart-Track — Sistem Inventory Gudang Sparepart
            </footer>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
