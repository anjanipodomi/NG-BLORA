<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPerubahanPesanan extends Model
{
    protected $table = 'riwayat_perubahan_pesanans';

    protected $primaryKey = 'id_riwayat_perubahan';

    protected $fillable = [
        'id_pesanan',
        'id_detail_pesanan',
        'id_admin',
        'id_outlet',
        'id_transaksi_pembayaran',
        'nama_admin',
        'nama_outlet',
        'nama_tiket',
        'kategori_tiket',
        'kode_perubahan',
        'jenis_perubahan',
        'tanggal_lama',
        'tanggal_baru',
        'qty_refund',
        'nominal_refund',
        'alasan',
        'diproses_pada',
    ];

    protected $casts = [
        'id_riwayat_perubahan' => 'integer',
        'id_pesanan' => 'integer',
        'id_detail_pesanan' => 'integer',
        'id_admin' => 'integer',
        'id_outlet' => 'integer',
        'id_transaksi_pembayaran' => 'integer',
        'tanggal_lama' => 'date',
        'tanggal_baru' => 'date',
        'qty_refund' => 'integer',
        'nominal_refund' => 'integer',
        'diproses_pada' => 'datetime',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function detailPesanan(): BelongsTo
    {
        return $this->belongsTo(
            DetailPesanan::class,
            'id_detail_pesanan',
            'id_detail_pesanan'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_user'
        );
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(
            Outlet::class,
            'id_outlet',
            'id_outlet'
        );
    }

    public function transaksiPembayaran(): BelongsTo
    {
        return $this->belongsTo(
            TransaksiPembayaran::class,
            'id_transaksi_pembayaran',
            'id'
        );
    }

    public function scopeRefund($query)
    {
        return $query->where(
            'jenis_perubahan',
            'Refund'
        );
    }

    public function scopeReschedule($query)
    {
        return $query->where(
            'jenis_perubahan',
            'Reschedule'
        );
    }
}