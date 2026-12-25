<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sdm extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'sdm';

    protected $fillable = ['jabatan_id', 'nama'];

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('jabatan');
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    // Divisi & perusahaan didapat lewat jabatan: $sdm->jabatan->divisi
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function kru(): HasMany
    {
        return $this->hasMany(Kru::class);
    }

    public function setorDiterima(): HasMany
    {
        return $this->hasMany(Setor::class, 'penerima');
    }

    // app/Models/Sdm.php
    public function scopeBukanOwner($query)
    {
        return $query->whereHas('jabatan.divisi', fn ($q) => $q->where('nama', '!=', 'Owner'));
    }
    
}
