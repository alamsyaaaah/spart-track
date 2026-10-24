<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    protected $table = 'sparepart';

    protected $fillable = [
        'barcode',
        'nama',
        'deskripsi',
        'warna',
        'harga',
        'merk',
    ];

    public $timestamps = false;

    public function sparepart2toko()
    {
        return $this->hasMany(Sparepart2Toko::class, 'id_sparepart');
    }

    public function detailPembelian()
    {
        return $this->hasMany(DetailPembelian::class, 'id_sparepart');
    }

    public function detailTransfer()
    {
        return $this->hasMany(DetailTransfer::class, 'id_sparepart');
    }
}
