<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Rute extends Model
{
    //

    use HasFactory;

    protected $table = 'rute';
    
    protected $fillable = [
        'trayek_id',
        'no_urut',
        'lokasi',
    ];

    public function trayek(): BelongsTo
    {
        return $this->belongsTo(Trayek::class);
    }

    public function tarifAsAsal(): HasMany
    {
        return $this->hasMany(Tarif::class, 'rute_asal_id');
    }

    public function tarifAsTujuan(): HasMany
    {
        return $this->hasMany(Tarif::class, 'rute_tujuan_id');
    }

}
