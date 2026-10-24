<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rak - Spart-Track</title>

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
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Rak</h1>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rak.update', $rak->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="deskripsi">Deskripsi Rak</label>
            <input
                type="text"
                id="deskripsi"
                name="deskripsi"
                value="{{ old('deskripsi', $rak->deskripsi) }}"
                required
            >

            <button type="submit">Simpan Perubahan</button>
            <a href="{{ route('rak.index') }}">Kembali</a>
        </form>
    </div>
</body>
</html>