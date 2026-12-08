<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\RiwayatPenggunaanTiket;
use App\Models\DetailPesanan;
use App\Models\TransaksiPembayaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Services\PendapatanService;

class RiwayatVerifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $kasir = Auth::guard('admin')->user();
        abort_unless(
            $kasir && $kasir->role === 'kasir_wahana',
            403,
            'Akses hanya untuk kasir wahana.'
        );

        $outlet = $kasir->outlet()
            ->where('status', 'Aktif')
            ->first();

        abort_unless(
            $outlet,
            403,
            'Akun kasir belum memiliki outlet aktif.'
        );

        $idOutlet = $outlet->id_outlet;
        $search = trim((string) $request->query('search', ''));

        // Ambil hanya riwayat penggunaan tiket wahana satuan.
        // Setiap baris mewakili satu kali verifikasi kasir.
        $query = RiwayatPenggunaanTiket::query()
            ->whereHas('detailPesanan', function (Builder $q) use ($idOutlet) {
                $q->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {
                        $tiket->where('id_outlet', $idOutlet);
                    });
            })
            ->with([
                'detailPesanan.tiketWahana',
                'detailPesanan.pesanan',
            ]);

        // Cari berdasarkan nama atau nomor WhatsApp pemesan.
        if ($search !== '') {
            $query->whereHas(
                'detailPesanan.pesanan',
                function (Builder $q) use ($search) {
                    $q->where(function (Builder $p) use ($search) {
                        $p->where(
                            'nama_pelanggan',
                            'like',
                            '%' . $search . '%'
                        )->orWhere(
                            'no_wa',
                            'like',
                            '%' . $search . '%'
                        );
                    });
                }
            );
        }

        // Riwayat terbaru ditampilkan terlebih dahulu.
        $riwayats = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | MONITORING TIKET WAHANA ONLINE HARI INI
        |--------------------------------------------------------------------------
        | Pendapatan = berdasarkan tanggal pembayaran berhasil.
        | Penggunaan = berdasarkan waktu tiket diverifikasi kasir.
        | Tidak termasuk penjualan tiket di loket manual.
        */

        $hariIni = now('Asia/Jakarta');

        $awalHari = $hariIni->copy()->startOfDay();
        $akhirHari = $hariIni->copy()->endOfDay();

        // Ambil detail tiket wahana dari pesanan yang pembayaran
        // QRIS-nya benar-benar tercatat hari ini.
        // whereHas digunakan agar tiap detail tidak terhitung ganda.
        $detailDibayarHariIni = DetailPesanan::query()
            ->whereNotNull('id_tiket_wahana')
            ->whereNull('id_paket_bundling')
            ->whereHas('tiketWahana', function (Builder $q) use ($idOutlet) {
                $q->where('id_outlet', $idOutlet);
            })
            ->whereHas('pesanan', function (Builder $q) {
                $q->where('metode_pembayaran', 'QRIS');
            })
            ->whereHas(
                'pesanan.transaksiPembayarans',
                function (Builder $q) use ($awalHari, $akhirHari) {
                    $q->where('kanal', 'WEB_WAHANA')
                        ->where('jenis', 'Penerimaan')
                        ->where('metode_pembayaran', 'QRIS')
                        ->whereBetween('dibayar_pada', [
                            $awalHari,
                            $akhirHari,
                        ]);
                }
            )
            ->with('tiketWahana')
            ->get();

        // Total nilai tiket online yang dibayar hari ini.
        $pendapatanQrisHariIni = (int) $detailDibayarHariIni
            ->sum('subtotal');

        // Rincian nilai tiket yang terjual per wahana.
        $pendapatanPerWahana = $detailDibayarHariIni
            ->groupBy('id_tiket_wahana')
            ->map(function ($details) {
                $tiket = $details->first()->tiketWahana;

                return [
                    'nama' => $tiket?->nama_wahana ?? 'Wahana',
                    'total' => (int) $details->sum('subtotal'),
                    'jumlah_tiket' => (int) $details->sum('qty'),
                ];
            })
            ->values()
            ->all();

        // Jumlah tiket online yang benar-benar digunakan hari ini.
        // Gunakan riwayat aktivitas, bukan qty_terpakai kumulatif.
        $tiketDigunakanHariIni = (int) RiwayatPenggunaanTiket::query()
            ->whereBetween('created_at', [
                $awalHari->copy()->utc()->toDateTimeString(),
                $akhirHari->copy()->utc()->toDateTimeString(),
            ])
            ->whereHas(
                'detailPesanan',
                function (Builder $q) use ($idOutlet) {
                    $q->whereNotNull('id_tiket_wahana')
                        ->whereNull('id_paket_bundling')
                        ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {
                            $tiket->where('id_outlet', $idOutlet);
                        })
                        ->whereHas('pesanan', function (Builder $p) {
                            $p->where('metode_pembayaran', 'QRIS');
                        });
                }
            )
            ->sum('qty_digunakan');

        $monitoringWahana = [
            'tanggal' => $hariIni->translatedFormat('d F Y'),
            'pendapatan_qris' => $pendapatanQrisHariIni,
            'tiket_digunakan' => $tiketDigunakanHariIni,
            'per_wahana' => $pendapatanPerWahana,
        ];

        return view('kasir.riwayat-verifikasi.index', [
            'riwayats' => $riwayats,
            'search' => $search,
            'monitoringWahana' => $monitoringWahana,
        ]);
    }
}