<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    use HasFactory, HasUlids, BelongsToPerusahaan;

    protected $table = 'armada';

    protected $fillable = [
        'perusahaan_id',
        'kode',
        'nopol',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
