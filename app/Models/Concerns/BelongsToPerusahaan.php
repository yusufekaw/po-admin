<?php

namespace App\Models\Concerns;

use App\Models\Perusahaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Untuk model yang punya kolom perusahaan_id langsung (Divisi, Armada, Trayek,
 * KategoriOperasionalJalan). Otomatis filter query sesuai perusahaan user yang
 * login, dan otomatis isi perusahaan_id saat record baru dibuat (kalau ada
 * user login; saat register, isi perusahaan_id secara eksplisit).
 */
trait BelongsToPerusahaan
{
    protected static function bootBelongsToPerusahaan(): void
    {
        static::addGlobalScope('perusahaan', function (Builder $builder) {
            $perusahaanId = Auth::user()?->perusahaan_id;

            if ($perusahaanId !== null) {
                $builder->where($builder->getModel()->getTable().'.perusahaan_id', $perusahaanId);
            }
        });

        static::creating(function ($model) {
            if (empty($model->perusahaan_id) && $perusahaanId = Auth::user()?->perusahaan_id) {
                $model->perusahaan_id = $perusahaanId;
            }
        });
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }
}
