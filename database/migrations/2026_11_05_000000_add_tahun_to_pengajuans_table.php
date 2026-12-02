<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('pengajuans', 'tahun')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->unsignedSmallInteger('tahun')->nullable()->after('nama_bulan');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengajuans', 'tahun')) {
            Schema::table('pengajuans', function (Blueprint $table) {
                $table->dropColumn('tahun');
            });
        }
    }
};
