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
        Schema::connection('mysql')->create('pengeluaran', function (Blueprint $table) {
            $table->bigIncrements('id'); // bigint(20) UNSIGNED & AUTO_INCREMENT
            $table->date('tanggal');
            $table->year('tahun')->nullable();
            $table->string('sumberdana', 255)->nullable();
            $table->string('subkategori', 150)->nullable();
            $table->string('no_sp2d', 150)->nullable();
            $table->bigInteger('realisasi')->nullable();
            $table->bigInteger('total_realisasi')->nullable();
            $table->bigInteger('penerimaan')->nullable();
            $table->string('no_spm', 200)->nullable();
            $table->text('keterangan')->nullable();
            $table->string('tb_skpd', 150)->nullable();
            $table->string('tb_keperluan', 150)->nullable();
            $table->string('tgl_pengembalian', 150)->nullable();
            $table->string('tb_nomorsts', 150)->nullable();
            $table->bigInteger('tb_nominalpengembalian')->nullable();
            $table->string('nama_file_pdf', 100)->nullable();
            $table->enum('status', ['sukses', 'gagal', 'waiting'])->default('waiting')->nullable();
            $table->bigInteger('sisa')->nullable();
            $table->string('dinas', 250)->nullable();
            $table->timestamps(); // Meng-cover created_at dan updated_at (timestamp, nullable)
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('pengeluaran');
    }
};