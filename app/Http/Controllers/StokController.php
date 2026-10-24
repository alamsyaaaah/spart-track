<?php

namespace App\Http\Controllers;

use App\Models\Sparepart2Toko;

class StokController extends Controller
{
    public function index()
    {
        $stok = Sparepart2Toko::with([
            'sparepart',
            'toko',
            'rak'
        ])->orderBy('id', 'desc')->get();

        return view('stok.index', compact('stok'));
    }
}
