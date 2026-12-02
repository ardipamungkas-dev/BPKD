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
        Schema::connection('mysql')->create('peng_skpd', function (Blueprint $table) {
            $table->bigIncrements('id'); // bigint(20) UNSIGNED & AUTO_INCREMENT
            $table->date('tanggal')->nullable();
            $table->bigInteger('tahun')->nullable(); // Sesuai tipe bigint(20) di phpMyAdmin Anda
            $table->string('skpd', 200)->nullable();
            $table->string('sumberdana', 255)->nullable();
            $table->string('subkategori', 200)->nullable();
            $table->string('no_spm', 200)->nullable();
            $table->bigInteger('realisasi')->nullable();
            $table->string('keterangan', 300)->nullable();
            $table->enum('posting', ['0', '1'])->default('0')->nullable();
            $table->enum('status', ['0', '1'])->default('0'); // No nullable (Required) sesuai gambar
            $table->timestamps(); // Meng-cover created_at dan updated_at
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('peng_skpd');
    }
};