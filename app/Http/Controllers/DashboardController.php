<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\Sparepart2Toko;
use App\Models\Toko;
use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Transfer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSparepart = Sparepart::count();
        $totalToko = Toko::count();
        $totalStok = Sparepart2Toko::sum('jumlah_sisa');
        $totalPembelian = Pembelian::count();
        $totalPenjualan = Penjualan::count();
        $totalTransfer = Transfer::count();

        return view('dashboard', compact(
            'totalSparepart',
            'totalToko',
            'totalStok',
            'totalPembelian',
            'totalPenjualan',
            'totalTransfer'
        ));
    }
}
