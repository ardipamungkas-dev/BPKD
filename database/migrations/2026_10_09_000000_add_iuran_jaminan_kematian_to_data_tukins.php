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
        Schema::table('data_tukins', function (Blueprint $table) {
            if (!Schema::hasColumn('data_tukins', 'iuran_jaminan_kematian')) {
                $table->double('iuran_jaminan_kematian')->default(0)->after('iuran_jaminan_kecelakaan_kerja');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_tukins', function (Blueprint $table) {
            if (Schema::hasColumn('data_tukins', 'iuran_jaminan_kematian')) {
                $table->dropColumn('iuran_jaminan_kematian');
            }
        });
    }
};
