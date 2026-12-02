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
        Schema::connection('mysql')->create('tb_sts', function (Blueprint $table) {
            $table->bigIncrements('id'); // bigint(20) UNSIGNED & AUTO_INCREMENT
            $table->date('tanggal')->nullable();
            $table->string('tb_nomorsts', 150)->nullable();
            $table->string('tb_skpd', 150)->nullable();
            $table->string('sumberdana', 255)->nullable();
            $table->string('tb_nosp2d', 100)->nullable();
            $table->bigInteger('nominal')->nullable();
            $table->string('keterangan', 210)->nullable();
            $table->string('user', 250)->nullable();
            $table->timestamps(); // Meng-cover created_at dan updated_at
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('tb_sts');
    }
};