<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jabatan extends Model
{
    //
    use HasFactory;
 
    protected $table = 'jabatan';
 
    protected $fillable = [
        'divisi_id',
        'nama',
    ];
 
    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }
 
    public function sdm(): HasMany
    {
        return $this->hasMany(Sdm::class);
    }
}
