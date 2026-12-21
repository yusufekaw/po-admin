<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    use HasFactory, HasUlids;

    protected $table = 'perusahaan';

    protected $fillable = [
        'nama',
        'alamat',
        'telepon',
    ];

    public function divisi(): HasMany
    {
        return $this->hasMany(Divisi::class);
    }

    public function armada(): HasMany
    {
        return $this->hasMany(Armada::class);
    }

    public function trayek(): HasMany
    {
        return $this->hasMany(Trayek::class);
    }

    public function kategoriOperasionalJalan(): HasMany
    {
        return $this->hasMany(KategoriOperasionalJalan::class);
    }
}
