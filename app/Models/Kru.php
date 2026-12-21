<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kru extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'kru';

    protected $fillable = [
        'jadwal_id',
        'sdm_id',
    ];

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('jadwal');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function sdm(): BelongsTo
    {
        return $this->belongsTo(Sdm::class);
    }
}
