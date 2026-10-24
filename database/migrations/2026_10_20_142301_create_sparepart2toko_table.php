<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart2toko', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_sparepart')->constrained('sparepart');
            $table->foreignId('id_toko')->constrained('toko');
            $table->unsignedInteger('jumlah_sisa')->default(0);
            $table->foreignId('id_rak')->nullable()->constrained('rak')->nullOnDelete();

            $table->unique(['id_toko', 'id_sparepart']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart2toko');
    }
};