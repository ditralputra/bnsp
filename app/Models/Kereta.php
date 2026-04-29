<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kereta extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kereta', 'nomor_kereta', 'kelas', 'kapasitas'];

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}
