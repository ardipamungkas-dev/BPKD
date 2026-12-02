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
        Schema::connection('mysql')->create('subkategori', function (Blueprint $table) {
            $table->integer('id')->autoIncrement(); // int(11) & AUTO_INCREMENT
            $table->string('subname', 100)->unique()->nullable(); // Unique key sesuai ikon kunci perak
            $table->timestamps(); // Meng-cover created_at dan updated_at
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::connection('mysql')->dropIfExists('subkategori');
    }
};