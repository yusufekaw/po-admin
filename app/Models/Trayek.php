<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trayek extends Model
{
    use HasFactory, HasUlids, BelongsToPerusahaan;

    protected $table = 'trayek';

    protected $fillable = [
        'perusahaan_id',
        'asal',
        'tujuan',
        'layanan',
        'kelas',
    ];

    public function rute(): HasMany
    {
        return $this->hasMany(Rute::class);
    }

    public function tarif(): HasMany
    {
        return $this->hasMany(Tarif::class);
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
