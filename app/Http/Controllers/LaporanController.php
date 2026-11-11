<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Sparepart;
use App\Models\Sparepart2Toko;
use App\Models\Toko;
use App\Models\Transfer;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan inventaris dan transaksi.
     */
    public function index(Request $request)
    {
        $idToko = $request->get('toko_id');

        $tokos = Toko::all();

        $stokQuery = Sparepart2Toko::with(['toko', 'sparepart', 'rak']);
        if ($idToko) {
            $stokQuery->where('id_toko', $idToko);
        }
        $stokReport = $stokQuery->orderBy('jumlah_sisa', 'desc')->get();

        $totalStok = $stokReport->sum('jumlah_sisa');
        $totalItemSparepart = Sparepart::count();
        $totalPembelian = Pembelian::count();
        $totalPenjualan = Penjualan::count();
        $totalTransfer = Transfer::count();

        return view('laporan.index', compact(
            'stokReport',
            'tokos',
            'idToko',
            'totalStok',
            'totalItemSparepart',
            'totalPembelian',
            'totalPenjualan',
            'totalTransfer'
        ));
    }
}
