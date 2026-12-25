<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarif extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'tarif';

    // asal & tujuan = FK ke rute.id (bukan teks)
    protected $fillable = ['trayek_id', 'asal', 'tujuan', 'harga'];

    protected function casts(): array
    {
        return ['harga' => 'decimal:2'];
    }

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('trayek');
    }

    public function trayek(): BelongsTo
    {
        return $this->belongsTo(Trayek::class);
    }

    public function ruteAsal(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'asal');
    }

    public function ruteTujuan(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'tujuan');
    }
}
