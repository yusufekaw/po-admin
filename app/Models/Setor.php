<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setor extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'setor';

    // penerima = FK ke sdm.id (admin kasir yang menerima setoran)
    protected $fillable = ['jadwal_id', 'penerima', 'tanggal', 'pemasukan', 'pengeluaran', 'total'];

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

    // nama relasi bukan "penerima" supaya tidak bentrok dengan kolom penerima
    public function sdmPenerima(): BelongsTo
    {
        return $this->belongsTo(Sdm::class, 'penerima');
    }
}
