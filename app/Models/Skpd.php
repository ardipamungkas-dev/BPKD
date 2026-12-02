<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Skpd extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'kode_skpd',
        'nama_skpd',
        'kode_kelompok_skpd',
        'nama_kelompok_skpd',
        'tingkat',
        'id_creator',
        'nama_creator',
    ];


    protected $hidden = [
        'id',
        'id_creator',
    ];

    public function dataGajis()
    {
        return $this->hasMany(DataGaji::class, 'id_skpd');
    }

    public function dataTukins()
    {
        return $this->hasMany(DataTukin::class, 'id_skpd');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_skpd');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'id_skpd');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) str()->uuid();
            }

            if (empty($model->id_creator) && empty($model->nama_creator) && Auth::check()) {
                $model->id_creator = Auth::user()->id;
                $model->nama_creator = Auth::user()->name;
            }
        });
    }
}
