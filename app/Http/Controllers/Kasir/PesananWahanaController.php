<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use App\Models\DetailPesanan;
use App\Models\RiwayatPenggunaanTiket;
use App\Models\TransaksiPembayaran;
use App\Models\RiwayatPerubahanPesanan;
use App\Services\PendapatanService;

class PesananWahanaController extends Controller
{
    private function getOutletAktif()
    {
        $kasir = Auth::guard('admin')->user();

        abort_unless(
            $kasir && $kasir->role === 'kasir_wahana',
            403,
            'Anda tidak memiliki akses sebagai kasir wahana.'
        );

        $outlet = $kasir->outlet()
            ->where('status', 'Aktif')
            ->first();

        abort_unless(
            $outlet,
            403,
            'Akun kasir belum memiliki outlet aktif. Hubungi Administrator.'
        );

        return $outlet;
    }
    
    public function index(Request $request): View
    {
        $outlet = $this->getOutletAktif();
        $idOutlet = (int) $outlet->id_outlet;
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $allowedStatuses = [
            'Menunggu Pembayaran',
            'Menunggu Pengambilan',
            'Lunas',
            'Selesai',
            'Batal',
            'Pembayaran Gagal',
            'Refund Diproses',
            'Refund Berhasil',
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        // Hanya pesanan yang memiliki tiket wahana satuan.
        // Item paket bundling tidak dimasukkan sebagai tiket satuan.
        $query = Pesanan::query()
            ->where('kode_pesanan', 'not like', 'POSH-%')
            ->whereHas('details', function (Builder $q) use ($idOutlet) {

                $q->whereNotNull('id_tiket_wahana')
                ->whereNull('id_paket_bundling')
                ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {

                    $tiket->where('id_outlet', $idOutlet);

                });

            })
            ->with([
                'details' => function ($q) use ($idOutlet) {

                    $q->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {

                        $tiket->where('id_outlet', $idOutlet);

                    })
                    ->with([
                        'pesanan',
                        'tiketWahana',
                        'riwayatPerubahanPesanans' => function ($riwayat) {
                            $riwayat->orderByDesc('diproses_pada')
                                ->orderByDesc('id_riwayat_perubahan');
                        },
                    ]);
                },
            ]);

        /*
        |--------------------------------------------------------------------------
        | IDENTITAS DAN STATISTIK OUTLET KASIR
        |--------------------------------------------------------------------------
        */

        $hariIni = now('Asia/Jakarta')->toDateString();

        $daftarWahanaOutlet = $outlet->tiketWahanas()
            ->orderBy('nama_wahana')
            ->get();

        // Jumlah pesanan yang dibuat hari ini berdasarkan WIB.
        $awalPesananHariIni = now('Asia/Jakarta')
            ->startOfDay()
            ->setTimezone('UTC');

        $akhirPesananHariIni = now('Asia/Jakarta')
            ->setTimezone('UTC');

        $totalPesananHariIni = (clone $query)
            ->whereBetween('created_at', [
                $awalPesananHariIni->toDateTimeString(),
                $akhirPesananHariIni->toDateTimeString(),
            ])
            ->count();

        // Pesanan yang masih menunggu pembayaran.
        $totalMenungguPembayaran = (clone $query)
            ->where('status', 'Menunggu Pembayaran')
            ->count();

        // Detail tiket lunas milik outlet untuk kunjungan hari ini.
        $detailKunjunganHariIni = DetailPesanan::query()
            ->whereNotNull('id_tiket_wahana')
            ->whereNull('id_paket_bundling')
            ->whereDate('tanggal_kunjungan', $hariIni)
            ->whereHas('tiketWahana', function ($tiket) use ($idOutlet) {
                $tiket->where('id_outlet', $idOutlet);
            })
            ->whereIn(
                'id_pesanan',
                Pesanan::query()
                    ->where('kode_pesanan', 'not like', 'POSH-%')
                    ->whereIn('status', [
                        'Menunggu Pengambilan',
                        'Lunas',
                        'Selesai',
                    ])
                    ->select('id_pesanan')
                    )
                    ->with('pesanan')
                    ->get();

