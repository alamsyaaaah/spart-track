<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = [
        'id_toko',
        'id_pegawai',
        'nama',
        'waktu',
        'deskripsi',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'waktu' => 'datetime',
        ];
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'id_toko');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(PenjualanDetail::class, 'id_penjualan');
    }
}
