<?php

namespace App\Models;

use App\Models\Concerns\ScopedThroughPerusahaan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory, HasUlids, ScopedThroughPerusahaan;

    protected $table = 'jabatan';

    protected $fillable = ['divisi_id', 'nama'];

    protected static function booted(): void
    {
        static::scopeToPerusahaanVia('divisi');
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }

    public function sdm(): HasMany
    {
        return $this->hasMany(Sdm::class);
    }

    // app/Models/Jabatan.php
    public function scopeBukanOwner($query)
    {
        return $query->whereHas('divisi', fn ($q) => $q->where('nama', '!=', 'Owner'));
    }
    
}
