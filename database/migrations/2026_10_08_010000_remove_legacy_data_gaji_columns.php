<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_gajis', function (Blueprint $table) {
            foreach (['jml_istri_suami', 'jml_anak', 'jml_tanggungan'] as $column) {
                if (Schema::hasColumn('data_gajis', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('data_gajis', function (Blueprint $table) {
            if (!Schema::hasColumn('data_gajis', 'jml_istri_suami')) {
                $table->unsignedInteger('jml_istri_suami')->default(0);
            }
            if (!Schema::hasColumn('data_gajis', 'jml_anak')) {
                $table->unsignedInteger('jml_anak')->default(0);
            }
            if (!Schema::hasColumn('data_gajis', 'jml_tanggungan')) {
                $table->unsignedInteger('jml_tanggungan')->default(0);
            }
        });
    }
};