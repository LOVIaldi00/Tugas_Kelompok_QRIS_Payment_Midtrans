<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stokBarang', function (Blueprint $table) {
            $table->id();
            $table->string('namaBarang');
            $table->string('kodeBarang')->unique(); // Kode unik untuk setiap barang
            $table->decimal('hargaBarang', 10, 2);
            $table->string('supplier', 50)->nullable(); // Nama supplier barang dan varchar 50 karakter
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stokBarang');

    }
};