        $statistikOutlet = [
            'pesanan_hari_ini' => $totalPesananHariIni,

            'menunggu_pembayaran' => $totalMenungguPembayaran,

            'tiket_digunakan' => (int) $detailKunjunganHariIni
                ->sum('qty_terpakai'),

            'tiket_belum_digunakan' => (int) $detailKunjunganHariIni
                ->sum(function ($detail) {

                    if ($detail->pesanan?->isTerkunciRefund()) {
                        return 0;
                    }

                    return $detail->qty_dapat_digunakan;
                }),
        ];

        // Pencarian hanya menggunakan nama atau nomor WhatsApp.
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('nama_pelanggan', 'like', '%' . $search . '%')
                  ->orWhere('no_wa', 'like', '%' . $search . '%');
            });
        }

        if ($status === 'Refund Diproses') {

            $query->where('status_refund', 'Diproses');

        } elseif ($status === 'Refund Berhasil') {

            $query->where('status_refund', 'Berhasil');

        } elseif ($status !== '') {

            $query->where('status', $status)
                ->where(function (Builder $q) {
                    $q->whereNull('status_refund')
                        ->orWhereNotIn('status_refund', [
                            'Diproses',
                            'Berhasil',
                        ]);
                });
        }

        $pesanans = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pos-wahana.index', [
            'pesanans' => $pesanans,
            'search' => $search,
            'status' => $status,
            'kasir' => Auth::guard('admin')->user(),
            'outlet' => $outlet,
            'daftarWahanaOutlet' => $daftarWahanaOutlet,
            'statistikOutlet' => $statistikOutlet,
        ]);
    }

    public function riwayat(Request $request): View
    {
        $outlet = $this->getOutletAktif();
        $idOutlet = (int) $outlet->id_outlet;

        $kasir = Auth::guard('admin')->user();

        $search = trim((string) $request->input('search', ''));

        $sekarang = now('Asia/Jakarta');

        $awalHariUtc = $sekarang->copy()
            ->startOfDay()
            ->setTimezone('UTC');

        $akhirHariUtc = $sekarang->copy()
            ->setTimezone('UTC');

        // Membatasi riwayat berdasarkan outlet kasir.
        $query = RiwayatPenggunaanTiket::query()
            ->whereHas('detailPesanan', function ($detail) use ($idOutlet) {
                $detail->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->whereHas('tiketWahana', function ($tiket) use ($idOutlet) {
                        $tiket->where('id_outlet', $idOutlet);
                    });
            });

        // Total tiket yang diverifikasi hari ini.
        $totalTiketDigunakan = (int) (clone $query)
            ->whereBetween('created_at', [
                $awalHariUtc->toDateTimeString(),
                $akhirHariUtc->toDateTimeString(),
            ])
            ->sum('qty_digunakan');

        // Ambil pesanan yang berhasil dibayar hari ini
        // melalui service pendapatan terpusat.
        $idPesananDibayar = PendapatanService::query(
            'hari_ini',
            'WEB_WAHANA'
        )
            ->where('metode_pembayaran', 'QRIS')
            ->where('jenis', 'Penerimaan')
            ->select('id_pesanan')
            ->distinct();

        // Ambil detail pembayaran khusus outlet kasir.
        $detailPenjualan = DetailPesanan::query()
            ->whereIn('id_pesanan', $idPesananDibayar)
            ->whereNotNull('id_tiket_wahana')
            ->whereNull('id_paket_bundling')
            ->whereHas('tiketWahana', function ($tiket) use ($idOutlet) {
                $tiket->where('id_outlet', $idOutlet);
            })
            ->with('tiketWahana')
            ->get();

        // Refund yang benar-benar tercatat hari ini
        // berdasarkan outlet pada saat refund diproses.
        $idTransaksiRefundHariIni = PendapatanService::query(
            'hari_ini',
            'WEB_WAHANA'
        )
            ->where('jenis', 'Refund')
            ->where('metode_pembayaran', 'QRIS')
            ->select('id');

        $detailRefundHariIni = RiwayatPerubahanPesanan::query()
            ->where('jenis_perubahan', 'Refund')
            ->where('id_outlet', $idOutlet)
            ->whereIn(
                'id_transaksi_pembayaran',
                $idTransaksiRefundHariIni
            )
            ->with('detailPesanan')
            ->get();

        $totalPenerimaanQris = (int) $detailPenjualan
            ->sum('subtotal');

        $totalRefundQris = (int) $detailRefundHariIni
            ->sum('nominal_refund');

        $totalPendapatanBersih =
            $totalPenerimaanQris - $totalRefundQris;

        // Pendapatan masing-masing wahana dalam outlet.
        $perWahana = $outlet->tiketWahanas()
            ->orderBy('nama_wahana')
            ->get()
            ->map(function ($wahana) use (
            $detailPenjualan,
            $detailRefundHariIni
        ) {
            $details = $detailPenjualan->where(
                'id_tiket_wahana',
                $wahana->id_tiket_wahana
            );

            $refunds = $detailRefundHariIni->filter(
                fn ($riwayat) =>
                    (int) $riwayat->detailPesanan?->id_tiket_wahana
                    === (int) $wahana->id_tiket_wahana
            );

            $penerimaan = (int) $details->sum('subtotal');
            $refund = (int) $refunds->sum('nominal_refund');

            return [
                'nama' => $wahana->nama_wahana,
                'total' => $penerimaan - $refund,
                'penerimaan' => $penerimaan,
                'refund' => $refund,
                'jumlah_tiket' => (int) $details->sum('qty'),
                'jumlah_tiket_refund' => (int) $refunds->sum('qty_refund'),
            ];
        })
        ->values();

        // Data monitoring untuk Blade.
        $monitoringWahana = [
        'tanggal' => $sekarang->format('d/m/Y'),

        'penerimaan_qris' => $totalPenerimaanQris,

        'refund_qris' => $totalRefundQris,

        'pendapatan_qris' => $totalPendapatanBersih,

        'jumlah_tiket_refund' => (int) $detailRefundHariIni
            ->sum('qty_refund'),

        'tiket_digunakan' => $totalTiketDigunakan,

        'per_wahana' => $perWahana,
    ];

        // Pencarian nama pemesan atau WhatsApp.
        if ($search !== '') {
            $query->whereHas(
                'detailPesanan.pesanan',
                function ($pesanan) use ($search) {
                    $pesanan->where(function ($q) use ($search) {
                        $q->where(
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

        $riwayats = $query
            ->with([
                'detailPesanan.pesanan',
                'detailPesanan.tiketWahana',
            ])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.riwayat-verifikasi.index', [
            'riwayats' => $riwayats,
            'search' => $search,
            'monitoringWahana' => $monitoringWahana,
            'kasir' => $kasir,
            'outlet' => $outlet,
        ]);
    }

    public function cekPembayaran(int $id): RedirectResponse
    {
        $outlet = $this->getOutletAktif();

        $idOutlet = (int) $outlet->id_outlet;

        $pesanan = Pesanan::query()
            ->where('kode_pesanan', 'not like', 'POSH-%')
            ->where('id_pesanan', $id)
            ->where('metode_pembayaran', 'QRIS')
            ->whereHas('details', function (Builder $q) use ($idOutlet) {

                $q->whereNotNull('id_tiket_wahana')
                ->whereNull('id_paket_bundling')
                ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {

                    $tiket->where('id_outlet', $idOutlet);

                });

            })
            ->firstOrFail();

        if ($pesanan->isTerkunciRefund()) {
            return back()->with(
                'error',
                'Pesanan sedang atau telah di-refund. '
                . 'Pembayaran tidak dapat diperbarui.'
            );
        }

        if ($pesanan->status !== 'Menunggu Pembayaran') {
            return back()->with(
                'success',
                'Status pesanan saat ini: ' . $pesanan->status
            );
        }

        try {
            Config::$serverKey =
                config('services.midtrans.server_key');

            Config::$clientKey =
                config('services.midtrans.client_key');

            Config::$isProduction = filter_var(
                config('services.midtrans.is_production', false),
                FILTER_VALIDATE_BOOLEAN
            );

            $response = Transaction::status(
                $pesanan->kode_pesanan
            );

            // Pastikan respons benar-benar milik pesanan ini.
            $orderCocok =
                (string) ($response->order_id ?? '') ===
                (string) $pesanan->kode_pesanan;

            $nominalCocok = is_numeric(
                $response->gross_amount ?? null
            ) && (int) round(
                (float) $response->gross_amount * 100
            ) === (int) $pesanan->total_harga * 100;

            $mataUangCocok = strtoupper(
                (string) ($response->currency ?? 'IDR')
            ) === 'IDR';

            if (!$orderCocok || !$nominalCocok || !$mataUangCocok) {
                return back()->with(
                    'error',
                    'Data pembayaran Midtrans tidak sesuai.'
                );
            }

            $status = strtolower(
                (string) ($response->transaction_status ?? '')
            );

            $fraud = strtolower(
                (string) ($response->fraud_status ?? '')
            );

            $berhasil = $status === 'settlement'
                || ($status === 'capture' && $fraud === 'accept');


            if ($berhasil) {
                DB::transaction(function () use ($pesanan, $response) {
                    $locked = Pesanan::query()
                        ->where('id_pesanan', $pesanan->id_pesanan)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($locked->isTerkunciRefund()) {
                        throw new \RuntimeException(
                            'Status pembayaran tidak dapat diubah '
                            . 'karena pesanan sedang atau telah di-refund.'
                        );
                    }

                    if (!in_array(
                        $locked->status,
                        [
                            'Menunggu Pembayaran',
                            'Menunggu Pengambilan',
                            'Lunas',
                            'Selesai',
                        ],
                        true
                    )) {
                        throw new \RuntimeException(
                            'Status pembayaran tidak dapat diubah '
                            . 'karena status pesanan sudah berubah. '
                            . 'Hubungi Administrator.'
                        );
                    }

                    if ($locked->status === 'Menunggu Pembayaran') {
                        $locked->status = 'Menunggu Pengambilan';
                        $locked->save();
                    }

                    // Catat uang masuk hanya untuk transaksi
                    // yang berhasil dikonfirmasi Midtrans.
                    // Referensi unik mencegah pencatatan ganda.
                    if (in_array(
                        $locked->status,
                        ['Menunggu Pengambilan', 'Lunas', 'Selesai'],
                        true
                    )) {
                        $waktuPembayaran = now('Asia/Jakarta');

                        if (!empty($response->settlement_time)) {
                            $waktuPembayaran = \Carbon\Carbon::parse(
                                $response->settlement_time,
                                'Asia/Jakarta'
                            );
                        } elseif (!empty($response->transaction_time)) {
                            $waktuPembayaran = \Carbon\Carbon::parse(
                                $response->transaction_time,
                                'Asia/Jakarta'
                            );
                        }

                        TransaksiPembayaran::firstOrCreate(
                            [
                                'referensi' =>
                                    'QRIS-' . $locked->kode_pesanan,
                            ],
                            [
                                'id_pesanan' => $locked->id_pesanan,
                                'kanal' => 'WEB_WAHANA',
                                'metode_pembayaran' => 'QRIS',
                                'jenis' => 'Penerimaan',
                                'jumlah' => (int) $locked->total_harga,
                                'dibayar_pada' => $waktuPembayaran,
                                'keterangan' =>
                                    'Pembayaran tiket wahana melalui Midtrans',
                            ]
                        );
                    }
                });

                return back()->with(
                    'success',
                    'Pembayaran QRIS berhasil diverifikasi!'
                );
            }


            if (in_array(
                $status,
                ['deny', 'cancel', 'expire', 'failure'],
                true
            )) {
                DB::transaction(function () use ($pesanan) {
                    $locked = Pesanan::query()
                        ->where('id_pesanan', $pesanan->id_pesanan)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($locked->isTerkunciRefund()) {
                        throw new \RuntimeException(
                            'Status pembayaran tidak dapat diubah '
                            . 'karena pesanan sedang atau telah di-refund.'
                        );
                    }

                    if ($locked->status === 'Menunggu Pembayaran') {
                        $locked->status = 'Pembayaran Gagal';
                        $locked->save();
                    }
                });

                return back()->with(
                    'error',
                    'Pembayaran tidak berhasil atau telah kedaluwarsa.'
                );
            }

            return back()->with(
                'error',
                'Pembayaran masih menunggu konfirmasi Midtrans.'
            );

        } catch (\RuntimeException $e) {

            if (str_starts_with(
                $e->getMessage(),
                'Status pembayaran tidak dapat diubah'
            )) {
                return back()->with('error', $e->getMessage());
            }

            report($e);

            return back()->with(
                'error',
                'Gagal memeriksa pembayaran. Silakan coba lagi.'
            );

        } catch (\Throwable $e) {
            Log::warning('Pemeriksaan QRIS Kasir Wahana gagal', [
                'id_pesanan' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Gagal memeriksa pembayaran. Pastikan transaksi tersedia di Midtrans Sandbox.'
            );
        }
    }

    public function gunakanTiket(Request $request, int $idDetail): RedirectResponse
    {
        $outlet = $this->getOutletAktif();
        $idOutlet = (int) $outlet->id_outlet;
        // Jika form lama belum mengirim jumlah, gunakan 1 tiket.
        $validated = $request->validate([
            'qty_digunakan' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
            ],
        ], [
            'qty_digunakan.required' =>
                'Jumlah tiket yang digunakan wajib diisi.',
            'qty_digunakan.integer' =>
                'Jumlah tiket harus berupa angka bulat.',
            'qty_digunakan.min' =>
                'Minimal 1 tiket harus digunakan.',
        ]);

        $jumlahDigunakan = (int) (
            $validated['qty_digunakan'] ?? 1
        );

        try {
            $hasil = DB::transaction(function () use (
                $idDetail,
                $jumlahDigunakan,
                $idOutlet
            ) {
                // 1. Cari detail tiket sesuai outlet kasir.
                $detailAwal = DetailPesanan::query()
                    ->where('id_detail_pesanan', $idDetail)
                    ->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {

                        $tiket->where('id_outlet', $idOutlet);

                    })
                    ->first();

                if (!$detailAwal) {
                    throw new \RuntimeException(
                        'Tiket tidak ditemukan atau bukan milik outlet Anda.'
                    );
                }

                // 2. Kunci pesanan agar aman dari proses bersamaan.
                $pesanan = Pesanan::query()
                    ->where('kode_pesanan', 'not like', 'POSH-%')
                    ->where('id_pesanan', $detailAwal->id_pesanan)
                    ->lockForUpdate()
                    ->firstOrFail();

                // 3. Pastikan pembayaran sudah berhasil.
                if ($pesanan->isRefundDiproses()) {
                    throw new \RuntimeException(
                        'Pesanan sedang dalam proses refund. Tiket tidak dapat digunakan.'
                    );
                }

                if ($pesanan->isRefundBerhasil()) {
                    throw new \RuntimeException(
                        'Pesanan telah di-refund. Tiket tidak dapat digunakan.'
                    );
                }

                // Pastikan pembayaran sudah berhasil.
                if (!in_array(
                    $pesanan->status,
                    ['Menunggu Pengambilan', 'Lunas'],
                    true
                )) {
                    throw new \RuntimeException(
                        'Tiket belum dapat digunakan. Pastikan pembayaran sudah lunas.'
                    );
                }

                // 4. Kunci detail tiket sesuai outlet kasir.
                $detail = DetailPesanan::query()
                    ->where('id_detail_pesanan', $idDetail)
                    ->where('id_pesanan', $pesanan->id_pesanan)
                    ->whereNotNull('id_tiket_wahana')
                    ->whereNull('id_paket_bundling')
                    ->whereHas('tiketWahana', function (Builder $tiket) use ($idOutlet) {

                        $tiket->where('id_outlet', $idOutlet);

                    })
                    ->lockForUpdate()
                    ->firstOrFail();

                // 5. Validasi tanggal kunjungan.
                if (!$detail->tanggal_kunjungan) {
                    throw new \RuntimeException(
                        'Tanggal kunjungan tiket belum tersedia. Hubungi Admin.'
                    );
                }

                $tanggalTiket = $detail
                    ->tanggal_kunjungan
                    ->format('Y-m-d');

                $tanggalHariIni = now('Asia/Jakarta')
                    ->toDateString();

                if ($tanggalTiket > $tanggalHariIni) {
                    throw new \RuntimeException(
                        'Tiket belum berlaku. Tanggal kunjungan: ' .
                        $detail->tanggal_kunjungan->format('d-m-Y')
                    );
                }

                if ($tanggalTiket < $tanggalHariIni) {
                    throw new \RuntimeException(
                        'Tiket sudah melewati tanggal kunjungan dan tidak dapat digunakan.'
                    );
                }

                // 6. Periksa jumlah tiket dan refund.
                $qtyTotal = (int) $detail->qty;
                $qtyTerpakai = (int) ($detail->qty_terpakai ?? 0);
                $qtyRefund = (int) ($detail->qty_refund ?? 0);

                if (
                    $qtyTotal < 1 ||
                    $qtyTerpakai < 0 ||
                    $qtyRefund < 0 ||
                    ($qtyTerpakai + $qtyRefund) > $qtyTotal
                ) {
                    throw new \RuntimeException(
                        'Data jumlah tiket tidak valid. Hubungi Admin.'
                    );
                }

                if ($qtyRefund >= $qtyTotal) {
                    throw new \RuntimeException(
                        'Tiket telah di-refund dan tidak dapat digunakan.'
                    );
                }

                // 7. Cegah penggunaan ulang tiket yang sudah selesai.
                if ($detail->status_item === 'Selesai') {
                    throw new \RuntimeException(
                        'Seluruh tiket wahana ini sudah digunakan.'
                    );
                }

                $sisaTiket = $qtyTotal - $qtyTerpakai - $qtyRefund;

                if ($sisaTiket <= 0) {
                    throw new \RuntimeException(
                        'Tidak ada sisa tiket yang dapat digunakan.'
                    );
                }

                // 8. Jangan izinkan penggunaan melebihi sisa tiket.
                if ($jumlahDigunakan > $sisaTiket) {
                    throw new \RuntimeException(
                        'Jumlah tiket melebihi sisa yang tersedia. ' .
                        'Sisa tiket saat ini: ' . $sisaTiket . '.'
                    );
                }

                // 9. Tambahkan jumlah tiket yang digunakan.
                $detail->qty_terpakai =
                    $qtyTerpakai + $jumlahDigunakan;

                $sisaSetelahDigunakan =
                    $qtyTotal - $detail->qty_terpakai - $qtyRefund;

                // 10. Ubah status hanya jika semua tiket habis.
                $detail->status_item =
                    $sisaSetelahDigunakan === 0
                        ? 'Selesai'
                        : 'Menunggu';

                $detail->save();

                // Catat setiap aktivitas penggunaan tiket.
                // Pencatatan berada dalam transaksi database yang sama.
                $kasir = Auth::guard('admin')->user();

                if (!$kasir) {
                    throw new \RuntimeException(
                        'Sesi kasir tidak ditemukan. Silakan login kembali.'
                    );
                }

                RiwayatPenggunaanTiket::create([
                    'id_detail_pesanan' => $detail->id_detail_pesanan,
                    'id_kasir' => $kasir->getAuthIdentifier(),
                    'nama_kasir' => $kasir->nama
                        ?? $kasir->name
                        ?? 'Kasir',
                    'qty_digunakan' => $jumlahDigunakan,
                ]);


                // 11. Periksa apakah seluruh detail pesanan selesai.
                $masihAdaItem = DetailPesanan::query()
                    ->where('id_pesanan', $pesanan->id_pesanan)
                    ->where(function ($query) {
                        $query->whereNull('status_item')
                            ->orWhere('status_item', '!=', 'Selesai');
                    })
                    ->exists();

                if (!$masihAdaItem) {
                    $pesanan->status = 'Selesai';
                    $pesanan->save();
                }

                return [
                    'digunakan' => $jumlahDigunakan,
                    'sisa' => $sisaSetelahDigunakan,
                ];
            });

            return redirect()
                ->route('kasir.wahana.satuan.index')
                ->with(
                    'success',
                    $hasil['digunakan'] .
                    ' tiket berhasil digunakan. Sisa tiket: ' .
                    $hasil['sisa'] . '.'
                );

        } catch (\RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Gagal memverifikasi tiket. Silakan coba lagi.'
            );
        }
    }

}
