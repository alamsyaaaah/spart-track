<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SparepartApiController extends Controller
{
    /**
     * Mengambil seluruh data sparepart.
     */
    public function index(): JsonResponse
    {
        try {
            $spareparts = DB::table('sparepart')
                ->select(
                    'id',
                    'barcode',
                    'nama',
                    'deskripsi',
                    'warna',
                    'harga',
                    'merk'
                )
                ->orderBy('nama', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Data sparepart berhasil diambil.',
                'data' => $spareparts,
            ], 200);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sparepart.',
            ], 500);
        }
    }

    /**
     * Mengambil satu sparepart berdasarkan barcode.
     */
    public function showByBarcode(string $barcode): JsonResponse
    {
        $sparepart = Sparepart::query()
            ->where('barcode', $barcode)
            ->first([
                'id',
                'barcode',
                'nama',
                'deskripsi',
                'warna',
                'harga',
                'merk',
            ]);

        if (! $sparepart) {
            return response()->json([
                'success' => false,
                'message' => 'Sparepart dengan barcode tersebut tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data sparepart berhasil diambil.',
            'data' => $sparepart,
        ]);
    }
}
