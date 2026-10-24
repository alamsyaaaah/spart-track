<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transfer extends Model
{
    protected $table = 'transfer';

    protected $fillable = [
        'id_pegawai',
        'id_toko_asal',
        'id_toko_tujuan',
        'status',
        'lokasi_terakhir',
    ];

    public $timestamps = false;

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function tokoAsal()
    {
        return $this->belongsTo(Toko::class, 'id_toko_asal');
    }

    public function tokoTujuan()
    {
        return $this->belongsTo(Toko::class, 'id_toko_tujuan');
    }

    public function detailTransfer()
    {
        return $this->hasMany(DetailTransfer::class, 'id_transfer');
    }
}
