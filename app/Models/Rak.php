<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    protected $table = 'rak';

    protected $fillable = [
        'deskripsi',
    ];

    public $timestamps = false;

    public function sparepart2toko()
    {
        return $this->hasMany(Sparepart2Toko::class, 'id_rak');
    }
}
