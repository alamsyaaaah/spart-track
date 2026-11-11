<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Penjualan;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Tampilkan data seluruh transaksi (Pembelian, Penjualan, Transfer).
     */
    public function index(Request $request)
    {
        $tipe = $request->get('tab', 'pembelian');

        $pembelian = Pembelian::with(['toko', 'pegawai', 'detailPembelian.sparepart'])
            ->orderBy('waktu', 'desc')
            ->paginate(15, ['*'], 'pembelian_page');

        $penjualan = Penjualan::with(['toko', 'pegawai', 'detailPenjualan.sparepart2toko.sparepart'])
            ->orderBy('waktu', 'desc')
            ->paginate(15, ['*'], 'penjualan_page');

        $transfer = Transfer::with(['tokoAsal', 'tokoTujuan', 'pegawai', 'detailTransfer.sparepart'])
            ->orderBy('id', 'desc')
            ->paginate(15, ['*'], 'transfer_page');

        return view('transaksi.index', compact('pembelian', 'penjualan', 'transfer', 'tipe'));
    }
}
