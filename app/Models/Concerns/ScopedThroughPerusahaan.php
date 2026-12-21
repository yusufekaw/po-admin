<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Untuk model yang TIDAK punya perusahaan_id langsung, tapi terikat perusahaan
 * lewat relasi berjenjang (mis. Rute -> Trayek -> Perusahaan). Cukup panggil
 * static::scopeToPerusahaanVia('nama_relasi') di method booted() model tsb.
 * Relasi tujuan harus mengarah ke model yang juga sudah ter-scope perusahaan.
 */
trait ScopedThroughPerusahaan
{
    protected static function scopeToPerusahaanVia(string $relation): void
    {
        static::addGlobalScope('perusahaan', function (Builder $builder) use ($relation) {
            if (Auth::user()?->perusahaanID !== null) {
                $builder->whereHas($relation);
            }
        });
    }
}
