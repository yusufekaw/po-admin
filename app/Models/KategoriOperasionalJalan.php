<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPerusahaan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriOperasionalJalan extends Model
{
    use HasFactory, HasUlids, BelongsToPerusahaan;

    protected $table = 'kategori_operasional_jalan';

    protected $fillable = [
        'perusahaan_id',
        'nama',
    ];

    public function operasionalJalan(): HasMany
    {
        return $this->hasMany(OperasionalJalan::class, 'kategori_id');
    }
}
