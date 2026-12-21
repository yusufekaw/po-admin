<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jadwal extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'jadwal';

    protected $fillable = [
        'trayek_id',
        'armada_id',
        'tanggal',
        'jam',
        'pemasukan',
        'status'
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'pemasukan' => 'decimal:2',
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

    public function armada(): BelongsTo
    {
        return $this->belongsTo(Armada::class);
    }

    public function kru(): HasMany
    {
        return $this->hasMany(Kru::class);
    }

    public function ritase(): HasMany
    {
        return $this->hasMany(Ritase::class);
    }

    public function operasionalJalan(): HasMany
    {
        return $this->hasMany(OperasionalJalan::class);
    }

    public function setor(): HasOne
    {
        return $this->hasOne(Setor::class);
    }
}
