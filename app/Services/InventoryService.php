<?php

namespace App\Services;

use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Sparepart2Toko;
use App\Models\Transfer;
use App\Models\DetailTransfer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /**
     * Mencatat pembelian dan menambah stok.
     */
    public function pembelian(array $data, array $items): Pembelian
    {
        $pembelian = DB::transaction(function () use ($data, $items) {
            $pembelian = Pembelian::create($data);

            foreach ($items as $item) {
                DetailPembelian::create([
                    'id_pembelian' => $pembelian->id,
                    'id_sparepart' => $item['id_sparepart'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                ]);

                Log::info('Pembelian: mencari stok untuk ditambahkan.', [
                    'id_pembelian' => $pembelian->id,
                    'id_toko' => $data['id_toko'],
                    'id_sparepart' => $item['id_sparepart'],
                    'jumlah' => $item['jumlah'],
                ]);

                $stok = Sparepart2Toko::firstOrCreate(
                    [
                        'id_toko' => $data['id_toko'],
                        'id_sparepart' => $item['id_sparepart'],
                    ],
                    [
                        'jumlah_sisa' => 0,
                        'id_rak' => null,
                    ]
                );

                $stok = Sparepart2Toko::whereKey($stok->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                Log::info('Pembelian: stok ditemukan dan dikunci.', [
                    'id_pembelian' => $pembelian->id,
                    'id_sparepart2toko' => $stok->id,
                    'jumlah_sisa_sebelum_increment' => $stok->jumlah_sisa,
                ]);

                $stok->increment('jumlah_sisa', $item['jumlah']);
                $stok->refresh();

                Log::info('Pembelian: stok setelah increment.', [
                    'id_pembelian' => $pembelian->id,
                    'id_sparepart2toko' => $stok->id,
                    'jumlah_sisa_setelah_increment' => $stok->jumlah_sisa,
                ]);
            }

            return $pembelian;
        });

        Log::info('Pembelian: transaksi selesai berhasil.', [
            'id_pembelian' => $pembelian->id,
            'status' => 'berhasil',
        ]);

        return $pembelian;
    }

    /**
     * Mencatat penjualan dan mengurangi stok.
     */
    public function penjualan(array $data, array $items): Penjualan
    {
        return DB::transaction(function () use ($data, $items) {
            $penjualan = Penjualan::create($data);

            foreach ($items as $item) {
                $stok = Sparepart2Toko::whereKey(
                    $item['id_sparepart2toko']
                )->lockForUpdate()->firstOrFail();

                if ((int) $stok->id_toko !== (int) $data['id_toko']) {
                    throw ValidationException::withMessages([
                        'stok' => 'Sparepart bukan milik toko penjualan.',
                    ]);
                }

                if ($item['jumlah'] < 1 ||
                    $stok->jumlah_sisa < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok tidak mencukupi untuk penjualan.',
                    ]);
                }

                PenjualanDetail::create([
                    'id_sparepart2toko' => $stok->id,
                    'id_penjualan' => $penjualan->id,
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                ]);

                $stok->decrement('jumlah_sisa', $item['jumlah']);
            }

            return $penjualan;
        });
    }

    /**
     * Memindahkan stok antartoko dan mencatat transfer.
     */
    public function transfer(array $data, array $items): Transfer
    {
        if ($data['id_toko_asal'] == $data['id_toko_tujuan']) {
            throw ValidationException::withMessages([
                'id_toko_tujuan' => 'Toko asal dan tujuan harus berbeda.',
            ]);
        }

        return DB::transaction(function () use ($data, $items) {
            $transfer = Transfer::create(array_merge($data, [
                'status' => 'Selesai',
            ]));

            foreach ($items as $item) {
                if ($item['jumlah_pindah'] < 1) {
                    throw ValidationException::withMessages([
                        'jumlah_pindah' => 'Jumlah transfer minimal 1.',
                    ]);
                }

                $stokAsal = Sparepart2Toko::where(
                    'id_toko',
                    $data['id_toko_asal']
                )->where(
                    'id_sparepart',
                    $item['id_sparepart']
                )->lockForUpdate()->first();

                if (!$stokAsal ||
                    $stokAsal->jumlah_sisa < $item['jumlah_pindah']) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok toko asal tidak mencukupi.',
                    ]);
                }

                DetailTransfer::create([
                    'id_transfer' => $transfer->id,
                    'jumlah_pindah' => $item['jumlah_pindah'],
                    'id_sparepart' => $item['id_sparepart'],
                ]);

                $stokAsal->decrement(
                    'jumlah_sisa',
                    $item['jumlah_pindah']
                );

                $stokTujuan = Sparepart2Toko::firstOrCreate(
                    [
                        'id_toko' => $data['id_toko_tujuan'],
                        'id_sparepart' => $item['id_sparepart'],
                    ],
                    [
                        'jumlah_sisa' => 0,
                        'id_rak' => null,
                    ]
                );

                $stokTujuan = Sparepart2Toko::whereKey($stokTujuan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $stokTujuan->increment(
                    'jumlah_sisa',
                    $item['jumlah_pindah']
                );
            }

            return $transfer;
        });
    }
}
