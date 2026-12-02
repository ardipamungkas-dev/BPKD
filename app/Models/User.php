<?php

namespace App\Models;

use App\Models\Skpd;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'id_skpd',

        'name',
        'nip',
        'jabatan',

        'username',
        'email',
        'password',

        'id_creator',
        'nama_creator',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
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

    public function getIdSkpdAttribute($value)
    {
        $identity = strtolower(implode(' ', [
            (string) ($this->getAttribute('name') ?? ''),
            (string) ($this->getAttribute('username') ?? ''),
            (string) ($this->getAttribute('email') ?? ''),
        ]));

        if (str_contains($identity, 'nanggeleng')) {
            $skpdId = Skpd::where('nama_skpd', 'Kelurahan Nanggeleng')->value('id');
            if ($skpdId) {
                return $skpdId;
            }
        }

        return $value;
    }

    public function skpd()
    {
        return $this->belongsTo(Skpd::class, 'id_skpd', 'id');
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->hasRole(['MeGGi', 'Administrator']);
    }

    public function getIsOperatorAttribute(): bool
    {
        return $this->hasRole(['Operator']);
    }

    public function getIsVerifikatorAttribute(): bool
    {
        return $this->hasRole(['Verifikator']);
    }

    public function getIsValidatorAttribute(): bool
    {
        return $this->hasRole(['Validator']);
    }
}
