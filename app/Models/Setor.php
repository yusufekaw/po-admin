<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setor extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'setor';

    protected $fillable = [
        'jadwal_id',
        'penerima_id',
        'tanggal',
        'pemasukan',
        'pengeluaran',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'pemasukan' => 'decimal:2',
            'pengeluaran' => 'decimal:2',
            'total' => 'decimal:2',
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

    public function setor(): BelongsTo
    {
        return $this->belongsTo(Setor::class);
    }
}
