<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tarif extends Model
{
    //
    use HasFactory;

    protected $table = 'tarif';

    protected $fillable = [
        'trayek_id',
        'rute_asal_id',
        'rute_tujuan_id',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function trayek(): BelongsTo
    {
        return $this->belongsTo(Trayek::class);
    }

    public function ruteAsal(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'rute_asal_id');
    }

    public function ruteTujuan(): BelongsTo
    {
        return $this->belongsTo(Rute::class, 'rute_tujuan_id');
    }
}
