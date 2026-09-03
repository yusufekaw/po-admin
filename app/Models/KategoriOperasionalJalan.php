<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriOperasionalJalan extends Model
{
    //
    use HasFactory;

    protected $table = 'kategori_operasional_jalan';
    
    protected $fillable = [
        'nama',
    ];

    public function operasionaljalan(): HasMany
    {
        return $this->hasMany(OperasionalJalan::class);
    }
}
