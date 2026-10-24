
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Inventaris - Spart-Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            background: #e5e7eb;
            color: #111827;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f9fafb;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ route('dashboard') }}" class="button">
        ← Dashboard
    </a>

    <h1>Stok Inventaris</h1>
    <p>Daftar stok sparepart pada setiap toko.</p>

    <table>
        <thead>
        <tr>
            <th>No.</th>
            <th>Barcode</th>
            <th>Nama Sparepart</th>
            <th>Toko</th>
            <th>Jumlah Stok</th>
            <th>Rak</th>
        </tr>
        </thead>

        <tbody>
        @forelse($stok as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->sparepart->barcode ?? '-' }}</td>
                <td>{{ $item->sparepart->nama ?? '-' }}</td>
                <td>{{ $item->toko->alamat ?? '-' }}</td>
                <td>{{ $item->jumlah_sisa }} buah</td>
                <td>{{ $item->rak->deskripsi ?? 'Belum ditentukan' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada data stok inventaris.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
