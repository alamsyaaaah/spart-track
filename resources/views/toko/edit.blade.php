```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Toko - Spart-Track</title>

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
            background: #f59e0b;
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
        <h1>Edit Toko</h1>
        <p>Perbarui alamat toko yang dipilih.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('toko.update', $toko->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="alamat">Alamat Toko</label>
            <input
                type="text"
                id="alamat"
                name="alamat"
                value="{{ old('alamat', $toko->alamat) }}"
                required
            >

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('toko.index') }}">Kembali</a>
        </form>
    </div>
</body>
</html>
```