<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTransfer extends Model
{
    protected $table = 'detail_transfer';

    protected $fillable = [
        'id_transfer',
        'jumlah_pindah',
        'id_sparepart',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'jumlah_pindah' => 'integer',
        ];
    }

    public function transfer()
    {
        return $this->belongsTo(Transfer::class, 'id_transfer');
    }

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class, 'id_sparepart');
    }
}
