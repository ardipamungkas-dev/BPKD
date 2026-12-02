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
        Schema::create('data_tukins', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->date('tgl_tukin')->index()->nullable(); // Kolom tambahan untuk periode laporan

            // Identitas (Sesuai Header Excel)
            $table->string('nip_pegawai', 30)->index();
            $table->string('nama_pegawai', 150);
            $table->string('nik_pegawai', 25)->nullable();
            $table->string('npwp_pegawai', 25)->nullable();
            $table->string('tanggal_lahir_pegawai')->nullable();
            $table->string('tipe_jabatan')->nullable();
            $table->string('nama_jabatan')->nullable();
            $table->string('eselon', 20)->nullable();
            $table->string('status_asn', 50)->nullable();
            $table->string('golongan', 20)->nullable();
            $table->integer('masa_kerja_golongan')->default(0);
            $table->text('alamat')->nullable(); // Diubah ke text karena berisi alamat

            // Bank
            $table->string('kode_bank', 20)->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('nomor_rekening_bank_pegawai')->nullable(); // Diubah ke string agar nol di depan tidak hilang

            // Nominal TPP (Gunakan Double untuk perhitungan uang)
            $table->double('tpp_beban_kerja')->default(0);
            $table->double('tpp_tempat_bertugas')->default(0);
            $table->double('tpp_kondisi_kerja')->default(0);
            $table->double('tpp_kelangkaan_profesi')->default(0);
            $table->double('tpp_prestasi_kerja')->default(0);
            $table->double('tunjangan_pph')->default(0);

            // Potongan & Iuran
            $table->double('iuran_jaminan_kesehatan')->default(0);
            $table->double('iuran_jaminan_kecelakaan_kerja')->default(0);
            $table->double('iuran_simpanan_tapera')->default(0);
            $table->double('iuran_pensiun')->default(0);
            $table->double('tunjangan_jaminan_hari_tua')->default(0);
            $table->double('potongan_iwp')->default(0);
            $table->double('potongan_pph_21')->default(0);
            $table->double('zakat')->default(0);
            $table->double('bulog')->default(0);

            // Total
            $table->double('jumlah_tpp')->default(0);
            $table->double('jumlah_potongan')->default(0);
            $table->double('jumlah_ditransfer')->default(0); // Sesuai header: "jumlah di transfer"

            // Meta Data
            $table->foreignId('id_creator')->nullable();
            $table->string('nama_creator')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index tambahan untuk kecepatan pencarian
            $table->index(['tgl_tukin', 'nip_pegawai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_tukins');
    }
};