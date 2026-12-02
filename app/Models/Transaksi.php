<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    // Sesuaikan dengan fillable field Anda
    protected $fillable = [
        'tanggal', 'tahun', 'sumberdana', 'subkategori', 
        'pagu', 'nominal', 'keterangan', 'tahapan'
    ];
}