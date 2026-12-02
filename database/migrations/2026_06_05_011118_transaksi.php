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
        Schema::connection('mysql')->create('transaksi', function (Blueprint $table) {
            $table->bigIncrements('id'); // bigint(20) UNSIGNED & AUTO_INCREMENT
            $table->date('tanggal'); // No nullable
            $table->integer('tahun')->nullable(); // int(11) di phpMyAdmin
            $table->string('sumberdana', 255)->nullable();
            $table->string('subkategori', 150)->nullable();
            $table->bigInteger('pagu')->nullable();
            $table->bigInteger('nominal'); // No nullable sesuai gambar
            $table->text('keterangan')->nullable();
            $table->timestamps(); // Meng-cover created_at dan updated_at
            $table->bigInteger('kolom_silva')->nullable();
            $table->string('sp2d', 150)->nullable();
            $table->bigInteger('sisa_transfer')->nullable();
            $table->string('tahapan', 150)->nullable();
            $table->string('tb_nomorsts', 150)->nullable();
            $table->bigInteger('tb_nominalpengembalian')->nullable();
            $table->string('tgl_pengembalian', 150)->nullable();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('transaksi');
    }
};