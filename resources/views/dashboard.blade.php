
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Spart-Track</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 28px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px #0000000d;
        }

        .card h3 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #6b7280;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
        }

        .unit {
            font-size: 14px;
            font-weight: normal;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <h1>Spart-Track</h1>
    <p class="subtitle">Dashboard Sistem Inventory Gudang Sparepart</p>

    <div class="grid">
        <div class="card">
            <h3>Total Jenis Sparepart</h3>
            <div class="number">{{ $totalSparepart }}</div>
        </div>

        <div class="card">
            <h3>Total Toko</h3>
            <div class="number">{{ $totalToko }}</div>
        </div>

        <div class="card">
            <h3>Total Stok Seluruh Toko</h3>
            <div class="number">
                {{ $totalStok }} <span class="unit">buah</span>
            </div>
        </div>

        <div class="card">
            <h3>Total Transaksi Pembelian</h3>
            <div class="number">{{ $totalPembelian }}</div>
        </div>

        <div class="card">
            <h3>Total Transaksi Penjualan</h3>
            <div class="number">{{ $totalPenjualan }}</div>
        </div>

        <div class="card">
            <h3>Total Transfer</h3>
            <div class="number">{{ $totalTransfer }}</div>
        </div>
    </div>
</body>
</html>
