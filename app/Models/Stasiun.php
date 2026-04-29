<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_stasiun', 'kota'])]
class Stasiun extends Model
{
    use HasFactory;

    public function jadwalAsal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'asal_id');
    }

    public function jadwalTujuan(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'tujuan_id');
    }
}
