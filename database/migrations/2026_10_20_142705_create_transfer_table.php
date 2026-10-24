<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pegawai')->constrained('pegawai');
            $table->foreignId('id_toko_asal')->constrained('toko');
            $table->foreignId('id_toko_tujuan')->constrained('toko');
            $table->string('status', 30);
            $table->string('lokasi_terakhir')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer');
    }
};