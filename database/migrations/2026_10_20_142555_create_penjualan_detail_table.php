<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sparepart2toko')->constrained('sparepart2toko');
            $table->foreignId('id_penjualan')->constrained('penjualan')->cascadeOnDelete();
            $table->decimal('harga', 15, 2);
            $table->unsignedInteger('jumlah');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_detail');
    }
};