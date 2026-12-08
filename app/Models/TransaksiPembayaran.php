<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiPembayaran extends Model
{
    protected $table = 'transaksi_pembayarans';

    protected $fillable = [
        'id_pesanan',
        'kanal',
        'metode_pembayaran',
        'jenis',
        'jumlah',
        'dibayar_pada',
        'referensi',
        'keterangan',
    ];

    protected $casts = [
        'id_pesanan' => 'integer',
        'jumlah' => 'integer',
        'dibayar_pada' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function riwayatPerubahanPesanans(): HasMany
    {
        return $this->hasMany(
            RiwayatPerubahanPesanan::class,
            'id_transaksi_pembayaran',
            'id'
        );
    }
}