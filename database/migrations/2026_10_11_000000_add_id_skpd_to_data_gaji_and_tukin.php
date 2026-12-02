<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['data_gajis', 'data_tukins'] as $tableName) {
            if (!Schema::hasColumn($tableName, 'id_skpd')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('id_skpd')->nullable()->after('uuid')->index();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['data_gajis', 'data_tukins'] as $tableName) {
            if (Schema::hasColumn($tableName, 'id_skpd')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('id_skpd');
                });
            }
        }
    }
};
