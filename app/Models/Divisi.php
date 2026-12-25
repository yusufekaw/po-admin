<?php

namespace App\Models;

use App\Models\Concerns\BelongsToPerusahaan;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Divisi extends Model
{
    use HasFactory, HasUlids, BelongsToPerusahaan;

    protected $table = 'divisi';

    protected $fillable = ['perusahaan_id', 'nama'];

    public function jabatan(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }

    public function sdm(): HasManyThrough
    {
        return $this->hasManyThrough(Sdm::class, Jabatan::class);
    }

    public function scopeBukanOwner($query)
    {
        return $query->where('divisi.nama', '!=', 'Owner');
    }
}
