<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $renames = [
            'gaji_pokok' => 'gapok',
            'jumlah_istri_suami' => 'jml_istri_suami',
            'jumlah_anak' => 'jml_anak',
            'nomor_rekening' => 'nomor_rekening_bank_pegawai',
            'tj_istri_suami' => 'perhitungan_suami_istri',
            'tj_anak' => 'perhitungan_anak',
            'tj_keluarga' => 'tunjangan_keluarga',
            'tj_jabatan' => 'tunjangan_jabatan',
            'tj_fungsional' => 'tunjangan_fungsional',
            'tj_fungsional_umum' => 'tunjangan_fungsional_umum',
            'tj_beras' => 'tunjangan_beras',
            'tj_pph' => 'tunjangan_pph',
            'pembulatan' => 'pembulatan_gaji',
            'iuran_kes' => 'iuran_jaminan_kesehatan',
            'iuran_jkk' => 'iuran_jaminan_kecelakaan_kerja',
            'iuran_jkm' => 'iuran_jaminan_kematian',
            'iuran_tapera' => 'iuran_simpanan_tapera',
            'tj_papua' => 'tunjangan_khusus_papua',
            'tj_jht' => 'tunjangan_jaminan_hari_tua',
            'pot_iwp' => 'potongan_iwp',
            'pot_pph21' => 'potongan_pph_21',
            'total_gaji_tunjangan' => 'jumlah_gaji_dan_tunjangan',
            'total_potongan' => 'jumlah_potongan',
            'total_ditransfer' => 'jumlah_ditransfer',
        ];

        Schema::table('data_gajis', function (Blueprint $table) use ($renames) {
            foreach ($renames as $from => $to) {
                if (Schema::hasColumn('data_gajis', $from) && !Schema::hasColumn('data_gajis', $to)) {
                    $table->renameColumn($from, $to);
                }
            }
        });
    }

    public function down(): void {}
};