<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ritase extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'ritase';

    protected $fillable = [
        'jadwal_id',
        'rit',
        'pemasukan',
    ];

    protected function casts(): array
    {
        return [
            'pemasukan' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('jadwal');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class);
    }
}
