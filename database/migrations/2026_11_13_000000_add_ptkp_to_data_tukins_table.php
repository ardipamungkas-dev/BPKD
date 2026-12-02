<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_tukins', function (Blueprint $table) {
            $table->string('ptkp', 20)->nullable()->after('masa_kerja_golongan');
            $table->string('kategori_tarif_efektif_pajak', 20)->nullable()->after('ptkp');
        });
    }

    public function down(): void
    {
        Schema::table('data_tukins', function (Blueprint $table) {
            $table->dropColumn(['ptkp', 'kategori_tarif_efektif_pajak']);
        });
    }
};
