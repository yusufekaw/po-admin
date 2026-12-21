<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, HasUlids, Notifiable;

    protected $fillable = [
        'sdm_id',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            //'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sdm(): BelongsTo
    {
        return $this->belongsTo(Sdm::class);
    }

    public function getPerusahaanID(): ?string
    {
        $sdm = $this->sdm()->with('jabatan.divisi')->first();

        return $sdm?->jabatan?->divisi?->perusahaan_id;
    }

    /**
     * Perusahaan yang "dibawa" user ini, didapat dari sdm.perusahaan_id.
     * Superuser (lintas perusahaan) mengembalikan null, artinya semua
     * global scope perusahaan di model lain otomatis tidak membatasi apa pun.
     */
    /*protected function perusahaanId(): Attribute
    {
        return Attribute::get(function () {
            return $this->sdm()->jabatan()->divisi()->perusahaan_id;
        });
    }*/

    public function getPerusahaanAttribute()
    {
        return $this->sdm?->jabatan?->divisi?->perusahaan;
    }

}
