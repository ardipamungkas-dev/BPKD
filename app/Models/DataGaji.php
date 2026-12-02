<?php

// namespace App\Models;

// use Illuminate\Support\Facades\Auth;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;
// use Illuminate\Support\Str;

// class DataGaji extends Model
// {
//     use SoftDeletes;

//     protected $fillable = [
//         'uuid',
//         'tgl_gaji',
//         // Identitas Pegawai
//         'nip',
//         'nama',
//         'nik',
//         'npwp',
//         'tgl_lahir',
//         'tipe_jabatan',
//         'nama_jabatan',
//         'eselon',
//         'status_asn',
//         'golongan',
//         'masa_kerja_golongan',
//         'alamat',
//         'status_pernikahan',
//         'jml_istri_suami',
//         'jml_anak',
//         'jml_tanggungan',
//         'pasangan_pns',
//         'nip_pasangan',
        
//         // Bank
//         'kode_bank',
//         'nama_bank',
//         'nomor_rekening',

//         // Gaji & Tunjangan
//         'gapok',
//         'tj_istri_suami',
//         'tj_anak',
//         'tj_keluarga',
//         'tj_jabatan',
//         'tj_fungsional',
//         'tj_fungsional_umum',
//         'tj_beras',
//         'tj_pph',
//         'pembulatan',

//         // Iuran & Potongan
//         'iuran_kes',
//         'iuran_jkk',
//         'iuran_jkm',
//         'iuran_tapera',
//         'iuran_pensiun',
//         'tj_papua',
//         'tj_jht',
//         'pot_iwp',
//         'pot_pph21',
//         'zakat',
//         'bulog',

//         // Total
//         'total_gaji_tunjangan',
//         'total_potongan',
//         'total_ditransfer',

//         // Creator
//         'id_creator',
//         'nama_creator',
//     ];

//     protected static function boot()
//     {
//         parent::boot();

//         static::creating(function ($model) {
//             // Generate UUID otomatis jika kosong
//             if (empty($model->uuid)) {
//                 $model->uuid = (string) Str::uuid();
//             }

//             // Isi data creator secara otomatis dari user yang login
//             if (Auth::check()) {
//                 if (empty($model->id_creator)) {
//                     $model->id_creator = Auth::id();
//                 }
//                 if (empty($model->nama_creator)) {
//                     $model->nama_creator = Auth::user()->name;
//                 }
//             }
//         });
//     }
// }


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DataGaji extends Model
{
    use SoftDeletes;

    protected $table = 'data_gajis';

    // Active fields below follow the normalized Excel headers.
    /* protected $fillable = [
    //     // System
    //     'uuid',
    //     'tgl_gaji',
    //     'id_creator',
    //     'nama_creator',

    //     // Identitas
    //     'nip',
    //     'nama',
    //     'nik',
    //     'npwp',
    //     'tgl_lahir',
    //     'tipe_jabatan',
    //     'nama_jabatan',
    //     'eselon',
    //     'status_asn',
    //     'golongan',
    //     'masa_kerja_golongan',
    //     'alamat',
    //     'status_pernikahan',
    //     'jml_istri_suami',
    //     'jml_anak',
    //     'jml_tanggungan',
    //     'pasangan_pns',
    //     'nip_pasangan',

    //     // Bank
    //     'kode_bank',
    //     'nama_bank',
    //     'nomor_rekening',

    //     // Gaji
    //     'gapok',
    //     'tj_istri_suami',
    //     'tj_anak',
    //     'tj_keluarga',
    //     'tj_jabatan',
    //     'tj_fungsional',
    //     'tj_fungsional_umum',
    //     'tj_beras',
    //     'tj_pph',
    //     'pembulatan',

    //     // Iuran dan potongan
    //     'iuran_kes',
    //     'iuran_jkk',
    //     'iuran_jkm',
    //     'iuran_tapera',
    //     'iuran_pensiun',
    //     'tj_papua',
    //     'tj_jht',
    //     'pot_iwp',
    //     'pot_pph21',
    //     'zakat',
    //     'bulog',

    //     // Total
    //     'total_gaji_tunjangan',
    //     'total_potongan',
    //     'total_ditransfer',
    ]; */
    
    protected $fillable = [
        'uuid',
        'id_skpd',
        'tgl_gaji',
    
        'nip',
        'nama',
        'nik',
        'npwp',
        'tgl_lahir',
    
        'tipe_jabatan',
        'nama_jabatan',
        'eselon',
        'status_asn',
        'golongan',
        'masa_kerja_golongan',
        'alamat',
        'status_pernikahan',
    
        'jumlah_istri_suami',
        'jumlah_anak',
        'jumlah_tanggungan',
    
        'pasangan_pns',
        'nip_pasangan',
    
        'kode_bank',
        'nama_bank',
    
        'nomor_rekening_bank_pegawai',
    
        'gaji_pokok',
    
        'perhitungan_suami_istri',
        'perhitungan_anak',
    
        'tunjangan_keluarga',
        'tunjangan_jabatan',
        'tunjangan_fungsional',
        'tunjangan_fungsional_umum',
        'tunjangan_beras',
        'tunjangan_pph',
        'pembulatan_gaji',
    
        'iuran_jaminan_kesehatan',
        'iuran_jaminan_kecelakaan_kerja',
        'iuran_jaminan_kematian',
        'iuran_simpanan_tapera',
        'iuran_pensiun',
    
        'tunjangan_khusus_papua',
        'tunjangan_jaminan_hari_tua',
    
        'potongan_iwp',
        'potongan_pph_21',
    
        'zakat',
        'bulog',
    
        'jumlah_gaji_dan_tunjangan',
        'jumlah_potongan',
        'jumlah_ditransfer',
    
        'id_creator',
        'nama_creator',
    ];

    protected $casts = [
        'tgl_gaji' => 'date',

        'masa_kerja_golongan' => 'integer',
        'jumlah_istri_suami' => 'integer',
        'jumlah_anak' => 'integer',
        'jumlah_tanggungan' => 'integer',

        'gaji_pokok' => 'float',
        'perhitungan_suami_istri' => 'float',
        'perhitungan_anak' => 'float',
        'tunjangan_keluarga' => 'float',
        'tunjangan_jabatan' => 'float',
        'tunjangan_fungsional' => 'float',
        'tunjangan_fungsional_umum' => 'float',
        'tunjangan_beras' => 'float',
        'tunjangan_pph' => 'float',
        'pembulatan_gaji' => 'float',

        'iuran_jaminan_kesehatan' => 'float',
        'iuran_jaminan_kecelakaan_kerja' => 'float',
        'iuran_jaminan_kematian' => 'float',
        'iuran_simpanan_tapera' => 'float',
        'iuran_pensiun' => 'float',
        'tunjangan_khusus_papua' => 'float',
        'tunjangan_jaminan_hari_tua' => 'float',

        'potongan_iwp' => 'float',
        'potongan_pph_21' => 'float',
        'zakat' => 'float',
        'bulog' => 'float',

        'jumlah_gaji_dan_tunjangan' => 'float',
        'jumlah_potongan' => 'float',
        'jumlah_ditransfer' => 'float',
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
                $model->uuid = (string) Str::uuid();
            }

            if (Auth::check()) {

                if (empty($model->id_creator)) {
                    $model->id_creator = Auth::id();
                }

                if (empty($model->nama_creator)) {
                    $model->nama_creator =
                        Auth::user()->name;
                }
            }

            if (empty($model->nama_creator)) {
                $model->nama_creator = 'System';
            }
        });
    }
}