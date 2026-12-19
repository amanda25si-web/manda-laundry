<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GambarPaket extends Model
{
    protected $table = 'gambar_paket';

    protected $fillable = [
        'paket_id',
        'gambar',
    ];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(
            PaketLaundry::class,
            'paket_id',
            'paket_id'
        );
    }
}
