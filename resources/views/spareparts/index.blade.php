
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Sparepart - Spart-Track</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f3f4f6;
            color: #1f2937;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 { margin-top: 0; }

        a, button {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .primary { background: #2563eb; color: white; }
        .edit { background: #f59e0b; color: #111827; }
        .delete { background: #dc2626; color: white; }
        .back { background: #e5e7eb; color: #111827; }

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

        th { background: #f9fafb; }

        .message {
            padding: 12px;
            margin: 15px 0;
            border-radius: 6px;
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions { display: flex; gap: 6px; }
        .actions form { margin: 0; }
        .qr-code { display: block; width: 96px; height: 96px; }
        .qr-actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
<div class="container">
    <a href="{{ route('dashboard') }}" class="back">← Dashboard</a>

    <h1>Data Sparepart</h1>
    <p>Kelola data sparepart gudang.</p>

    <a href="{{ route('spareparts.create') }}" class="primary">
        + Tambah Sparepart
    </a>

    @if(session('success'))
        <div class="message">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="message error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="message error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <table>
        <thead>
        <tr>
            <th>No.</th>
            <th>Barcode</th>
            <th>Nama Sparepart</th>
            <th>Merk</th>
            <th>Warna</th>
            <th>Harga</th>
            @if($canManageQr)
                <th>QR Code</th>
            @endif
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($spareparts as $sparepart)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $sparepart->barcode }}</td>
                <td>{{ $sparepart->nama }}</td>
                <td>{{ $sparepart->merk ?? '-' }}</td>
                <td>{{ $sparepart->warna ?? '-' }}</td>
                <td>Rp {{ number_format($sparepart->harga, 0, ',', '.') }}</td>
                @if($canManageQr)
                    <td>
                        <img
                            class="qr-code"
                            src="{{ route('spareparts.qr.show', $sparepart, false) }}"
                            alt="QR Code {{ $sparepart->barcode }}"
                        >
                        <div class="qr-actions">
                            <a
                                class="back"
                                href="{{ route('spareparts.qr.download', $sparepart, false) }}"
                            >
                                Unduh PNG
                            </a>
                        </div>
                    </td>
                @endif
                <td>
                    <div class="actions">
                        <a class="edit"
                           href="{{ route('spareparts.edit', $sparepart) }}">
                            Edit
                        </a>

                        <form action="{{ route('spareparts.destroy', $sparepart) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus sparepart ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ $canManageQr ? 8 : 7 }}">Belum ada data sparepart.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
