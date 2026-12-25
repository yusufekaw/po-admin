<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Untuk model yang TIDAK punya perusahaan_id langsung, tapi terikat perusahaan
 * lewat relasi berjenjang (mis. Sdm -> Jabatan -> Divisi -> Perusahaan).
 * Panggil static::scopeToPerusahaanVia('nama_relasi') di method booted().
 * Relasi tujuan harus mengarah ke model yang juga sudah ter-scope perusahaan.
 */
trait ScopedThroughPerusahaan
{
    protected static function scopeToPerusahaanVia(string $relation): void
    {
        static::addGlobalScope('perusahaan', function (Builder $builder) use ($relation) {
            if (Auth::user()?->perusahaan_id !== null) {
                $builder->whereHas($relation);
            }
        });
    }
}
