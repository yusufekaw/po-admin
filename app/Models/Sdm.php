<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sdm extends Model
{
    //
    use HasFactory;
 
    protected $table = 'sdm';
 
    protected $fillable = [
        'nik',
        'nama',
        'divisi_id',
        'jabatan_id',
        'no_hp',
    ];
 
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class);
    }
 
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
 
    public function kru(): HasMany
    {
        return $this->hasMany(Kru::class);
    }
}
