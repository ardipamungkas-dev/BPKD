<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('data_gajis', 'jumlah_tanggungan')) {
            Schema::table('data_gajis', function (Blueprint $table) {
                $table->unsignedInteger('jumlah_tanggungan')->default(0)->after('jumlah_anak');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('data_gajis', 'jumlah_tanggungan')) {
            Schema::table('data_gajis', function (Blueprint $table) {
                $table->dropColumn('jumlah_tanggungan');
            });
        }
    }
};