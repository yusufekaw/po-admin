<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperasionalJalan extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'operasional_jalan';

    protected $fillable = [
        'jadwal_id',
        'kategori_id',
        'nominal',
        'keperluan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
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

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriOperasionalJalan::class, 'kategori_id');
    }
}
