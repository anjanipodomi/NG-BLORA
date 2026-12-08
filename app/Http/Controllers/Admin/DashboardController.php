<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Menu;
use App\Models\OlehOleh;
use App\Models\PaketBundling;
use App\Models\TransaksiPembayaran;
use App\Models\Pesanan;
use App\Models\TiketWahana;
use App\Models\Outlet;
use App\Models\DetailPesanan;
use App\Models\ReservasiOuting;
use App\Services\PendapatanService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class DashboardController extends Controller
{
    /**
     * Dashboard Administrator.
     *
     * Admin bertugas mengelola:
     * - Menu
     * - Wahana
     * - Oleh-Oleh
     * - Paket Bundling
     * - Event
     * Admin juga bertugas:
    * - Memantau pesanan tiket wahana
    * - Mengelola reservasi Outing Class
    * - Mengelola reschedule, pembatalan, dan refund
    * - Memantau penerimaan dari seluruh kanal transaksi
    * -oleh masing-masing kasir.
     */
    public function index()
    {
        $guard = Auth::guard('admin');


        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN
        |--------------------------------------------------------------------------
        */

        if (!$guard->check()) {
            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Silakan login terlebih dahulu.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL USER
        |--------------------------------------------------------------------------
        */

        $user = $guard->user();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI USER
        |--------------------------------------------------------------------------
        */

        if (!$user) {

            $guard->logout();

            return redirect()
                ->route('admin.login')
                ->with(
                    'error',
                    'Sesi login tidak valid.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CEK ROLE
        |--------------------------------------------------------------------------
        |
        | Dashboard ini khusus Administrator.
        |
        */

        if (($user->role ?? null) !== 'admin') {

            return $this->redirectByRole(
                $user->role ?? null,
                $guard
            );
        }


        /*
        |--------------------------------------------------------------------------
        | URL MASTER DATA
        |--------------------------------------------------------------------------
        */

        $menuUrl = $this->resolveRoute(
            'admin.menu.index',
            '/admin/menu'
        );


        $wahanaUrl = $this->resolveRoute(
            'admin.tiket-wahana.index',
            '/admin/tiket-wahana'
        );


        $oleholehUrl = $this->resolveRoute(
            'admin.oleholeh.index',
            '/admin/oleh-oleh'
        );


        $bundlingUrl = $this->resolveRoute(
            'admin.paketbundling.index',
            '/admin/paket-bundling'
        );


        /*
        |--------------------------------------------------------------------------
        | EVENT
        |--------------------------------------------------------------------------
        |
        | Seluruh event yang sudah dibuat dihitung.
        |
        */

        $eventUrl = $this->resolveRoute(
            'admin.event.index',
            '/admin/event'
        );


        /*
        |--------------------------------------------------------------------------
        | STATISTICS
        |--------------------------------------------------------------------------
        */

        $statistics = [
            /*
            |--------------------------------------------------------------------------
            | TOTAL MENU
            |--------------------------------------------------------------------------
            | Membaca seluruh data menu yang tersimpan.
            */
            'total_menu' => Menu::query()->count(),

            /*
            |--------------------------------------------------------------------------
            | TOTAL WAHANA
            |--------------------------------------------------------------------------
            | Membaca seluruh tiket/wahana yang tersimpan.
            */
            'total_wahana' => TiketWahana::query()
                ->where('kategori', 'Wahana')
                ->count(),

            'total_htm' => TiketWahana::query()
                ->where('kategori', 'HTM')
                ->count(),

            'total_outlet' => Outlet::query()->count(),

            /*
            |--------------------------------------------------------------------------
            | TOTAL OLEH-OLEH
            |--------------------------------------------------------------------------
            | Membaca seluruh produk oleh-oleh yang tersimpan.
            */
            'total_oleholeh' => OlehOleh::query()->count(),

            /*
            |--------------------------------------------------------------------------
            | TOTAL PAKET BUNDLING
            |--------------------------------------------------------------------------
            | Membaca seluruh paket bundling yang tersimpan.
            */
            'total_bundling' => PaketBundling::query()->count(),

            /*
            |--------------------------------------------------------------------------
            | TOTAL EVENT
            |--------------------------------------------------------------------------
            | Dashboard menampilkan seluruh event yang sudah dibuat,
            | bukan hanya event yang tanggalnya belum lewat.
            */
            'total_event' => Event::query()->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | RINGKASAN PESANAN
        |--------------------------------------------------------------------------
        | Menghitung pesanan unik berdasarkan jenis detail.
        | Satu pesanan yang berisi beberapa tiket tetap
        | dihitung sebagai satu pesanan.
        */

        $ringkasanPesanan = [
            'total_pesanan_wahana' => Pesanan::query()
                ->whereHas('details', function ($query) {
                    $query->whereNotNull('id_tiket_wahana')
                        ->whereNull('id_paket_bundling');
                })
                ->count(),

            'total_pesanan_outing' => Pesanan::query()
                ->whereHas('details', function ($query) {
                    $query->whereNotNull('id_paket_bundling');
                })
                ->count(),

            'menunggu_pembayaran' => Pesanan::query()
                ->where('status', 'Menunggu Pembayaran')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD DATA
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | MONITORING PENDAPATAN ADMIN
        |--------------------------------------------------------------------------
        | Sumber: transaksi_pembayarans.
        | Penerimaan menambah total, Refund mengurangi total.
        | Tanggal berdasarkan waktu pembayaran, bukan waktu pesanan.
        */

        $sekarang = now('Asia/Jakarta');

        $pendapatan = [
            'hari_ini' => PendapatanService::ringkasan(
                'hari_ini'
            )['pendapatan_bersih'],

            'minggu_ini' => PendapatanService::ringkasan(
                'minggu_ini'
            )['pendapatan_bersih'],

            'bulan_ini' => PendapatanService::ringkasan(
                'bulan_ini'
            )['pendapatan_bersih'],
        ];

        // =============================================
        // RINGKASAN PENDAPATAN SELURUH NOYO GIMBAL
        // =============================================

        $periodePendapatan = request()->query(
            'periode_pendapatan',
            'hari_ini'
        );

        if (!in_array($periodePendapatan, [
            'hari_ini',
            'minggu_ini',
            'bulan_ini',
        ], true)) {
            $periodePendapatan = 'hari_ini';
        }

        $ringkasanPendapatanGlobal =
            PendapatanService::ringkasan($periodePendapatan);

        $ringkasanPendapatanMenu =
            PendapatanService::ringkasan(
                $periodePendapatan,
                'POS_MENU'
            );

        $ringkasanPendapatanOlehOleh =
            PendapatanService::ringkasan(
                $periodePendapatan,
                'POS_OLEHOLEH'
            );

        $ringkasanPendapatanOuting =
            PendapatanService::ringkasan(
                $periodePendapatan,
                'OUTING_CLASS'
            );

        $ringkasanPendapatanWisata =
            PendapatanService::ringkasan(
                $periodePendapatan,
                'WEB_WAHANA'
            );

        /*
        |--------------------------------------------------------------------------
        | MONITORING TRANSAKSI HTM DAN OUTLET WAHANA
        |--------------------------------------------------------------------------
        */

        $periodeOutlet = $periodePendapatan;

        if (!in_array($periodeOutlet, [
            'hari_ini',
            'minggu_ini',
            'bulan_ini',
        ], true)) {
            $periodeOutlet = 'hari_ini';
        }

        $rentangOutlet = array_map(
            fn ($tanggal) => \Illuminate\Support\Carbon::parse(
                $tanggal,
                'Asia/Jakarta'
            ),
            PendapatanService::rentang($periodeOutlet)
        );

        /*
        |--------------------------------------------------------------------------
        | AMBIL PESANAN WAHANA YANG SUDAH DIBAYAR
        |--------------------------------------------------------------------------
        */

        $queryPembayaranOutlet = TransaksiPembayaran::query()
            ->where('kanal', 'WEB_WAHANA')
            ->where('jenis', 'Penerimaan');

        if ($rentangOutlet !== null) {
            $queryPembayaranOutlet->whereBetween(
                'dibayar_pada',
                $rentangOutlet
            );
        }

        $idPesananDibayar = $queryPembayaranOutlet
            ->select('id_pesanan')
            ->distinct();

        $pesananOutlet = Pesanan::query()
            ->whereIn('id_pesanan', $idPesananDibayar)
            ->whereHas('details', function ($query) {
                $query->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling');
            })
            ->with(['details' => function ($query) {
                $query->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->with('tiketWahana');
            }])
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KELOMPOKKAN DETAIL BERDASARKAN OUTLET
        |--------------------------------------------------------------------------
        */

        $detailOutlet = $pesananOutlet
            ->flatMap(function ($pesanan) {
                return $pesanan->details;
            });

        $queryRefundOutlet = TransaksiPembayaran::query()
            ->where('kanal', 'WEB_WAHANA')
            ->where('jenis', 'Refund');

        if ($rentangOutlet !== null) {
            $queryRefundOutlet->whereBetween(
                'dibayar_pada',
                $rentangOutlet
            );
        }

        $transaksiRefundOutlet = $queryRefundOutlet->get();

        $detailRefundOutlet = \App\Models\RiwayatPerubahanPesanan::query()
            ->where('jenis_perubahan', 'Refund')
            ->whereIn(
                'id_transaksi_pembayaran',
                $transaksiRefundOutlet->pluck('id')
            )
            ->get();

        $totalRefundOutlet = (int) $transaksiRefundOutlet
            ->sum('jumlah');

        $refundHtm = (int) $detailRefundOutlet
            ->where('kategori_tiket', 'HTM')
            ->sum('nominal_refund');

        $refundWahana = (int) $detailRefundOutlet
            ->where('kategori_tiket', 'Wahana')
            ->sum('nominal_refund');

        $ringkasanOutlet = Outlet::query()
            ->orderBy('nama_outlet')
            ->get()
            ->map(function ($outlet) use (
                $detailOutlet,
                $detailRefundOutlet
            ) {

                $details = $detailOutlet->filter(
                    function ($detail) use ($outlet) {
                        return (int) ($detail->tiketWahana?->id_outlet)
                            === (int) $outlet->id_outlet;
                    }
                );

                $refundPerOutlet = (int) $detailRefundOutlet
                    ->where('id_outlet', $outlet->id_outlet)
                    ->sum('nominal_refund');

                $penerimaanPerOutlet = (int) $details
                    ->sum('subtotal');

                $isHtm = $outlet->tiketWahanas()
                    ->where('kategori', 'HTM')
                    ->exists();

                return [
                    'id_outlet' => $outlet->id_outlet,

                    'nama_outlet' => $outlet->nama_outlet,

                    'status' => $outlet->status,

                    'is_htm' => $isHtm,

                    'total_transaksi' => $details
                        ->pluck('id_pesanan')
                        ->unique()
                        ->count(),

                    'total_penerimaan' => $penerimaanPerOutlet,

                    'total_refund' => $refundPerOutlet,

                    'total_penjualan' =>
                        $penerimaanPerOutlet - $refundPerOutlet,
                ];
            })
            ->sortByDesc('is_htm')
            ->values();

        // =============================================
        // MONITORING WAHANA BELUM MEMILIKI OUTLET
        // =============================================

        $detailTanpaOutlet = $detailOutlet->filter(
            function ($detail) {
                return $detail->tiketWahana?->id_outlet === null;
            }
        );

        $ringkasanTanpaOutlet = [
            'jumlah_wahana' => $detailTanpaOutlet
                ->pluck('id_tiket_wahana')
                ->unique()
                ->count(),

            'jumlah_tiket' => (int) $detailTanpaOutlet
                ->sum('qty'),

            'jumlah_transaksi' => $detailTanpaOutlet
                ->pluck('id_pesanan')
                ->unique()
                ->count(),

            'penerimaan' => (int) $detailTanpaOutlet
                ->sum('subtotal'),
        ];

        /*
        |--------------------------------------------------------------------------
        | TOTAL PENJUALAN HTM DAN WAHANA
        |--------------------------------------------------------------------------
        */

        $detailHtm = $detailOutlet->filter(function ($detail) {
            return $detail->tiketWahana?->kategori === 'HTM';
        });

        $detailWahana = $detailOutlet->filter(function ($detail) {
            return $detail->tiketWahana?->kategori === 'Wahana';
        });

        /*
|--------------------------------------------------------------------------
| TOTAL PENGUNJUNG BERDASARKAN HTM
|--------------------------------------------------------------------------
*/

        // =============================================
// PENGUNJUNG REGULER BERDASARKAN HTM DIGUNAKAN
// =============================================

    $queryPengunjung = DetailPesanan::query()
        ->whereNotNull('id_tiket_wahana')
        ->whereNull('id_paket_bundling')
        ->whereHas('pesanan', function ($query) {
            $query->whereDoesntHave('reservasiOuting');
        })
        ->whereHas('tiketWahana', function ($query) {
            $query->where('kategori', 'HTM');
        })
        ->where('qty_terpakai', '>', 0);

    if ($rentangOutlet !== null) {

        $queryPengunjung->whereBetween(
            'tanggal_kunjungan',
            [
                $rentangOutlet[0]->toDateString(),
                $rentangOutlet[1]->toDateString(),
            ]
        );
    }

    $totalPengunjungReguler = (int) $queryPengunjung
        ->sum('qty_terpakai');


    // =============================================
    // PENGUNJUNG PAKET OUTING BERDASARKAN KEHADIRAN
    // =============================================

    $queryPengunjungOuting = ReservasiOuting::query()
        ->whereIn('status_reservasi', [
            ReservasiOuting::STATUS_SUDAH_DIGUNAKAN,
            'Sudah Datang',
            'Selesai',
        ])
        ->whereNotNull('kedatangan_pada')
        ->whereNotNull('jumlah_peserta_aktual')
        ->where('jumlah_peserta_aktual', '>', 0);

    if ($rentangOutlet !== null) {

        $queryPengunjungOuting->whereBetween(
            'tanggal_kunjungan',
            [
                $rentangOutlet[0]->toDateString(),
                $rentangOutlet[1]->toDateString(),
            ]
        );
    }

    $totalPengunjungOuting = (int) $queryPengunjungOuting
        ->sum('jumlah_peserta_aktual');


    // =============================================
    // TOTAL SELURUH PENGUNJUNG
    // =============================================

        $totalPengunjung =
        $totalPengunjungReguler + $totalPengunjungOuting;

        $ringkasanPenjualanWahana = [

            'transaksi_htm' => $detailHtm
                ->pluck('id_pesanan')
                ->unique()
                ->count(),

            'penerimaan_htm' => (int) $detailHtm
                ->sum('subtotal'),

            'refund_htm' => $refundHtm,

            'penjualan_htm' => (int) $detailHtm
                ->sum('subtotal') - $refundHtm,

            'transaksi_wahana' => $detailWahana
                ->pluck('id_pesanan')
                ->unique()
                ->count(),

            'penerimaan_wahana' => (int) $detailWahana
                ->sum('subtotal'),

            'refund_wahana' => $refundWahana,

            'penjualan_wahana' => (int) $detailWahana
                ->sum('subtotal') - $refundWahana,

            'total_transaksi' => $pesananOutlet->count(),

            'total_penerimaan' => (int) $detailOutlet
                ->sum('subtotal'),

            'total_refund' => $totalRefundOutlet,

            'total_penjualan' => (int) $detailOutlet
                ->sum('subtotal') - $totalRefundOutlet,
        ];

        // =====================================================
        // MONITORING PENJUALAN PAKET OUTING
        // =====================================================

        $periodeOuting = $periodePendapatan;

        if (!in_array($periodeOuting, [
            'hari_ini',
            'minggu_ini',
            'bulan_ini',
        ], true)) {
            $periodeOuting = 'hari_ini';
        }

        $rentangOuting = array_map(
            fn ($tanggal) => \Illuminate\Support\Carbon::parse(
                $tanggal,
                'Asia/Jakarta'
            ),
            PendapatanService::rentang($periodeOuting)
        );


        // =====================================================
        // RESERVASI OUTING YANG SAH
        // =====================================================

        $queryPenjualanOuting = ReservasiOuting::query()
        ->whereIn('status_reservasi', [
            ReservasiOuting::STATUS_TERJADWAL,
            ReservasiOuting::STATUS_SUDAH_DIGUNAKAN,
            'Dikonfirmasi',
            'Sudah Datang',
            'Selesai',
        ])
        ->whereHas('pesanan.details', function ($query) {
            $query->whereNotNull('id_paket_bundling');
        });

        if ($rentangOuting !== null) {
            $queryPenjualanOuting->whereBetween(
                'created_at',
                [
                    $rentangOuting[0]->copy()
                        ->setTimezone('UTC')
                        ->toDateTimeString(),

                    $rentangOuting[1]->copy()
                        ->setTimezone('UTC')
                        ->toDateTimeString(),
                ]
            );
        }

        $reservasiOutingTerjual = $queryPenjualanOuting
            ->with('pesanan.details.paketBundling')
            ->get();


        // =====================================================
        // JUMLAH PAKET DAN PESERTA TERDAFTAR
        // =====================================================

        $totalPaketOutingTerjual = $reservasiOutingTerjual
            ->count();

        $totalPesertaOutingTerdaftar = (int) $reservasiOutingTerjual
            ->sum('jumlah_peserta_rencana');

        $totalPesertaBelumTercatat = $reservasiOutingTerjual
            ->whereNull('jumlah_peserta_rencana')
            ->count();


        // =====================================================
        // JUMLAH PESERTA AKTUAL YANG DATANG
        // =====================================================

        $queryPesertaAktualOuting = ReservasiOuting::query()
            ->whereIn('status_reservasi', [
                ReservasiOuting::STATUS_SUDAH_DIGUNAKAN,
                'Sudah Datang',
                'Selesai',
            ])
            ->whereNotNull('kedatangan_pada')
            ->whereNotNull('jumlah_peserta_aktual')
            ->where('jumlah_peserta_aktual', '>', 0);

        if ($rentangOuting !== null) {
            $queryPesertaAktualOuting->whereBetween(
                'tanggal_kunjungan',
                [
                    $rentangOuting[0]->toDateString(),
                    $rentangOuting[1]->toDateString(),
                ]
            );
        }

        $totalPesertaAktualOuting = (int) $queryPesertaAktualOuting
            ->sum('jumlah_peserta_aktual');


        // =====================================================
        // PENDAPATAN KHUSUS PAKET OUTING
        // =====================================================

        $queryPendapatanOuting = TransaksiPembayaran::query()
            ->where('kanal', 'OUTING_CLASS');

        if ($rentangOuting !== null) {
            $queryPendapatanOuting->whereBetween(
                'dibayar_pada',
                $rentangOuting
            );
        }

        $penerimaanOuting = (int) (clone $queryPendapatanOuting)
            ->where('jenis', 'Penerimaan')
            ->sum('jumlah');

        $refundOuting = (int) (clone $queryPendapatanOuting)
            ->where('jenis', 'Refund')
            ->sum('jumlah');

        $pendapatanBersihOuting = $penerimaanOuting - $refundOuting;


        // =====================================================
        // RINCIAN PENJUALAN SETIAP JENIS PAKET OUTING
        // =====================================================

        $detailPenjualanOuting = $reservasiOutingTerjual
            ->flatMap(function ($reservasi) {
                return $reservasi->pesanan->details
                    ->whereNotNull('id_paket_bundling');
            });

        $pendapatanPerPaket = PendapatanService::query(
            $periodeOuting,
            'OUTING_CLASS'
        )
            ->with('pesanan.details')
            ->get()
            ->groupBy(function ($transaksi) {
                return $transaksi->pesanan?->details
                    ?->firstWhere(
                        'id_paket_bundling',
                        '!=',
                        null
                    )?->id_paket_bundling ?? 0;
            });

        $ringkasanPerPaketOuting = PaketBundling::query()
            ->orderBy('id_paket_bundling')
            ->get()
            ->map(function ($paket) use (
                $detailPenjualanOuting,
                $pendapatanPerPaket
            ) {
                $detailPaket = $detailPenjualanOuting
                    ->where(
                        'id_paket_bundling',
                        $paket->id_paket_bundling
                    );

                $transaksiPaket = $pendapatanPerPaket->get(
                    $paket->id_paket_bundling,
                    collect()
                );

                $penerimaanPaket = (int) $transaksiPaket
                    ->where('jenis', 'Penerimaan')
                    ->sum('jumlah');

                $refundPaket = (int) $transaksiPaket
                    ->where('jenis', 'Refund')
                    ->sum('jumlah');

                return [
                    'id_paket' => $paket->id_paket_bundling,

                    'nama_paket' => $paket->nama_paket,

                    'status' => $paket->status,

                    'total_terjual' => $detailPaket
                        ->pluck('id_pesanan')
                        ->unique()
                        ->count(),

                    'penerimaan' => $penerimaanPaket,

                    'refund' => $refundPaket,

                    'pendapatan' =>
                        $penerimaanPaket - $refundPaket,
                ];
            });


        // =====================================================
        // RINGKASAN MONITORING OUTING
        // =====================================================

        $ringkasanOuting = [
            'paket_terjual' => $totalPaketOutingTerjual,
            'peserta_terdaftar' => $totalPesertaOutingTerdaftar,
            'peserta_aktual' => $totalPesertaAktualOuting,
            'pendapatan' => $pendapatanBersihOuting,
            'penerimaan' => $penerimaanOuting,
            'refund' => $refundOuting,
            'peserta_belum_tercatat' => $totalPesertaBelumTercatat,
        ];

        $rentangGrafik = PendapatanService::rentang(
            $periodePendapatan
        );

        $awalGrafik = \Illuminate\Support\Carbon::parse(
            $rentangGrafik[0],
            'Asia/Jakarta'
        );

        $akhirGrafik = \Illuminate\Support\Carbon::parse(
            $rentangGrafik[1],
            'Asia/Jakarta'
        );

        $grafikPerJam = $periodePendapatan === 'hari_ini';

        $ekspresiWaktu = $grafikPerJam
            ? "DATE_FORMAT(dibayar_pada, '%Y-%m-%d %H:00')"
            : "DATE_FORMAT(dibayar_pada, '%Y-%m-%d')";

        $dataHarian = PendapatanService::query($periodePendapatan)
            ->selectRaw(
                "$ekspresiWaktu AS periode_grafik,
                jenis,
                SUM(jumlah) AS total"
            )
            ->groupByRaw("$ekspresiWaktu, jenis")
            ->get();

        $labelHarian = [];
        $nilaiHarian = [];

        $waktuGrafik = $awalGrafik->copy();

        while ($waktuGrafik->lte($akhirGrafik)) {

            $waktuKey = $grafikPerJam
                ? $waktuGrafik->format('Y-m-d H:00')
                : $waktuGrafik->format('Y-m-d');

            $barisWaktu = $dataHarian->where(
                'periode_grafik',
                $waktuKey
            );

            $totalMasuk = (int) $barisWaktu
                ->where('jenis', 'Penerimaan')
                ->sum('total');

            $totalRefund = (int) $barisWaktu
                ->where('jenis', 'Refund')
                ->sum('total');

            $labelHarian[] = $grafikPerJam
                ? $waktuGrafik->format('H:00')
                : $waktuGrafik->format('d/m');

            $nilaiHarian[] = $totalMasuk - $totalRefund;

            if ($grafikPerJam) {
                $waktuGrafik->addHour();
            } else {
                $waktuGrafik->addDay();
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GRAFIK PENDAPATAN PER KANAL
        |--------------------------------------------------------------------------
        */

        $dataKanal = PendapatanService::query($periodePendapatan)
            ->select('kanal', 'jenis')
            ->selectRaw('SUM(jumlah) AS total')
            ->groupBy('kanal', 'jenis')
            ->get();

        $daftarKanal = [
            'WEB_WAHANA' => 'HTM & Wahana Online',
            'POS_HTM' => 'Kasir HTM',
            'OUTING_CLASS' => 'Paket Outing',
            'POS_MENU' => 'Kasir Menu',
            'POS_OLEHOLEH' => 'Kasir Oleh-Oleh',
            'WEB_LAIN' => 'Web Lainnya',
        ];

        $labelKanal = [];
        $nilaiKanal = [];

        foreach ($daftarKanal as $kodeKanal => $namaKanal) {

            $barisKanal = $dataKanal->where(
                'kanal',
                $kodeKanal
            );

            $masuk = (int) $barisKanal
                ->where('jenis', 'Penerimaan')
                ->sum('total');

            $refund = (int) $barisKanal
                ->where('jenis', 'Refund')
                ->sum('total');

            $labelKanal[] = $namaKanal;

            $nilaiKanal[] = $masuk - $refund;
        }

        $kanalLain = $dataKanal->filter(
            fn ($baris) => !array_key_exists(
                $baris->kanal,
                $daftarKanal
            )
        );

        if ($kanalLain->isNotEmpty()) {

            $labelKanal[] = 'Kanal Lainnya';

            $nilaiKanal[] =
                (int) $kanalLain
                    ->where('jenis', 'Penerimaan')
                    ->sum('total')
                -
                (int) $kanalLain
                    ->where('jenis', 'Refund')
                    ->sum('total');
        }

        $grafikPendapatan = [
            'harian' => [
                'labels' => $labelHarian,
                'values' => $nilaiHarian,
            ],
            'kanal' => [
                'labels' => $labelKanal,
                'values' => $nilaiKanal,
            ],
        ];

        // =============================================
        // RINGKASAN REFUND HTM/WAHANA HARI INI
        // =============================================

        $refundHariIni = PendapatanService::query(
            $periodePendapatan,
            'WEB_WAHANA'
        )
            ->where('jenis', 'Refund')
            ->get();

        $pesananRefundHariIni = Pesanan::query()
            ->whereIn(
                'id_pesanan',
                $refundHariIni->pluck('id_pesanan')
            )
            ->get();

        $jumlahPelangganRefund = $pesananRefundHariIni
            ->map(function ($pesanan) {

                $nomor = preg_replace(
                    '/\D/',
                    '',
                    (string) $pesanan->no_wa
                );

                if (str_starts_with($nomor, '0')) {
                    $nomor = '62' . substr($nomor, 1);
                } elseif (str_starts_with($nomor, '8')) {
                    $nomor = '62' . $nomor;
                }

                return $nomor !== ''
                    ? $nomor
                    : 'pesanan-' . $pesanan->id_pesanan;

            })
            ->unique()
            ->count();

        $jumlahTiketRefundHariIni =
            (int) \App\Models\RiwayatPerubahanPesanan::query()
                ->where('jenis_perubahan', 'Refund')
                ->whereIn(
                    'id_transaksi_pembayaran',
                    $refundHariIni->pluck('id')
                )
                ->sum('qty_refund');

        $ringkasanRefundHariIni = [

            'pelanggan' => $jumlahPelangganRefund,

            'pesanan' => $pesananRefundHariIni->count(),

            'tiket' => $jumlahTiketRefundHariIni,

            'nominal' => (int) $refundHariIni->sum('jumlah'),
        ];

        // =============================================
        // RINGKASAN REFUND SELURUH KANAL
        // =============================================

        $transaksiRefundGlobal = PendapatanService::query(
            $periodePendapatan
        )
            ->where('jenis', 'Refund')
            ->get();

        $ringkasanRefundGlobal = [
            'jumlah_transaksi' => $transaksiRefundGlobal
                ->count(),

            'jumlah_pesanan' => $transaksiRefundGlobal
                ->pluck('id_pesanan')
                ->unique()
                ->count(),

            'nominal' => (int) $transaksiRefundGlobal
                ->sum('jumlah'),

            'refund_htm_wahana' => (int) $transaksiRefundGlobal
                ->where('kanal', 'WEB_WAHANA')
                ->sum('jumlah'),

            'refund_outing' => (int) $transaksiRefundGlobal
                ->where('kanal', 'OUTING_CLASS')
                ->sum('jumlah'),

            'refund_menu' => (int) $transaksiRefundGlobal
                ->where('kanal', 'POS_MENU')
                ->sum('jumlah'),

            'refund_oleholeh' => (int) $transaksiRefundGlobal
                ->where('kanal', 'POS_OLEHOLEH')
                ->sum('jumlah'),
        ];

        // =============================================
        // RINGKASAN RESCHEDULE SELURUH WISATA
        // =============================================

        $rentangReschedule = PendapatanService::rentang(
            $periodePendapatan
        );

        $awalReschedule = \Illuminate\Support\Carbon::parse(
            $rentangReschedule[0],
            'Asia/Jakarta'
        );

        $akhirReschedule = \Illuminate\Support\Carbon::parse(
            $rentangReschedule[1],
            'Asia/Jakarta'
        );

        // Reschedule HTM dan Wahana
        $riwayatRescheduleWisata = \Illuminate\Support\Facades\DB::table(
            'riwayat_perubahan_pesanans'
        )
            ->where('jenis_perubahan', 'Reschedule')
            ->whereBetween('diproses_pada', [
                $awalReschedule->toDateTimeString(),
                $akhirReschedule->toDateTimeString(),
            ])
            ->get();

        $totalRescheduleWisata = $riwayatRescheduleWisata
            ->pluck('kode_perubahan')
            ->filter()
            ->unique()
            ->count();

        // Reschedule Paket Outing
        $totalRescheduleOuting = 0;

        $reservasiDenganCatatan = ReservasiOuting::query()
            ->whereNotNull('catatan_admin')
            ->where('catatan_admin', 'like', '%Reschedule dari%')
            ->get(['id_reservasi', 'catatan_admin']);

        foreach ($reservasiDenganCatatan as $reservasi) {

            $barisCatatan = preg_split(
                '/\R/',
                (string) $reservasi->catatan_admin
            );

            foreach ($barisCatatan as $baris) {

                if (!preg_match(
                    '/^(\d{2}\/\d{2}\/\d{4} \d{2}:\d{2})\s*-\s*Reschedule dari\b/i',
                    trim($baris),
                    $hasil
                )) {
                    continue;
                }

                try {
                    $waktuReschedule =
                        \Illuminate\Support\Carbon::createFromFormat(
                            '!d/m/Y H:i',
                            $hasil[1],
                            'Asia/Jakarta'
                        );

                    if (
                        $waktuReschedule &&
                        $waktuReschedule->betweenIncluded(
                            $awalReschedule,
                            $akhirReschedule
                        )
                    ) {
                        $totalRescheduleOuting++;
                    }

                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        $ringkasanReschedule = [
            'htm_wahana' => $totalRescheduleWisata,

            'outing' => $totalRescheduleOuting,

            'total' =>
                $totalRescheduleWisata
                + $totalRescheduleOuting,
        ];

        $monitoringAssignmentOutlet = [
            'total_tanpa_outlet' => TiketWahana::query()
                ->whereNull('id_outlet')
                ->count(),

            'tersedia_tanpa_outlet' => TiketWahana::query()
                ->whereNull('id_outlet')
                ->where('status', 'Tersedia')
                ->count(),

            'tidak_tersedia_tanpa_outlet' => TiketWahana::query()
                ->whereNull('id_outlet')
                ->where('status', 'Tidak Tersedia')
                ->count(),

            'total_terhubung' => TiketWahana::query()
                ->whereNotNull('id_outlet')
                ->count(),

            'outlet_aktif' => Outlet::query()
                ->where('status', 'Aktif')
                ->count(),
        ];

        $rekonsiliasiWisata =
        PendapatanService::rekonsiliasiWisata(
            $periodePendapatan
        );

        $dashboardData = [

            'periode_pendapatan' => $periodePendapatan,

            'pendapatan_global' => $ringkasanPendapatanGlobal,

            'pendapatan_menu' => $ringkasanPendapatanMenu,

            'pendapatan_oleholeh' => $ringkasanPendapatanOlehOleh,

            'pendapatan_outing' => $ringkasanPendapatanOuting,

            'pendapatan_wisata' => $ringkasanPendapatanWisata,

            'rekonsiliasi_wisata' => $rekonsiliasiWisata,

            'ringkasan_tanpa_outlet' => $ringkasanTanpaOutlet,

            'monitoring_assignment_outlet' => $monitoringAssignmentOutlet,

            'ringkasan_refund_global' => $ringkasanRefundGlobal,

            'ringkasan_reschedule' => $ringkasanReschedule,

            'page_title' =>
                'Dashboard Administrator',

            'page_description' =>
                'Kelola data Menu, Wahana, Oleh-Oleh, Paket Bundling, dan Event.',

            'role' =>
                'Administrator',

            'user_name' =>
                $user->nama
                ?? $user->name
                ?? 'Administrator',

            'user_email' =>
                $user->email
                ?? '-',

            /*
            |--------------------------------------------------------------------------
            | RINGKASAN JUMLAH DATA
            |--------------------------------------------------------------------------
            | Disediakan sebagai satu paket agar Blade dashboard dapat
            | membaca seluruh jumlah master data dengan mudah.
            */
            'total_data_master' =>
                $statistics['total_menu']
                + $statistics['total_wahana']
                + $statistics['total_htm']
                + $statistics['total_oleholeh']
                + $statistics['total_bundling']
                + $statistics['total_event']
                + $statistics['total_outlet'],
        ];


        /*
        |--------------------------------------------------------------------------
        | MASTER DATA
        |--------------------------------------------------------------------------
        */

        $masterData = [

            [
                'title' => 'Menu',

                'description' =>
                    'Kelola makanan, minuman, sambal, dan menu lainnya.',

                'icon' => 'fa-utensils',

                'url' => $menuUrl,

                'type' => 'menu',
            ],


            [
                'title' => 'Wahana',

                'description' =>
                    'Kelola tiket dan informasi wahana.',

                'icon' => 'fa-ticket',

                'url' => $wahanaUrl,

                'type' => 'wahana',
            ],


            [
                'title' => 'Oleh-Oleh',

                'description' =>
                    'Kelola produk oleh-oleh, harga, stok, dan status.',

                'icon' => 'fa-bag-shopping',

                'url' => $oleholehUrl,

                'type' => 'oleholeh',
            ],


            [
                'title' => 'Paket Bundling',

                'description' =>
                    'Kelola paket bundling beserta menu dan wahana.',

                'icon' => 'fa-boxes-stacked',

                'url' => $bundlingUrl,

                'type' => 'bundling',
            ],


            [
                'title' => 'Event',

                'description' =>
                    'Kelola event yang akan datang.',

                'icon' => 'fa-calendar-days',

                'url' => $eventUrl,

                'type' => 'event',
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | SIDEBAR
        |--------------------------------------------------------------------------
        */

        $sidebar = [

            [
                'title' => 'Home',

                'icon' => 'fa-house',

                'url' => $this->resolveRoute(
                    'admin.dashboard',
                    '/admin'
                ),

                'active' =>
                    $this->isDashboardActive(),
            ],


            [
                'title' => 'Menu',

                'icon' => 'fa-utensils',

                'url' => $menuUrl,

                'active' =>
                    $this->isCurrentUrl($menuUrl),
            ],


            [
                'title' => 'Wahana',

                'icon' => 'fa-ticket',

                'url' => $wahanaUrl,

                'active' =>
                    $this->isCurrentUrl($wahanaUrl),
            ],


            [
                'title' => 'Oleh-Oleh',

                'icon' => 'fa-bag-shopping',

                'url' => $oleholehUrl,

                'active' =>
                    $this->isCurrentUrl($oleholehUrl),
            ],


            [
                'title' => 'Paket Bundling',

                'icon' => 'fa-boxes-stacked',

                'url' => $bundlingUrl,

                'active' =>
                    $this->isCurrentUrl($bundlingUrl),
            ],


            [
                'title' => 'Event',

                'icon' => 'fa-calendar-days',

                'url' => $eventUrl,

                'active' =>
                    $this->isCurrentUrl($eventUrl),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | SHORTCUT
        |--------------------------------------------------------------------------
        */

        $shortcut = [

            [
                'title' => 'Kelola Menu',

                'description' =>
                    'Tambah, edit, hapus, dan lihat menu.',

                'icon' => 'fa-utensils',

                'url' => $menuUrl,
            ],


            [
                'title' => 'Kelola Wahana',

                'description' =>
                    'Tambah, edit, hapus, dan lihat wahana.',

                'icon' => 'fa-ticket',

                'url' => $wahanaUrl,
            ],


            [
                'title' => 'Kelola Oleh-Oleh',

                'description' =>
                    'Tambah, edit, hapus, dan lihat oleh-oleh.',

                'icon' => 'fa-bag-shopping',

                'url' => $oleholehUrl,
            ],


            [
                'title' => 'Paket Bundling',

                'description' =>
                    'Tambah, edit, hapus, dan lihat paket bundling.',

                'icon' => 'fa-boxes-stacked',

                'url' => $bundlingUrl,
            ],


            [
                'title' => 'Kelola Event',

                'description' =>
                    'Tambah, edit, hapus, dan lihat event yang akan datang.',

                'icon' => 'fa-calendar-days',

                'url' => $eventUrl,
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'Admin.dashboard',
            [
                'user' => $user,
                'statistics' => $statistics,
                'pendapatan' => $pendapatan,
                'periodeOutlet' => $periodeOutlet,
                'ringkasanOutlet' => $ringkasanOutlet,
                'ringkasanPenjualanWahana' => $ringkasanPenjualanWahana,
                'totalPengunjung' => $totalPengunjung,
                'totalPengunjungReguler' => $totalPengunjungReguler,
                'totalPengunjungOuting' => $totalPengunjungOuting,
                'grafikPendapatan' => $grafikPendapatan,
                'ringkasanPesanan' => $ringkasanPesanan,
                'dashboardData' => $dashboardData,
                'masterData' => $masterData,
                'sidebar' => $sidebar,
                'shortcut' => $shortcut,
                'menuUrl' => $menuUrl,
                'wahanaUrl' => $wahanaUrl,
                'oleholehUrl' => $oleholehUrl,
                'bundlingUrl' => $bundlingUrl,
                'eventUrl' => $eventUrl,
                'periodeOuting' => $periodeOuting,
                'ringkasanOuting' => $ringkasanOuting,
                'ringkasanPerPaketOuting' => $ringkasanPerPaketOuting,
            ]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | REDIRECT BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    private function redirectByRole(
        ?string $role,
        $guard
    ) {

        /*
        |--------------------------------------------------------------------------
        | KASIR MENU
        |--------------------------------------------------------------------------
        */

        if ($role === 'kasir_menu') {

            $routes = [
                'kasir.menu.dashboard',
                'kasir.menu.orders',
            ];

            foreach ($routes as $routeName) {

                if (Route::has($routeName)) {

                    return redirect()
                        ->route($routeName);
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | KASIR WAHANA
        |--------------------------------------------------------------------------
        */

        if ($role === 'kasir_wahana') {

            $routes = [
                'kasir.wahana.dashboard',
                'kasir.wahana.orders',
            ];

            foreach ($routes as $routeName) {

                if (Route::has($routeName)) {

                    return redirect()
                        ->route($routeName);
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | KASIR OLEH-OLEH
        |--------------------------------------------------------------------------
        */

        if ($role === 'kasir_oleholeh') {

            $routes = [
                'kasir.oleholeh.dashboard',
                'kasir.oleholeh.orders',
            ];

            foreach ($routes as $routeName) {

                if (Route::has($routeName)) {

                    return redirect()
                        ->route($routeName);
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | ROLE TIDAK DIKENALI
        |--------------------------------------------------------------------------
        */

        $guard->logout();

        return redirect()
            ->route('admin.login')
            ->with(
                'error',
                'Role akun tidak dikenali atau halaman tujuan belum tersedia.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESOLVE ROUTE
    |--------------------------------------------------------------------------
    */

    private function resolveRoute(
        string $routeName,
        string $fallback
    ): string {

        if (
            $routeName !== '' &&
            Route::has($routeName)
        ) {
            return route($routeName);
        }


        return url(
            ltrim($fallback, '/')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVE DASHBOARD
    |--------------------------------------------------------------------------
    */

    private function isDashboardActive(): bool
    {
        $routeName = request()
            ->route()
            ?->getName() ?? '';

        return in_array(
            $routeName,
            [
                'admin.dashboard',
                'admin.home',
            ],
            true
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ACTIVE URL
    |--------------------------------------------------------------------------
    */

    private function isCurrentUrl(
        ?string $url
    ): bool {

        if (!$url) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | URL LENGKAP
        |--------------------------------------------------------------------------
        */

        if (
            request()->fullUrlIs($url) ||
            request()->url() === $url
        ) {
            return true;
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL PATH
        |--------------------------------------------------------------------------
        */

        $path = parse_url(
            $url,
            PHP_URL_PATH
        );


        if (!$path) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN PATH
        |--------------------------------------------------------------------------
        */

        $path = trim(
            $path,
            '/'
        );


        if ($path === '') {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | COCOKKAN SUBPATH
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | /admin/event
        | /admin/event/create
        | /admin/event/1/edit
        |
        | semuanya membuat menu Event aktif.
        |
        */

        return request()->is(
            $path . '*'
        );
    }
}