```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Toko - Spart-Track</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        a {
            background: #64748b;
        }

        .error {
            color: #b91c1c;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Toko</h1>
        <p>Masukkan alamat toko baru.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('toko.store') }}" method="POST">
            @csrf

            <label for="alamat">Alamat Toko</label>
            <input
                type="text"
                id="alamat"
                name="alamat"
                value="{{ old('alamat') }}"
                placeholder="Contoh: Jl. Puspowarno Tengah"
                required
            >

            <button type="submit">Simpan Toko</button>
            <a href="{{ route('toko.index') }}">Kembali</a>
        </form>
    </div>
</body>
</html>
```