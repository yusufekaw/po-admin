<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Trayek extends Model
{
    //use HasFactory;

    protected $table = 'trayek';

    protected $fillable = [
        'nama',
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
