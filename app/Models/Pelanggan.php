<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'pelanggan_id';

    protected $fillable = [
    'user_id',
    'nama',
    'no_hp',
    'alamat'
];

    public function transaksi(): HasMany
    {
        return $this->hasMany(
            Transaksi::class,
            'pelanggan_id',
            'pelanggan_id'
        );
    }

    public function user(): BelongsTo
{
    return $this->belongsTo(
        User::class,
        'user_id',
        'id'
    );
}
}
