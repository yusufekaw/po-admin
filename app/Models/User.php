<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use HasFactory, HasUlids, Notifiable;

    protected $fillable = ['sdm_id', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    private ?string $perusahaanIdCache = null;

    private bool $perusahaanIdResolved = false;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sdm(): BelongsTo
    {
        return $this->belongsTo(Sdm::class);
    }

    /**
     * Perusahaan milik user ini: sdm -> jabatan -> divisi -> perusahaan.
     *
     * Sengaja pakai query builder (DB::table), BUKAN relasi Eloquent. Model
     * Sdm/Jabatan/Divisi punya global scope yang memanggil accessor ini; kalau
     * accessor ini ikut memuat model-model itu, terjadi rekursi tak berujung.
     * Hasil di-cache per instance supaya tidak query ulang di tiap scope.
     */
    protected function perusahaanId(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->perusahaanIdResolved) {
                $this->perusahaanIdCache = DB::table('sdm')
                    ->join('jabatan', 'jabatan.id', '=', 'sdm.jabatan_id')
                    ->join('divisi', 'divisi.id', '=', 'jabatan.divisi_id')
                    ->where('sdm.id', $this->sdm_id)
                    ->value('divisi.perusahaan_id');
                $this->perusahaanIdResolved = true;
            }

            return $this->perusahaanIdCache;
        });
    }
}
