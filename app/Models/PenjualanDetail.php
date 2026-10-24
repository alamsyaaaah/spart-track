<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';

    protected $fillable = [
        'id_sparepart2toko',
        'id_penjualan',
        'harga',
        'jumlah',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'jumlah' => 'integer',
        ];
    }

    public function sparepart2toko()
    {
        return $this->belongsTo(Sparepart2Toko::class, 'id_sparepart2toko');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }
}
