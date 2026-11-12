<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::orderBy('id', 'desc')->get();
        $canManageQr = auth()->user()->hasRole('Admin');

        return view('spareparts.index', compact('spareparts', 'canManageQr'));
    }

    public function create()
    {
        return view('spareparts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barcode' => ['required', 'string', 'max:50', 'unique:sparepart,barcode'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'warna' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'merk' => ['nullable', 'string', 'max:255'],
        ]);

        Sparepart::create($data);

        return redirect()
            ->route('spareparts.index')
            ->with('success', 'Data sparepart berhasil ditambahkan.');
    }

    public function edit(Sparepart $sparepart)
    {
        return view('spareparts.edit', compact('sparepart'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $data = $request->validate([
            'barcode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('sparepart', 'barcode')->ignore($sparepart->id),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'warna' => ['nullable', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'merk' => ['nullable', 'string', 'max:255'],
        ]);

        $sparepart->update($data);

        return redirect()
            ->route('spareparts.index')
            ->with('success', 'Data sparepart berhasil diperbarui.');
    }

    public function destroy(Sparepart $sparepart)
    {
        try {
            $sparepart->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('spareparts.index')
                ->with('error', 'Sparepart tidak dapat dihapus karena masih digunakan dalam transaksi atau stok.');
        }

        return redirect()
            ->route('spareparts.index')
            ->with('success', 'Data sparepart berhasil dihapus.');
    }
}
