<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $renames = [
            'jml_istri_suami' => 'jumlah_istri_suami',
            'jml_anak' => 'jumlah_anak',
            'gapok' => 'gaji_pokok',
        ];

        Schema::table('data_gajis', function (Blueprint $table) use ($renames) {
            foreach ($renames as $from => $to) {
                if (Schema::hasColumn('data_gajis', $from) && !Schema::hasColumn('data_gajis', $to)) {
                    $table->renameColumn($from, $to);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('data_gajis', function (Blueprint $table) {
            if (Schema::hasColumn('data_gajis', 'jumlah_istri_suami')) {
                $table->renameColumn('jumlah_istri_suami', 'jml_istri_suami');
            }
            if (Schema::hasColumn('data_gajis', 'jumlah_anak')) {
                $table->renameColumn('jumlah_anak', 'jml_anak');
            }
            if (Schema::hasColumn('data_gajis', 'gaji_pokok')) {
                $table->renameColumn('gaji_pokok', 'gapok');
            }
        });
    }
};