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
        Schema::create('data_gajis', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            
            // 1. Identitas Pegawai (Sesuai Header Excel)
            $table->date('tgl_gaji')->index()->nullable();
            $table->string('nip', 30)->index(); // NIP Pegawai
            $table->string('nama', 150);        // Nama Pegawai
            $table->string('nik', 20)->nullable(); // NIK Pegawai
            $table->string('npwp', 25)->nullable();
            $table->string('tgl_lahir')->nullable(); // String karena format Excel beragam
            $table->string('tipe_jabatan')->nullable();
            $table->string('nama_jabatan')->nullable();
            $table->string('eselon', 10)->nullable();
            $table->string('status_asn')->nullable();
            $table->string('golongan', 10)->nullable();
            $table->integer('masa_kerja_golongan')->default(0);
            $table->text('alamat')->nullable();
            $table->string('status_pernikahan')->nullable();
            $table->integer('jumlah_istri_suami')->default(0);
            $table->integer('jumlah_anak')->default(0);
            $table->integer('jumlah_tanggungan')->default(0);
            $table->string('pasangan_pns')->nullable();
            $table->string('nip_pasangan', 30)->nullable();
            
            // 2. Data Bank
            $table->string('kode_bank', 10)->nullable();
            $table->string('nama_bank')->nullable();
            $table->string('nomor_rekening_bank_pegawai')->nullable();

            // 3. Rincian Gaji & Tunjangan (Double untuk nominal uang)
            $table->double('gaji_pokok')->default(0);
            $table->double('perhitungan_suami_istri')->default(0);
            $table->double('perhitungan_anak')->default(0);
            $table->double('tunjangan_keluarga')->default(0);
            $table->double('tunjangan_jabatan')->default(0);
            $table->double('tunjangan_fungsional')->default(0);
            $table->double('tunjangan_fungsional_umum')->default(0);
            $table->double('tunjangan_beras')->default(0);
            $table->double('tunjangan_pph')->default(0);
            $table->double('pembulatan_gaji')->default(0);
            
            // 4. Iuran & Potongan
            $table->double('iuran_jaminan_kesehatan')->default(0);
            $table->double('iuran_jaminan_kecelakaan_kerja')->default(0);
            $table->double('iuran_jaminan_kematian')->default(0);
            $table->double('iuran_simpanan_tapera')->default(0);
            $table->double('iuran_pensiun')->default(0);
            $table->double('tunjangan_khusus_papua')->default(0);
            $table->double('tunjangan_jaminan_hari_tua')->default(0);
            $table->double('potongan_iwp')->default(0);
            $table->double('potongan_pph_21')->default(0);
            $table->double('zakat')->default(0);
            $table->double('bulog')->default(0);

            // 5. Total Akhir
            $table->double('jumlah_gaji_dan_tunjangan')->default(0);
            $table->double('jumlah_potongan')->default(0);
            $table->double('jumlah_ditransfer')->default(0);

            // Meta Data Sistem
            $table->foreignId('id_creator')->nullable();
            $table->string('nama_creator')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk mempercepat pencarian tabel
            $table->index(['tgl_gaji', 'nip']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_gajis');
    }
};