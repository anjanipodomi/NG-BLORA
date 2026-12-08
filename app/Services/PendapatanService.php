<?php

namespace App\Services;

use App\Models\TransaksiPembayaran;

class PendapatanService
{
    public static function rentang(
        string $periode = 'hari_ini'
    ): array {
        $sekarang = now('Asia/Jakarta');

        $awalBulan = $sekarang->copy()->startOfMonth();

        $mulai = match ($periode) {
            'minggu_ini' => $sekarang->copy()
                ->startOfWeek(),

            'bulan_ini' => $awalBulan->copy(),

            default => $sekarang->copy()
                ->startOfDay(),
        };

        // Periode tidak boleh melewati bulan berjalan.
        if ($mulai->lt($awalBulan)) {
            $mulai = $awalBulan->copy();
        }

        return [
            $mulai->toDateTimeString(),
            $sekarang->toDateTimeString(),
        ];
    }

    public static function query(
        string $periode = 'hari_ini',
        ?string $kanal = null
    ) {
        $query = TransaksiPembayaran::query()
            ->whereBetween(
                'dibayar_pada',
                self::rentang($periode)
            );

        if ($kanal !== null) {
            $query->where('kanal', $kanal);
        }

        return $query;
    }

    public static function rekonsiliasiWisata(
        string $periode = 'hari_ini'
    ): array {
        $pembayaran = self::query(
            $periode,
            'WEB_WAHANA'
        )
            ->where('jenis', 'Penerimaan')
            ->with('pesanan.details.tiketWahana')
            ->get()
            ->groupBy('id_pesanan');

        $totalLedger = 0;
        $totalHtm = 0;
        $totalWahana = 0;
        $totalMenu = 0;
        $totalOlehOleh = 0;
        $totalTanpaOutlet = 0;
        $totalBelumTerklasifikasi = 0;

        $pesananBermasalah = [];

        foreach ($pembayaran as $idPesanan => $transaksis) {

            $nominal = (int) $transaksis->sum('jumlah');

            $totalLedger += $nominal;

            $pesanan = $transaksis->first()->pesanan;

            $details = $pesanan?->details ?? collect();

            $subtotal = (int) $details->sum('subtotal');

            // Jangan membagi pendapatan jika nominal
            // pembayaran tidak sesuai dengan detail pesanan.
            if (
                !$pesanan ||
                $details->isEmpty() ||
                $nominal !== $subtotal ||
                $transaksis->count() !== 1
            ) {
                $totalBelumTerklasifikasi += $nominal;

                $pesananBermasalah[] = [
                    'id_pesanan' => $idPesanan,
                    'nominal_pembayaran' => $nominal,
                    'subtotal_detail' => $subtotal,
                    'jumlah_penerimaan' => $transaksis->count(),
                ];

                continue;
            }

            foreach ($details as $detail) {

                $nilai = (int) $detail->subtotal;

                if ($detail->id_paket_bundling !== null) {

                    $totalBelumTerklasifikasi += $nilai;

                } elseif ($detail->id_tiket_wahana !== null) {

                    $kategori = $detail->tiketWahana?->kategori;

                    if ($kategori === 'HTM') {

                        $totalHtm += $nilai;

                    } elseif ($kategori === 'Wahana') {

                        $totalWahana += $nilai;

                    } else {

                        $totalBelumTerklasifikasi += $nilai;

                        continue;
                    }

                    if ($detail->tiketWahana?->id_outlet === null) {
                        $totalTanpaOutlet += $nilai;
                    }

                } elseif ($detail->id_menu !== null) {

                    $totalMenu += $nilai;

                } elseif ($detail->id_oleh_oleh !== null) {

                    $totalOlehOleh += $nilai;

                } else {

                    $totalBelumTerklasifikasi += $nilai;
                }
            }
        }

        $totalTerklasifikasi =
            $totalHtm
            + $totalWahana
            + $totalMenu
            + $totalOlehOleh;

        return [
            'total_ledger' => $totalLedger,

            'htm' => $totalHtm,

            'wahana' => $totalWahana,

            'menu' => $totalMenu,

            'oleholeh' => $totalOlehOleh,

            'tanpa_outlet' => $totalTanpaOutlet,

            'total_terklasifikasi' => $totalTerklasifikasi,

            'belum_terklasifikasi' => $totalBelumTerklasifikasi,

            'selisih' =>
                $totalLedger - $totalTerklasifikasi,

            'pesanan_bermasalah' => $pesananBermasalah,
        ];
    }

    public static function ringkasan(
        string $periode = 'hari_ini',
        ?string $kanal = null
    ): array {
        $query = self::query($periode, $kanal);

        $penerimaan = (int) (clone $query)
            ->where('jenis', 'Penerimaan')
            ->sum('jumlah');

        $qris = (int) (clone $query)
            ->where('jenis', 'Penerimaan')
            ->where('metode_pembayaran', 'QRIS')
            ->sum('jumlah');

        $cash = (int) (clone $query)
            ->where('jenis', 'Penerimaan')
            ->where('metode_pembayaran', 'Cash')
            ->sum('jumlah');

        $refund = (int) (clone $query)
            ->where('jenis', 'Refund')
            ->sum('jumlah');

        $jumlahRefund = (clone $query)
            ->where('jenis', 'Refund')
            ->distinct()
            ->count('id_pesanan');

        return [
            'penerimaan' => $penerimaan,
            'qris' => $qris,
            'cash' => $cash,
            'metode_lain' => $penerimaan - $qris - $cash,
            'refund' => $refund,
            'jumlah_refund' => $jumlahRefund,
            'pendapatan_bersih' => $penerimaan - $refund,
        ];
    }
}