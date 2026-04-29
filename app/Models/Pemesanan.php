<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kode_booking', 'jadwal_id', 'penumpang_id', 'tanggal_pesan'])]
class Pemesanan extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'date',
        ];
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }

    public function penumpang(): BelongsTo
    {
        return $this->belongsTo(Penumpang::class);
    }
}
