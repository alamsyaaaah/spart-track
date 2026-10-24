```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rak - Spart-Track</title>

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
            margin: 15px 0 7px;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Rak</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rak.store') }}" method="POST">
            @csrf

            <label for="deskripsi">Deskripsi Rak</label>
            <input
                type="text"
                id="deskripsi"
                name="deskripsi"
                value="{{ old('deskripsi') }}"
                placeholder="Contoh: Rak A - Oli dan Pelumas"
                required
            >

            <button type="submit">Simpan Rak</button>
            <a href="{{ route('rak.index') }}">Kembali</a>
        </form>
    </div>
</body>
</html>
```