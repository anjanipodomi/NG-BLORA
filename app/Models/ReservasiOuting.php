<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservasiOuting extends Model
{
    use HasFactory;

    protected $table = 'reservasi_outings';

    protected $primaryKey = 'id_reservasi';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = true;

    public const STATUS_BELUM_TERJADWAL = 'Belum Terjadwal';

    public const STATUS_TERJADWAL = 'Terjadwal';

    public const STATUS_SUDAH_DIGUNAKAN = 'Sudah Digunakan';

    public const STATUS_DIBATALKAN = 'Reservasi Dibatalkan';

    public const STATUS_OPTIONS = [
        self::STATUS_BELUM_TERJADWAL,
        self::STATUS_TERJADWAL,
        self::STATUS_SUDAH_DIGUNAKAN,
        self::STATUS_DIBATALKAN,
    ];

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'id_pesanan',
        'nama_sekolah',
        'jenjang_sekolah',
        'jumlah_peserta_rencana',
        'jumlah_peserta_aktual',
        'tanggal_kunjungan',
        'harga_per_rombongan',
        'total_estimasi',
        'total_final',
        'dp_ditetapkan',
        'skema_pembayaran',
        'status_reservasi',
        'catatan_pelanggan',
        'catatan_admin',
        'disetujui_pada',
        'ditolak_pada',
        'dikonfirmasi_pada',
        'kedatangan_pada',
        'selesai_pada',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'id_reservasi' => 'integer',
        'id_pesanan' => 'integer',
        'jumlah_peserta_rencana' => 'integer',
        'jumlah_peserta_aktual' => 'integer',
        'tanggal_kunjungan' => 'date',
        'harga_per_rombongan' => 'integer',
        'total_estimasi' => 'integer',
        'total_final' => 'integer',
        'dp_ditetapkan' => 'integer',
        'disetujui_pada' => 'datetime',
        'ditolak_pada' => 'datetime',
        'dikonfirmasi_pada' => 'datetime',
        'kedatangan_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP : PESANAN
    |--------------------------------------------------------------------------
    */

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function getStatusReservasiLabelAttribute(): string
    {
        if ($this->isRefundBerhasil()) {
            return self::STATUS_DIBATALKAN;
        }

        return match ($this->status_reservasi) {

            'Belum Terjadwal',
            'Menunggu Persetujuan',
            'Menunggu Pembayaran',
            'Pembayaran Gagal'
                => self::STATUS_BELUM_TERJADWAL,

            'Terjadwal',
            'Dikonfirmasi'
                => self::STATUS_TERJADWAL,

            'Sudah Digunakan',
            'Sudah Datang',
            'Selesai'
                => self::STATUS_SUDAH_DIGUNAKAN,

            'Reservasi Dibatalkan',
            'Batal',
            'Ditolak'
                => self::STATUS_DIBATALKAN,

            default => $this->status_reservasi,
        };
    }

    public function isBelumTerjadwal(): bool
    {
        return $this->status_reservasi_label
            === self::STATUS_BELUM_TERJADWAL;
    }

    public function isTerjadwal(): bool
    {
        return $this->status_reservasi_label
            === self::STATUS_TERJADWAL;
    }

    public function isSudahDigunakan(): bool
    {
        return $this->status_reservasi_label
            === self::STATUS_SUDAH_DIGUNAKAN;
    }

    public function isReservasiDibatalkan(): bool
    {
        return $this->status_reservasi_label
            === self::STATUS_DIBATALKAN;
    }

    public function isSelesaiOperasional(): bool
    {
        return $this->selesai_pada !== null
            || $this->status_reservasi === 'Selesai';
    }

    public function bisaKonfirmasiJadwal(): bool
    {
        if (
            $this->isTerkunciRefund()
            || !$this->isBelumTerjadwal()
            || !$this->tanggal_kunjungan
        ) {
            return false;
        }

        if (
            $this->tanggal_kunjungan->format('Y-m-d')
            < now('Asia/Jakarta')->toDateString()
        ) {
            return false;
        }

        return match ($this->skema_pembayaran) {

            'Tanpa DP' => true,

            'DP' => $this->dp_ditetapkan > 0
                && $this->total_dibayar >= $this->dp_ditetapkan,

            'Lunas' => $this->total_tagihan > 0
                && $this->total_dibayar >= $this->total_tagihan,

            default => false,
        };
    }

    public function isRefundDiproses(): bool
    {
        return $this->pesanan?->isRefundDiproses() ?? false;
    }

    public function isRefundBerhasil(): bool
    {
        return $this->pesanan?->isRefundBerhasil() ?? false;
    }

    public function isTerkunciRefund(): bool
    {
        return $this->isRefundDiproses()
            || $this->isRefundBerhasil();
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER : TOTAL TAGIHAN
    |--------------------------------------------------------------------------
    */

    public function getTotalTagihanAttribute(): int
    {
        return (int) (
            $this->total_final
            ?? $this->total_estimasi
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER : TOTAL DIBAYAR
    |--------------------------------------------------------------------------
    */

    public function getTotalDibayarAttribute(): int
    {
        $penerimaan = TransaksiPembayaran::query()
            ->where('id_pesanan', $this->id_pesanan)
            ->where('kanal', 'OUTING_CLASS')
            ->where('jenis', 'Penerimaan')
            ->sum('jumlah');

        $refund = TransaksiPembayaran::query()
            ->where('id_pesanan', $this->id_pesanan)
            ->where('kanal', 'OUTING_CLASS')
            ->where('jenis', 'Refund')
            ->sum('jumlah');

        return max(
            0,
            (int) $penerimaan - (int) $refund
        );
    }

    public function getSisaPembayaranAttribute(): int
    {
        if ($this->isReservasiDibatalkan()) {
            return 0;
        }

        return max(
            0,
            $this->total_tagihan - $this->total_dibayar
        );
    }

    public function getStatusPembayaranAttribute(): string
    {
        if ($this->isRefundDiproses()) {
            return 'Refund Diproses';
        }

        if ($this->isRefundBerhasil()) {
            return 'Refund Berhasil';
        }

        $totalDibayar = $this->total_dibayar;
        $totalTagihan = $this->total_tagihan;

        if (
            $totalTagihan > 0
            && $totalDibayar >= $totalTagihan
        ) {
            return 'Lunas';
        }

        if ($totalDibayar > 0) {
            return 'Bayar Sebagian';
        }

        if (
            !$this->isReservasiDibatalkan()
            && (
                $this->pesanan?->status === 'Pembayaran Gagal'
                || $this->status_reservasi === 'Pembayaran Gagal'
            )
        ) {
            return 'Pembayaran Gagal';
        }

        return 'Belum Bayar';
    }

    public function getJenisRefundAttribute(): ?string
    {
        if (!$this->isRefundBerhasil()) {
            return null;
        }

        $penerimaan = TransaksiPembayaran::query()
            ->where('id_pesanan', $this->id_pesanan)
            ->where('kanal', 'OUTING_CLASS')
            ->where('jenis', 'Penerimaan')
            ->sum('jumlah');

        $refund = TransaksiPembayaran::query()
            ->where('id_pesanan', $this->id_pesanan)
            ->where('kanal', 'OUTING_CLASS')
            ->where('jenis', 'Refund')
            ->sum('jumlah');

        if ($penerimaan > 0 && $refund >= $penerimaan) {
            return 'Refund Penuh';
        }

        if ($refund > 0) {
            return 'Refund Sebagian';
        }

        return null;
    }
    
}