<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | Spart-Track</title>

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        .submenu-container {
            border-left: 2px solid #fed7aa;
            margin-left: 20px;
            padding-left: 6px;
        }

        .sidebar .nav-link.sub-link {
            padding: 7px 12px;
            font-size: 13px;
            margin-bottom: 3px;
        }

        .transition-icon {
            transition: transform 0.2s ease;
        }

        [aria-expanded="true"] .transition-icon {
            transform: rotate(180deg);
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

        .profile-avatar {
            width: 38px;
            height: 38px;
            background: #fff0e9;
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .content {
            padding: 32px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .muted {
            color: #727a87;
        }

        .card-custom {
            background: white;
            border-radius: 14px;
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            padding: 24px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e9ecef;
            padding: 20px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .icon-orange { background: #fff0e9; color: var(--primary); }
        .icon-green { background: #eafaf1; color: #2ecc71; }
        .icon-blue { background: #ebf5fb; color: #3498db; }
        .icon-purple { background: #f4ecf7; color: #9b59b6; }

        .stat-number {
            font-size: 26px;
            font-weight: 700;
        }

        @media print {
            .sidebar, .topbar, .filter-section, .btn-print {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                border-right: none;
                border-bottom: 1px solid #e9ecef;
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
    </style>
</head>
<body>

    @include('layouts.sidebar')

    <main class="main-content">
        <header class="topbar">
            <div class="fw-semibold">Laporan Inventaris</div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block">
                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                    <div class="muted small">{{ auth()->user()->hasRole('Admin') ? 'Administrator' : 'Pegawai' }}</div>
                </div>
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
            </div>
        </header>

        <div class="content">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <div class="page-title">Laporan Inventaris & Transaksi</div>
                    <p class="muted mb-0">
                        Rekapitulasi stok barang per toko cabang serta ringkasan aktivitas transaksi.
                    </p>
                </div>
                <div class="btn-print">
                    <button class="btn btn-outline-secondary px-3 py-2 rounded-3 shadow-sm d-flex align-items-center gap-2" onclick="window.print()">
                        <i class="bi bi-printer"></i>
                        <span>Cetak Laporan</span>
                    </button>
                </div>
            </div>

            <!-- Ringkasan Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-boxes"></i>
                        </div>
                        <div class="muted small">Total Unit Stok Tersedia</div>
                        <div class="stat-number">{{ number_format($totalStok, 0, ',', '.') }} <span class="fs-6 fw-normal muted">pcs</span></div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon icon-blue">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div class="muted small">Total Jenis Sparepart</div>
                        <div class="stat-number">{{ $totalItemSparepart }} <span class="fs-6 fw-normal muted">jenis</span></div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon icon-purple">
                            <i class="bi bi-cart-plus"></i>
                        </div>
                        <div class="muted small">Total Pembelian (Masuk)</div>
                        <div class="stat-number">{{ $totalPembelian }} <span class="fs-6 fw-normal muted">transaksi</span></div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon icon-green">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div class="muted small">Total Penjualan (Keluar)</div>
                        <div class="stat-number">{{ $totalPenjualan }} <span class="fs-6 fw-normal muted">transaksi</span></div>
                    </div>
                </div>
            </div>

            <!-- Filter Cabang Toko -->
            <div class="card-custom mb-4 filter-section">
                <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-12 col-md-5">
                        <label class="form-label fw-semibold">Filter Berdasarkan Toko Cabang</label>
                        <select name="toko_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Toko Cabang</option>
                            @foreach($tokos as $toko)
                                <option value="{{ $toko->id }}" {{ $idToko == $toko->id ? 'selected' : '' }}>
                                    {{ $toko->alamat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <a href="{{ route('laporan.index') }}" class="btn btn-light border">Reset Filter</a>
                    </div>
                </form>
            </div>

            <!-- Tabel Detail Stok -->
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Rincian Stok Barang</h5>
                    <span class="badge text-bg-light border px-2 py-1">Total Data: {{ $stokReport->count() }} Baris</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Barcode</th>
                                <th>Nama Sparepart</th>
                                <th>Toko Cabang</th>
                                <th>Rak Penyimpanan</th>
                                <th class="text-end">Jumlah Stok Sisa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stokReport as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <code>{{ $item->sparepart->barcode ?? '-' }}</code>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $item->sparepart->nama ?? '-' }}</div>
                                    </td>
                                    <td>{{ $item->toko->alamat ?? '-' }}</td>
                                    <td>
                                        <span class="badge rounded-pill text-bg-light border">
                                            {{ $item->rak->deskripsi ?? 'Belum ditentukan' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold {{ $item->jumlah_sisa <= 5 ? 'text-danger' : 'text-success' }}">
                                            {{ number_format($item->jumlah_sisa, 0, ',', '.') }}
                                        </span>
                                        <span class="small muted">pcs</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Tidak ada data stok yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
