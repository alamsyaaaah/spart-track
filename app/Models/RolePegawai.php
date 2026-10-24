<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePegawai extends Model
{
    protected $table = 'role_pegawai';

    protected $fillable = [
        'id_pegawai',
        'id_role',
    ];

    public $timestamps = false;

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }
}
