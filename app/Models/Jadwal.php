<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kereta_id',
    'asal_id',
    'tujuan_id',
    'tanggal',
    'jam_berangkat',
    'jam_tiba',
    'harga',
])]
class Jadwal extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function kereta(): BelongsTo
    {
        return $this->belongsTo(Kereta::class);
    }

    public function asal(): BelongsTo
    {
        return $this->belongsTo(Stasiun::class, 'asal_id');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Stasiun::class, 'tujuan_id');
    }

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }
}
