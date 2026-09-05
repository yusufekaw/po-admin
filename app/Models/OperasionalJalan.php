<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OperasionalJalan extends Model
{
    //
    use HasFactory;

    protected $table = "operasional_jalan";

    protected $fillable =[
        'jadwal_id',
        'kategori_id',
        'nominal',
        'keperluan',
    ];

    public function kategorioperasionaljalan(): BelongsTo
    {
        return $this->belongsTo(KategoriOperasionalJalan::class);
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(jadwal::class);
    }

}
