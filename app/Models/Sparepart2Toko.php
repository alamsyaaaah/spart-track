<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sparepart2Toko extends Model
{
    protected $table = 'sparepart2toko';

    protected $fillable = [
        'id_sparepart',
        'id_toko',
        'jumlah_sisa',
        'id_rak',
    ];

    public $timestamps = false;

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'id_toko');
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class, 'id_rak');
    }

    public function penjualanDetail()
    {
        return $this->hasMany(PenjualanDetail::class, 'id_sparepart2toko');
    }
}
