<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi | Spart-Track</title>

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

        .nav-tabs .nav-link {
            color: #687080;
            font-weight: 600;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 10px 18px;
        }

        .nav-tabs .nav-link.active {
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            background: transparent;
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
            <div class="fw-semibold">Data Transaksi</div>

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
            <div class="mb-4">
                <div class="page-title">Riwayat Transaksi</div>
                <p class="muted mb-0">
                    Daftar seluruh transaksi inventaris: Pembelian (masuk), Penjualan (keluar), dan Transfer (pindah stok).
                </p>
            </div>

            <div class="card-custom">
                <!-- Nav Tabs -->
                <ul class="nav nav-tabs mb-4" id="transaksiTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $tipe === 'pembelian' ? 'active' : '' }}" id="pembelian-tab" data-bs-toggle="tab" data-bs-target="#pembelian-pane" type="button" role="tab">
                            <i class="bi bi-cart-plus me-1 text-primary"></i> Pembelian ({{ $pembelian->total() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $tipe === 'penjualan' ? 'active' : '' }}" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan-pane" type="button" role="tab">
                            <i class="bi bi-cart-check me-1 text-success"></i> Penjualan ({{ $penjualan->total() }})
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $tipe === 'transfer' ? 'active' : '' }}" id="transfer-tab" data-bs-toggle="tab" data-bs-target="#transfer-pane" type="button" role="tab">
                            <i class="bi bi-arrow-left-right me-1 text-info"></i> Transfer ({{ $transfer->total() }})
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="transaksiTabContent">
                    <!-- Tab Pembelian -->
                    <div class="tab-pane fade {{ $tipe === 'pembelian' ? 'show active' : '' }}" id="pembelian-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>Waktu</th>
                                        <th>Nama Transaksi</th>
                                        <th>Toko</th>
                                        <th>Pegawai</th>
                                        <th>Detail Sparepart</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pembelian as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $item->waktu ? $item->waktu->format('d M Y, H:i') : '-' }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $item->nama }}</div>
                                                <div class="small muted">{{ $item->deskripsi ?? '-' }}</div>
                                            </td>
                                            <td>{{ $item->toko->alamat ?? '-' }}</td>
                                            <td>{{ $item->pegawai->nama ?? '-' }}</td>
                                            <td>
                                                <ul class="list-unstyled mb-0 small">
                                                    @forelse($item->detailPembelian as $det)
                                                        <li>
                                                            • <strong>{{ $det->sparepart->nama ?? '-' }}</strong>: {{ $det->jumlah }} pcs
                                                            @if($det->harga)
                                                                <span class="muted">(@ Rp {{ number_format($det->harga, 0, ',', '.') }})</span>
                                                            @endif
                                                        </li>
                                                    @empty
                                                        <li class="text-muted">Tidak ada detail</li>
                                                    @endforelse
                                                </ul>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi pembelian.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $pembelian->appends(['tab' => 'pembelian'])->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                    <!-- Tab Penjualan -->
                    <div class="tab-pane fade {{ $tipe === 'penjualan' ? 'show active' : '' }}" id="penjualan-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>Waktu</th>
                                        <th>Nama Transaksi</th>
                                        <th>Toko</th>
                                        <th>Pegawai</th>
                                        <th>Detail Penjualan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualan as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $item->waktu ? $item->waktu->format('d M Y, H:i') : '-' }}</div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $item->nama }}</div>
                                                <div class="small muted">{{ $item->deskripsi ?? '-' }}</div>
                                            </td>
                                            <td>{{ $item->toko->alamat ?? '-' }}</td>
                                            <td>{{ $item->pegawai->nama ?? '-' }}</td>
                                            <td>
                                                <ul class="list-unstyled mb-0 small">
                                                    @forelse($item->detailPenjualan as $det)
                                                        <li>
                                                            • <strong>{{ $det->sparepart2toko->sparepart->nama ?? '-' }}</strong>: {{ $det->jumlah }} pcs
                                                            @if($det->harga)
                                                                <span class="muted">(@ Rp {{ number_format($det->harga, 0, ',', '.') }})</span>
                                                            @endif
                                                        </li>
                                                    @empty
                                                        <li class="text-muted">Tidak ada detail</li>
                                                    @endforelse
                                                </ul>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi penjualan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $penjualan->appends(['tab' => 'penjualan'])->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                    <!-- Tab Transfer -->
                    <div class="tab-pane fade {{ $tipe === 'transfer' ? 'show active' : '' }}" id="transfer-pane" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">No.</th>
                                        <th>Toko Asal</th>
                                        <th>Toko Tujuan</th>
                                        <th>Pegawai</th>
                                        <th>Status</th>
                                        <th>Detail Pindah Barang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transfer as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->tokoAsal->alamat ?? '-' }}</td>
                                            <td>{{ $item->tokoTujuan->alamat ?? '-' }}</td>
                                            <td>{{ $item->pegawai->nama ?? '-' }}</td>
                                            <td>
                                                <span class="badge rounded-pill text-bg-info px-2 py-1">
                                                    {{ $item->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <ul class="list-unstyled mb-0 small">
                                                    @forelse($item->detailTransfer as $det)
                                                        <li>• <strong>{{ $det->sparepart->nama ?? '-' }}</strong>: {{ $det->jumlah_pindah }} pcs</li>
                                                    @empty
                                                        <li class="text-muted">Tidak ada detail</li>
                                                    @endforelse
                                                </ul>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat transfer barang.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $transfer->appends(['tab' => 'transfer'])->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
