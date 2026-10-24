<?php

namespace App\Http\Controllers;

use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class RakController extends Controller
{
    public function index()
    {
        $raks = Rak::orderBy('id', 'desc')->get();

        return view('rak.index', compact('raks'));
    }

    public function create()
    {
        return view('rak.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:255'],
        ]);

        Rak::create($data);

        return redirect()
            ->route('rak.index')
            ->with('success', 'Data rak berhasil ditambahkan.');
    }

    public function edit(Rak $rak)
    {
        return view('rak.edit', compact('rak'));
    }

    public function update(Request $request, Rak $rak)
    {
        $data = $request->validate([
            'deskripsi' => ['required', 'string', 'max:255'],
        ]);

        $rak->update($data);

        return redirect()
            ->route('rak.index')
            ->with('success', 'Data rak berhasil diperbarui.');
    }

    public function destroy(Rak $rak)
    {
        try {
            $rak->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('rak.index')
                ->with('error', 'Rak tidak dapat dihapus karena masih digunakan oleh data stok.');
        }

        return redirect()
            ->route('rak.index')
            ->with('success', 'Data rak berhasil dihapus.');
    }
}
