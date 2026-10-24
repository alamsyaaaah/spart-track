<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pembelian')->constrained('pembelian')->cascadeOnDelete();
            $table->foreignId('id_sparepart')->constrained('sparepart');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga', 15, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembelian');
    }
};