<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class TokoApiController extends Controller
{
    public function index()
    {
        $tokos = DB::table('toko')
            ->select('id', 'alamat')
            ->orderBy('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data toko berhasil diambil.',
            'data' => $tokos,
        ]);
    }
}