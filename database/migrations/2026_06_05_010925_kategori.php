<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration ke database Si Monet.
     */
    public function up(): void
    {
        // TRICK: Gunakan connection('mysql_monet') agar tabel dibuat di DB Si Monet
        Schema::connection('mysql')->create('kategori', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('kategori')->nullable();
            $blueprint->string('jenis');
            $blueprint->string('dinas')->nullable();
            $blueprint->timestamps(); // Ini otomatis membuat created_at dan updated_at
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('kategori');
    }
};