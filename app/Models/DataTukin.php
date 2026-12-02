<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataTukin extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'id_skpd',
        'tgl_tukin', // Tambahkan ini untuk periode
        'nip_pegawai',
        'nama_pegawai',
        'nik_pegawai',
        'npwp_pegawai',
        'tanggal_lahir_pegawai',
        'tipe_jabatan',
        'nama_jabatan',
        'eselon',
        'status_asn',
        'golongan',
        'masa_kerja_golongan',
        'ptkp',
        'kategori_tarif_efektif_pajak',
        'alamat',
        'kode_bank',
        'nama_bank',
        'nomor_rekening_bank_pegawai',
        'tpp_beban_kerja',
        'tpp_tempat_bertugas',
        'tpp_kondisi_kerja',
        'tpp_kelangkaan_profesi',
        'tpp_prestasi_kerja',
        'tunjangan_pph',
        'iuran_jaminan_kesehatan',
        'iuran_jaminan_kecelakaan_kerja',
        'iuran_jaminan_kematian',
        'iuran_simpanan_tapera',
        'iuran_pensiun',
        'tunjangan_jaminan_hari_tua',
        'potongan_iwp',
        'potongan_pph_21',
        'zakat',
        'bulog',
        'jumlah_tpp',
        'jumlah_potongan',
        'jumlah_ditransfer',
        'id_creator',
        'nama_creator',
    ];

    public function skpd()
    {
        return $this->belongsTo(Skpd::class, 'id_skpd');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) str()->uuid();
            }

            // Pastikan Auth::user() ada sebelum mengisi creator (menghindari error saat import via CLI/Console)
            if (Auth::check()) {
                if (empty($model->id_creator)) {
                    $model->id_creator = Auth::user()->id;
                }
                if (empty($model->nama_creator)) {
                    $model->nama_creator = Auth::user()->name;
                }
            }
        });
    }
}