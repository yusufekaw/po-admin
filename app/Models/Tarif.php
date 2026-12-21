<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarif extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'tarif';

    protected $fillable = [
        'trayek_id',
        'asal_id',
        'tujuan_id',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('trayek');
    }

    public function trayek(): BelongsTo
    {
        return $this->belongsTo(Trayek::class);
    }

    public function asalID(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'asal_id');
    }

    public function tujuanID(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'tujuan_id');
    }
}
