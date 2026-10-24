<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    protected $table = 'toko';

    protected $fillable = [
        'alamat',
    ];

    public $timestamps = false;

    public function sparepart2toko()
    {
        return $this->hasMany(Sparepart2Toko::class, 'id_toko');
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'id_toko');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_toko');
    }

    public function transferAsal()
    {
        return $this->hasMany(Transfer::class, 'id_toko_asal');
    }

    public function transferTujuan()
    {
        return $this->hasMany(Transfer::class, 'id_toko_tujuan');
    }
}
