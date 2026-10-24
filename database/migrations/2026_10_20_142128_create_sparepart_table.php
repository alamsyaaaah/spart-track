<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sparepart', function (Blueprint $table) {
            $table->id();
            $table->string('barcode', 50)->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->string('warna')->nullable();
            $table->decimal('harga', 15, 2);
            $table->string('merk')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sparepart');
    }
};