<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_gajis', function (Blueprint $table) {
            // Pastikan nama kolom lama sesuai yang ada di database saat ini, 
            // dan ubah ke nama baru yang diinginkan.

            if (Schema::hasColumn('data_gajis', 'gapok')) {
                $table->renameColumn('gapok', 'gaji_pokok');
            }
            if (Schema::hasColumn('data_gajis', 'tj_istri_suami')) {
                $table->renameColumn('tj_istri_suami', 'jumlah_istri_suami');
            }
            if (Schema::hasColumn('data_gajis', 'tj_anak')) {
                $table->renameColumn('tj_anak', 'jumlah_anak');
            }
            if (Schema::hasColumn('data_gajis', 'tj_keluarga')) {
                $table->renameColumn('tj_keluarga', 'tunjangan_keluarga');
            }
            if (Schema::hasColumn('data_gajis', 'tj_jabatan')) {
                $table->renameColumn('tj_jabatan', 'tunjangan_jabatan');
            }
            if (Schema::hasColumn('data_gajis', 'tj_fungsional')) {
                $table->renameColumn('tj_fungsional', 'tunjangan_fungsional');
            }
            if (Schema::hasColumn('data_gajis', 'nomor_rekening')) {
                $table->renameColumn('nomor_rekening', 'nomor_rekening_bank_pegawai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('data_gajis', function (Blueprint $table) {
            // Untuk mengembalikan (rollback) jika diperlukan
            if (Schema::hasColumn('data_gajis', 'gaji_pokok')) {
                $table->renameColumn('gaji_pokok', 'gapok');
            }
            if (Schema::hasColumn('data_gajis', 'jumlah_istri_suami')) {
                $table->renameColumn('jumlah_istri_suami', 'tj_istri_suami');
            }
            if (Schema::hasColumn('data_gajis', 'jumlah_anak')) {
                $table->renameColumn('jumlah_anak', 'tj_anak');
            }
            if (Schema::hasColumn('data_gajis', 'tunjangan_keluarga')) {
                $table->renameColumn('tunjangan_keluarga', 'tj_keluarga');
            }
            if (Schema::hasColumn('data_gajis', 'tj_jabatan')) {
                $table->renameColumn('tj_jabatan', 'tj_jabatan');
            }
            if (Schema::hasColumn('data_gajis', 'tj_fungsional')) {
                $table->renameColumn('tj_fungsional', 'tj_fungsional');
            }
            if (Schema::hasColumn('data_gajis', 'nomor_rekening_bank_pegawai')) {
                $table->renameColumn('nomor_rekening_bank_pegawai', 'nomor_rekening');
            }
        });
    }
};