<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PembelianApiController extends Controller
{
    public function store(
        Request $request,
        InventoryService $inventoryService
    ): JsonResponse {
        $validated = $request->validate([
            'id_toko' => ['required', 'integer', 'exists:toko,id'],
            'waktu' => ['required', 'date'],
            'deskripsi' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_sparepart' => [
                'required',
                'integer',
                'exists:sparepart,id',
            ],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.harga' => ['required', 'numeric', 'min:0'],
        ]);

        $idPegawai = $request->user()->id_pegawai;

        if ($idPegawai === null) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak terhubung dengan data pegawai.',
            ], 422);
        }

        $waktu = Carbon::parse($validated['waktu']);
        $data = [
            'id_toko' => $validated['id_toko'],
            'id_pegawai' => $idPegawai,
            'nama' => 'Pembelian ' . $waktu->format('d-m-Y H:i'),
            'waktu' => $validated['waktu'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        $items = array_map(
            static fn (array $item): array => [
                'id_sparepart' => $item['id_sparepart'],
                'jumlah' => $item['jumlah'],
                'harga' => $item['harga'],
            ],
            $validated['items']
        );

        $pembelian = $inventoryService->pembelian($data, $items);

        return response()->json([
            'success' => true,
            'message' => 'Pembelian berhasil disimpan.',
            'data' => [
                'id' => $pembelian->id,
                'nama' => $pembelian->nama,
                'waktu' => $pembelian->waktu,
            ],
        ], 201);
    }
}
