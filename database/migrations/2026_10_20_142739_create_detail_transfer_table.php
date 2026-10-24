<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transfer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_transfer')->constrained('transfer')->cascadeOnDelete();
            $table->unsignedInteger('jumlah_pindah');
            $table->foreignId('id_sparepart')->constrained('sparepart');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transfer');
    }
};