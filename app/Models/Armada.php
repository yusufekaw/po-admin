<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Armada extends Model
{
    //
    use HasFactory;

    protected $table = 'armada';
    
    protected $fillable = [
        'kode',
        'nopol',
    ];

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

}
