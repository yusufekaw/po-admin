<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tiket extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'tiket';

    protected $fillable = [
        'ritase_id',
        'asal',
        'tujuan',
        'harga',
        'pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('ritase');
    }

    public function ritase(): BelongsTo
    {
        return $this->belongsTo(Ritase::class);
    }
}
