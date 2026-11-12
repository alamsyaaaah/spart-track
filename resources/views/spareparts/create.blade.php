
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sparepart - Spart-Track</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; padding: 30px; color: #1f2937; }
        .container { max-width: 650px; margin: auto; background: white; padding: 25px; border-radius: 12px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 6px; border: 1px solid #d1d5db; border-radius: 6px; }
        button, a { display: inline-block; padding: 10px 15px; border: 0; border-radius: 6px; text-decoration: none; cursor: pointer; margin-top: 20px; }
        button { background: #2563eb; color: white; }
        a { background: #e5e7eb; color: #111827; }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
<div class="container">
    <h1>Tambah Sparepart</h1>

    @if($errors->any())
        <ul class="error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('spareparts.store') }}" method="POST">
        @csrf

        <label>Barcode *</label>
        <input type="text" name="barcode" maxlength="50" value="{{ old('barcode') }}" required>

        <label>Nama Sparepart *</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>

        <label>Warna</label>
        <input type="text" name="warna" value="{{ old('warna') }}">

        <label>Harga (Rp) *</label>
        <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}" required>

        <label>Merk</label>
        <input type="text" name="merk" value="{{ old('merk') }}">

        <button type="submit">Simpan Sparepart</button>
        <a href="{{ route('spareparts.index') }}">Kembali</a>
    </form>
</div>
</body>
</html>
