<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'transaksi_id';

    protected $fillable = [
        'pelanggan_id',
        'paket_id',
        'no_transaksi',
        'email_pelanggan',
        'tanggal_masuk',
        'berat_aktual',
        'total_harga',
        'status_laundry',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'berat_aktual' => 'decimal:2',
        'total_harga' => 'decimal:2',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id',
            'pelanggan_id'
        );
    }

    public function paketLaundry(): BelongsTo
    {
        return $this->belongsTo(
            PaketLaundry::class,
            'paket_id',
            'paket_id'
        );
    }
}
