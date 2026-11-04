<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class StockApiController extends Controller
{
    /**
     * Mengambil seluruh data stok sparepart
     * berdasarkan toko.
     */
    public function index(): JsonResponse
    {
        try {
            $stocks = DB::table('sparepart2toko')
                ->join(
                    'sparepart',
                    'sparepart2toko.id_sparepart',
                    '=',
                    'sparepart.id'
                )
                ->join(
                    'toko',
                    'sparepart2toko.id_toko',
                    '=',
                    'toko.id'
                )
                ->select(
                    'sparepart2toko.id',
                    'sparepart2toko.id_sparepart',
                    'sparepart2toko.id_toko',
                    'sparepart2toko.jumlah_sisa',
                    'sparepart2toko.id_rak',
                    'sparepart.barcode',
                    'sparepart.nama',
                    'sparepart.deskripsi',
                    'sparepart.warna',
                    'sparepart.harga',
                    'sparepart.merk',
                    'toko.alamat'
                )
                ->orderBy('toko.alamat', 'asc')
                ->orderBy('sparepart.nama', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data stok berhasil diambil.',
                'data' => $stocks,
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data stok.',
            ], 500);
        }
    }
}
