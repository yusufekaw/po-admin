<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rute extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'rute';

    protected $fillable = [
        'trayek_id',
        'lokasi',
        'no_urut',
    ];

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('trayek');
    }

    public function trayek(): BelongsTo
    {
        return $this->belongsTo(Trayek::class);
    }

    public function tarifAsAsal(): HasMany
    {
        return $this->hasMany(Tarif::class, 'rute_asal_id');
    }

    public function tarifAsTujuan(): HasMany
    {
        return $this->hasMany(Tarif::class, 'rute_tujuan_id');
    }
}
