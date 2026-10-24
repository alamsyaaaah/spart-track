<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index()
    {
        $tokos = Toko::orderBy('id', 'desc')->get();

        return view('toko.index', compact('tokos'));
    }

    public function create()
    {
        return view('toko.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        Toko::create($data);

        return redirect()
            ->route('toko.index')
            ->with('success', 'Data toko berhasil ditambahkan.');
    }

    public function edit(Toko $toko)
    {
        return view('toko.edit', compact('toko'));
    }

    public function update(Request $request, Toko $toko)
    {
        $data = $request->validate([
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $toko->update($data);

        return redirect()
            ->route('toko.index')
            ->with('success', 'Data toko berhasil diperbarui.');
    }

    public function destroy(Toko $toko)
    {
        try {
            $toko->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('toko.index')
                ->with('error', 'Toko tidak dapat dihapus karena masih digunakan oleh stok atau transaksi.');
        }

        return redirect()
            ->route('toko.index')
            ->with('success', 'Data toko berhasil dihapus.');
    }
}
