<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $fillable = [
        'nama',
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->hasOne(User::class, 'id_pegawai');
    }

    public function rolePegawai()
    {
        return $this->hasMany(RolePegawai::class, 'id_pegawai');
    }

    public function pembelian()
    {
        return $this->hasMany(Pembelian::class, 'id_pegawai');
    }

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_pegawai');
    }

    public function transfer()
    {
        return $this->hasMany(Transfer::class, 'id_pegawai');
    }
}
