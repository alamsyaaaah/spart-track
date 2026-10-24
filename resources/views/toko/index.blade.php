```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Toko - Spart-Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            margin-top: 0;
            color: #243447;
        }

        .button {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back {
            background: #64748b;
        }

        .edit {
            background: #f59e0b;
        }

        .delete {
            background: #dc2626;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e9eef5;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Toko</h1>
        <p>Kelola daftar toko yang digunakan dalam sistem inventaris Spart-Track.</p>

        <a href="{{ route('dashboard') }}" class="button back">
            Kembali ke Dashboard
        </a>

        <a href="{{ route('toko.create') }}" class="button">
            + Tambah Toko
        </a>

        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Toko</th>
                    <th>Alamat Toko</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tokos as $toko)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $toko->id }}</td>
                        <td>{{ $toko->alamat }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('toko.edit', $toko->id) }}"
                                   class="button edit">
                                    Edit
                                </a>

                                <form action="{{ route('toko.destroy', $toko->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data toko ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="button delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data toko.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
```