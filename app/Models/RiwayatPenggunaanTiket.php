<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPenggunaanTiket extends Model
{
    protected $table = 'riwayat_penggunaan_tiket';

    protected $fillable = [
        'id_detail_pesanan',
        'id_kasir',
        'nama_kasir',
        'qty_digunakan',
    ];

    protected $casts = [
        'id_detail_pesanan' => 'integer',
        'id_kasir' => 'integer',
        'qty_digunakan' => 'integer',
    ];

    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPesanan::class,
            'id_detail_pesanan',
            'id_detail_pesanan'
        );
    }
}
