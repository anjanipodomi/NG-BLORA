<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ReservasiOuting;
use App\Models\Pesanan;
use App\Models\TransaksiPembayaran;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
class ReservasiOutingController extends Controller
{
    public function index(Request $request): View
    {
        $statusOptions = ReservasiOuting::STATUS_OPTIONS;

        $statusPembayaranOptions = [
            'Belum Bayar',
            'Bayar Sebagian',
            'Lunas',
            'Pembayaran Gagal',
            'Refund Diproses',
            'Refund Berhasil',
        ];

        $request->validate([
            'search' => 'nullable|string|max:255',

            'status' => 'nullable|in:' .
                implode(',', $statusOptions),

            'status_pembayaran' => 'nullable|in:' .
                implode(',', $statusPembayaranOptions),

            'tanggal' => 'nullable|date_format:Y-m-d',
        ]);

        $search = trim((string) $request->input('search', ''));

        $status = (string) $request->input('status', '');

        $statusPembayaran = (string) $request->input(
            'status_pembayaran',
            ''
        );

        $tanggal = (string) $request->input('tanggal', '');

        $statusMap = [
            'Belum Terjadwal' => [
                'Belum Terjadwal',
                'Menunggu Persetujuan',
                'Menunggu Pembayaran',
                'Pembayaran Gagal',
            ],

            'Terjadwal' => [
                'Terjadwal',
                'Dikonfirmasi',
            ],

            'Sudah Digunakan' => [
                'Sudah Digunakan',
                'Sudah Datang',
                'Selesai',
            ],

            'Reservasi Dibatalkan' => [
                'Reservasi Dibatalkan',
                'Batal',
                'Ditolak',
            ],
        ];

        $statistik = [
            'total' => ReservasiOuting::count(),

            'menunggu' => ReservasiOuting::query()
                ->whereIn(
                    'status_reservasi',
                    $statusMap['Belum Terjadwal']
                )
                ->whereDoesntHave('pesanan', function ($p) {
                    $p->where('status_refund', 'Berhasil');
                })
                ->count(),

            'kunjungan_hari_ini' => ReservasiOuting::query()
                ->whereDate(
                    'tanggal_kunjungan',
                    now('Asia/Jakarta')->toDateString()
                )
                ->whereIn('status_reservasi', [
                    'Terjadwal',
                    'Dikonfirmasi',
                    'Sudah Datang',
                    'Sudah Digunakan',
                    'Selesai',
                ])
                ->whereDoesntHave('pesanan', function ($p) {
                    $p->whereIn('status_refund', [
                        'Diproses',
                        'Berhasil',
                    ]);
                })
                ->count(),

            'selesai' => ReservasiOuting::query()
                ->whereIn(
                    'status_reservasi',
                    $statusMap['Sudah Digunakan']
                )
                ->whereDoesntHave('pesanan', function ($p) {
                    $p->where('status_refund', 'Berhasil');
                })
                ->count(),
        ];

        $query = ReservasiOuting::with(
            'pesanan.details.paketBundling'
        );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {

                $q->where(
                    'nama_sekolah',
                    'like',
                    "%{$search}%"
                )->orWhereHas('pesanan', function ($p) use ($search) {

                    $p->where(
                        'nama_pelanggan',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'no_wa',
                        'like',
                        "%{$search}%"
                    )->orWhere(
                        'kode_pesanan',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        if ($tanggal !== '') {
            $query->whereDate(
                'tanggal_kunjungan',
                $tanggal
            );
        }

        if ($status !== '') {

            if ($status === 'Reservasi Dibatalkan') {

                $query->where(function ($q) use ($statusMap, $status) {

                    $q->whereIn(
                        'status_reservasi',
                        $statusMap[$status]
                    )->orWhereHas('pesanan', function ($p) {
                        $p->where('status_refund', 'Berhasil');
                    });
                });

            } else {

                $query->whereIn(
                    'status_reservasi',
                    $statusMap[$status]
                )->whereDoesntHave('pesanan', function ($p) {
                    $p->where('status_refund', 'Berhasil');
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        if ($statusPembayaran === 'Refund Diproses') {

            $query->whereHas('pesanan', function ($p) {
                $p->where('status_refund', 'Diproses');
            });

        } elseif ($statusPembayaran === 'Refund Berhasil') {

            $query->whereHas('pesanan', function ($p) {
                $p->where('status_refund', 'Berhasil');
            });

        } elseif ($statusPembayaran !== '') {

            $query->whereDoesntHave('pesanan', function ($p) {
                $p->whereIn('status_refund', [
                    'Diproses',
                    'Berhasil',
                ]);
            });

            $nominalDibayar = "GREATEST(0, COALESCE((
                SELECT SUM(
                    CASE
                        WHEN tp.jenis = 'Penerimaan'
                            THEN CAST(tp.jumlah AS SIGNED)
                        WHEN tp.jenis = 'Refund'
                            THEN -CAST(tp.jumlah AS SIGNED)
                        ELSE 0
                    END
                )
                FROM transaksi_pembayarans tp
                WHERE tp.id_pesanan = reservasi_outings.id_pesanan
                AND tp.kanal = 'OUTING_CLASS'
            ), 0))";

            $tagihan = 'COALESCE(
                reservasi_outings.total_final,
                reservasi_outings.total_estimasi
            )';

            $pembayaranGagal = function ($q) use ($statusMap) {

                $q->whereNotIn(
                    'status_reservasi',
                    $statusMap['Reservasi Dibatalkan']
                )->where(function ($gagal) {

                    $gagal->where(
                        'status_reservasi',
                        'Pembayaran Gagal'
                    )->orWhereHas('pesanan', function ($p) {
                        $p->where('status', 'Pembayaran Gagal');
                    });
                });
            };

            switch ($statusPembayaran) {

                case 'Lunas':

                    $query->whereRaw("$tagihan > 0")
                        ->whereRaw(
                            "$nominalDibayar >= $tagihan"
                        );

                    break;

                case 'Bayar Sebagian':

                    $query->whereRaw("$nominalDibayar > 0")
                        ->whereRaw(
                            "($tagihan <= 0 OR $nominalDibayar < $tagihan)"
                        );

                    break;

                case 'Pembayaran Gagal':

                    $query->whereRaw("$nominalDibayar = 0")
                        ->where($pembayaranGagal);

                    break;

                case 'Belum Bayar':

                    $query->whereRaw("$nominalDibayar = 0")
                        ->whereNot($pembayaranGagal);

                    break;
            }
        }

        $reservasis = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Admin.reservasi-outing.index',
            compact(
                'reservasis',
                'statistik',
                'search',
                'status',
                'statusOptions',
                'statusPembayaran',
                'statusPembayaranOptions',
                'tanggal'
            )
        );
    }    

    public function show(int $id): View
    {
        $reservasi = ReservasiOuting::with(['pesanan.details.paketBundling','pesanan.transaksiPembayarans'])->findOrFail($id);
        $jadwalLain = ReservasiOuting::with('pesanan')
        ->where('id_reservasi', '!=', $id)
        ->whereDate(
            'tanggal_kunjungan',
            $reservasi->tanggal_kunjungan->toDateString()
        )
        ->whereIn('status_reservasi', [
            ReservasiOuting::STATUS_BELUM_TERJADWAL,
            ReservasiOuting::STATUS_TERJADWAL,
            ReservasiOuting::STATUS_SUDAH_DIGUNAKAN,
            'Menunggu Persetujuan',
            'Menunggu Pembayaran',
            'Pembayaran Gagal',
            'Dikonfirmasi',
            'Sudah Datang',
            'Selesai',
        ])
        ->whereDoesntHave('pesanan', function ($p) {
            $p->where('status_refund', 'Berhasil');
        })
        ->get();
        return view('Admin.reservasi-outing.show',compact('reservasi','jadwalLain'));
    }
    private function gagal(string $pesan): void
    {
        throw ValidationException::withMessages(['reservasi'=>$pesan]);
    }

    private function proses(
        int $id,
        callable $aksi,
        string $pesan,
        bool $izinkanProsesRefund = false
    ): RedirectResponse
    {
        DB::transaction(function () use (
            $id,
            $aksi,
            $izinkanProsesRefund
        ) {
            $awal = ReservasiOuting::findOrFail($id);

            $p = Pesanan::query()
                ->lockForUpdate()
                ->findOrFail($awal->id_pesanan);

            $r = ReservasiOuting::query()
                ->lockForUpdate()
                ->findOrFail($id);

            if ($p->isRefundBerhasil()) {
                $this->gagal(
                    'Reservasi telah direfund dan tidak dapat dikelola kembali.'
                );
            }

            if ($p->isRefundDiproses() && !$izinkanProsesRefund) {
                $this->gagal(
                    'Reservasi sedang dalam proses refund.'
                );
            }

            $aksi($r, $p);
        });

        return redirect()
            ->route('admin.reservasi-outing.show', $id)
            ->with('success', $pesan);
    }

    private function catatan(ReservasiOuting $r,string $isi): void
    {
        $r->catatan_admin = trim(($r->catatan_admin ?? '')."\n".now('Asia/Jakarta')->format('d/m/Y H:i').' - '.$isi);
    }

    public function konfirmasiJadwal(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'ketersediaan' => 'required|in:Tersedia,Tidak Tersedia',

            'catatan' => [
                'required_if:ketersediaan,Tidak Tersedia',
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if (!$r->bisaKonfirmasiJadwal()) {
                $this->gagal(
                    'Reservasi belum memenuhi syarat konfirmasi jadwal.'
                );
            }

            $catatan = trim($v['catatan'] ?? '');

            if ($v['ketersediaan'] === 'Tersedia') {

                $r->status_reservasi =
                    ReservasiOuting::STATUS_TERJADWAL;

                $r->disetujui_pada = now('Asia/Jakarta');

                $r->dikonfirmasi_pada = now('Asia/Jakarta');

                $r->ditolak_pada = null;

                $this->catatan(
                    $r,
                    'Jadwal tersedia dan telah dikonfirmasi Admin.'
                    . ($catatan !== '' ? ' Catatan: ' . $catatan : '')
                );

            } else {

                if ($catatan === '') {
                    $this->gagal(
                        'Alasan jadwal tidak tersedia wajib diisi.'
                    );
                }

                $r->status_reservasi =
                    ReservasiOuting::STATUS_BELUM_TERJADWAL;

                $r->ditolak_pada = now('Asia/Jakarta');

                $r->disetujui_pada = null;

                $r->dikonfirmasi_pada = null;

                $this->catatan(
                    $r,
                    'Jadwal tidak tersedia. Alasan: ' . $catatan
                );
            }

            $r->save();

        }, 'Hasil pemeriksaan ketersediaan jadwal berhasil disimpan.');
    }

    public function simpanCatatan(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'catatan_admin' => 'required|string|min:3|max:1000',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if ($r->isReservasiDibatalkan()) {
                $this->gagal(
                    'Reservasi yang dibatalkan tidak dapat dikelola.'
                );
            }

            $isi = trim($v['catatan_admin']);

            if (mb_strlen($isi) < 3) {
                $this->gagal(
                    'Catatan Admin minimal terdiri dari 3 karakter.'
                );
            }

            $this->catatan(
                $r,
                'Catatan Admin: ' . $isi
            );

            $r->save();

        }, 'Catatan Admin berhasil ditambahkan.');
    }

    public function ubahTanggal(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'tanggal_kunjungan' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' .
                    now('Asia/Jakarta')->toDateString(),
            ],

            'alasan' => 'required|string|min:5|max:500',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if (
                !$r->isBelumTerjadwal()
                && !$r->isTerjadwal()
            ) {
                $this->gagal(
                    'Reservasi tidak dapat dijadwalkan ulang.'
                );
            }

            if (
                $r->kedatangan_pada !== null
                || (int) $r->jumlah_peserta_aktual > 0
            ) {
                $this->gagal(
                    'Reservasi yang sudah digunakan tidak dapat dijadwalkan ulang.'
                );
            }

            $lama = $r->tanggal_kunjungan->toDateString();

            if ($lama === $v['tanggal_kunjungan']) {
                $this->gagal(
                    'Tanggal baru tidak boleh sama dengan tanggal sebelumnya.'
                );
            }

            $r->tanggal_kunjungan =
                $v['tanggal_kunjungan'];

            $r->status_reservasi =
                ReservasiOuting::STATUS_BELUM_TERJADWAL;

            $r->dikonfirmasi_pada = null;

            $r->disetujui_pada = null;

            $r->ditolak_pada = null;

            $this->catatan(
                $r,
                'Reschedule dari ' . $lama
                . ' ke ' . $v['tanggal_kunjungan']
                . '. Alasan: ' . $v['alasan']
            );

            $r->save();

            $p->details()
                ->whereNotNull('id_paket_bundling')
                ->update([
                    'tanggal_kunjungan' =>
                        $v['tanggal_kunjungan'],
                ]);

        }, 'Tanggal kunjungan berhasil diubah. Silakan konfirmasi kembali ketersediaan jadwal.');
    }
    public function kedatangan(Request $request, int $id): RedirectResponse
    {
        $v = $request->validate([
            'jumlah_peserta_aktual' => [
                'required',
                'integer',
                'min:1',
                'max:40',
            ],
        ], [
            'jumlah_peserta_aktual.required' =>
                'Jumlah peserta yang hadir wajib diisi.',
            'jumlah_peserta_aktual.integer' =>
                'Jumlah peserta harus berupa bilangan bulat.',
            'jumlah_peserta_aktual.min' =>
                'Minimal terdapat 1 peserta yang hadir.',
            'jumlah_peserta_aktual.max' =>
                'Maksimal 40 peserta dalam satu rombongan.',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if (
                !in_array(
                    $r->status_reservasi,
                    ['Terjadwal', 'Dikonfirmasi'],
                    true
                ) ||
                $r->tanggal_kunjungan->toDateString() !==
                    now('Asia/Jakarta')->toDateString()
            ) {
                $this->gagal(
                    'Kedatangan hanya dapat dikonfirmasi pada tanggal kunjungan.'
                );
            }

            $r->jumlah_peserta_aktual =
                (int) $v['jumlah_peserta_aktual'];

            $r->status_reservasi = 'Sudah Datang';

            $r->kedatangan_pada = now();

            $this->catatan(
                $r,
                'Kedatangan dikonfirmasi. Jumlah peserta aktual: '
                . $r->jumlah_peserta_aktual
                . ' orang.'
            );

            $r->save();

        }, 'Kedatangan dan jumlah peserta berhasil dikonfirmasi.');
    }

    public function pelunasan(Request $request,int $id): RedirectResponse
    {
        $v = $request->validate(['metode'=>'required|in:Cash,QRIS','bukti'=>'required_if:metode,QRIS|nullable|string|max:100','konfirmasi'=>'accepted']);
        return $this->proses($id,function($r,$p) use ($v) {
            if ($r->status_reservasi !== 'Sudah Datang' || $r->sisa_pembayaran <= 0) $this->gagal('Tidak ada pelunasan yang dapat dicatat.');
            $ref = $v['metode']==='QRIS' ? 'OUT-PEL-QRIS-'.hash('sha256',trim($v['bukti'])) : 'OUT-PEL-CASH-'.$p->id_pesanan;
            if (TransaksiPembayaran::where('referensi',$ref)->exists()) $this->gagal('Referensi pembayaran sudah tercatat.');
            TransaksiPembayaran::create([
                'id_pesanan' => $p->id_pesanan,
                'kanal' => 'OUTING_CLASS',
                'metode_pembayaran' => $v['metode'],
                'jenis' => 'Penerimaan',
                'jumlah' => $r->sisa_pembayaran,
                'dibayar_pada' => now('Asia/Jakarta'),
                'referensi' => $ref,
                'keterangan' =>
                    'Pelunasan dikonfirmasi Admin. '
                    . ($v['bukti'] ?? ''),
            ]);
            $p->update(['status'=>'Lunas']);
        },'Pelunasan berhasil dicatat.');
    }

    public function selesai(int $id): RedirectResponse
    {
        return $this->proses($id,function($r,$p) {
            if ($r->status_reservasi !== 'Sudah Datang' || $r->sisa_pembayaran !== 0) $this->gagal('Reservasi harus sudah datang dan lunas.');
            $r->update(['status_reservasi'=>'Selesai','selesai_pada'=>now()]);
            $p->details()->whereNotNull('id_paket_bundling')->update(['status_item'=>'Selesai','qty_terpakai'=>1]);
            $p->update(['status'=>'Selesai']);
        },'Reservasi selesai.');
    }

    public function batal(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'alasan' => 'required|string|min:5|max:500',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if (
                !$r->isBelumTerjadwal()
                && !$r->isTerjadwal()
            ) {
                $this->gagal(
                    'Reservasi tidak dapat dibatalkan.'
                );
            }

            if (
                $r->kedatangan_pada !== null
                || (int) $r->jumlah_peserta_aktual > 0
            ) {
                $this->gagal(
                    'Reservasi yang sudah digunakan tidak dapat dibatalkan.'
                );
            }

            if (
                $p->metode_pembayaran === 'QRIS'
                && $r->total_dibayar <= 0
            ) {
                $this->gagal(
                    'Periksa dan selesaikan status transaksi QRIS terlebih dahulu.'
                );
            }

            if ($r->total_dibayar > 0) {
                $this->gagal(
                    'Reservasi sudah memiliki pembayaran. Gunakan fitur refund.'
                );
            }

            $this->catatan(
                $r,
                'Batal kunjungan: ' . $v['alasan']
            );

            $r->status_reservasi = 'Batal';
            $r->save();

            $p->update([
                'status' => 'Batal',
            ]);

        }, 'Reservasi berhasil dibatalkan.');
    }


    /*
    |--------------------------------------------------------------------------
    | VALIDASI KELAYAKAN REFUND OUTING
    |--------------------------------------------------------------------------
    */

    private function validasiRefundOuting(
        ReservasiOuting $r,
        Pesanan $p
    ): int
    {
        if (
            !$r->isBelumTerjadwal()
            && !$r->isTerjadwal()
        ) {
            $this->gagal(
                'Reservasi tidak memenuhi syarat refund.'
            );
        }

        if (
            $r->kedatangan_pada !== null
            || (int) $r->jumlah_peserta_aktual > 0
        ) {
            $this->gagal(
                'Reservasi yang sudah digunakan tidak dapat direfund.'
            );
        }

        $transaksi = TransaksiPembayaran::query()
            ->where('id_pesanan', $p->id_pesanan)
            ->where('kanal', 'OUTING_CLASS')
            ->lockForUpdate()
            ->get();

        $penerimaan = $transaksi
            ->where('jenis', 'Penerimaan');

        if ($penerimaan->contains(
            fn ($item) => $item->metode_pembayaran !== 'QRIS'
        )) {
            $this->gagal(
                'Refund Midtrans hanya berlaku untuk pembayaran QRIS.'
            );
        }

        if ($transaksi->contains('jenis', 'Refund')) {
            $this->gagal(
                'Refund reservasi ini sudah pernah dicatat.'
            );
        }

        $nominal = (int) $penerimaan->sum('jumlah');

        if ($nominal <= 0) {
            $this->gagal(
                'Tidak terdapat pembayaran yang dapat direfund.'
            );
        }

        return $nominal;
    }


    /*
    |--------------------------------------------------------------------------
    | AJUKAN REFUND OUTING
    |--------------------------------------------------------------------------
    */

    public function ajukanRefund(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'alasan_refund' => 'required|string|min:5|max:1000',
            'konfirmasi_pengajuan' => 'accepted',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            $this->validasiRefundOuting($r, $p);

            if (mb_strlen(trim($v['alasan_refund'])) < 5) {
                $this->gagal('Alasan refund wajib diisi.');
            }

            $admin = auth('admin')->user();

            abort_unless($admin, 403);

            $p->update([
                'status_refund' => 'Diproses',
                'kode_refund' => (string) \Illuminate\Support\Str::uuid(),
                'alasan_refund' => trim($v['alasan_refund']),
                'id_admin_refund' => $admin->id_user,
                'refund_diajukan_pada' => now('Asia/Jakarta'),
                'refund_selesai_pada' => null,
            ]);

            $this->catatan(
                $r,
                'Pengajuan refund: ' . $v['alasan_refund']
            );

            $r->save();

        }, 'Pengajuan refund berhasil dicatat. Reservasi dikunci sementara.');
    }


    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI REFUND OUTING
    |--------------------------------------------------------------------------
    */

    public function konfirmasiRefund(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $v = $request->validate([
            'nominal_refund' => 'required|integer|min:1',

            'referensi_refund' => 'nullable|string|max:150',

            'tanggal_refund' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:' . now('Asia/Jakarta')->toDateString(),
            ],

            'konfirmasi_refund' => 'accepted',
        ]);

        return $this->proses($id, function ($r, $p) use ($v) {

            if (
                !$p->isRefundDiproses()
                || !$p->refund_diajukan_pada
                || !$p->kode_refund
            ) {
                $this->gagal(
                    'Tidak ada pengajuan refund yang sedang diproses.'
                );
            }

            $maksimalRefund = $this->validasiRefundOuting($r, $p);

            $nominal = (int) $v['nominal_refund'];

            if ($nominal > $maksimalRefund) {
                $this->gagal(
                    'Nominal refund melebihi pembayaran pelanggan.'
                );
            }

            if (
                $v['tanggal_refund'] <
                $p->refund_diajukan_pada->toDateString()
            ) {
                $this->gagal(
                    'Tanggal refund tidak boleh mendahului tanggal pengajuan.'
                );
            }

            $referensiInternal =
                'REF-OUTING-' . $p->kode_pesanan;

            $referensiMidtrans = trim(
                $v['referensi_refund'] ?? ''
            );

            if (
                TransaksiPembayaran::where(
                    'referensi',
                    $referensiInternal
                )->exists()
            ) {
                $this->gagal(
                    'Refund reservasi ini sudah tercatat.'
                );
            }

            $waktuRefund = \Carbon\Carbon::parse(
                $v['tanggal_refund'],
                'Asia/Jakarta'
            )->startOfDay();

            TransaksiPembayaran::create([
                'id_pesanan' => $p->id_pesanan,
                'kanal' => 'OUTING_CLASS',
                'metode_pembayaran' => 'QRIS',
                'jenis' => 'Refund',
                'jumlah' => $nominal,
                'dibayar_pada' => $waktuRefund,
                'referensi' => $referensiInternal,

                'keterangan' =>
                    'Refund Paket Outing dikonfirmasi Admin.'
                    . ' Order ID: ' . $p->kode_pesanan
                    . '. Referensi tambahan: '
                    . ($referensiMidtrans ?: 'Tidak dicantumkan')
                    . '. Alasan: ' . $p->alasan_refund,
            ]);

            $this->catatan(
                $r,
                'Refund berhasil sebesar Rp'
                . number_format($nominal, 0, ',', '.')
                . '. Tanggal refund: '
                . $v['tanggal_refund']
            );

            $r->status_reservasi = 'Batal';
            $r->save();

            $p->update([
                'status' => 'Batal',
                'status_refund' => 'Berhasil',
                'refund_selesai_pada' => now('Asia/Jakarta'),
            ]);

        }, 'Refund berhasil dicatat dan pendapatan telah disesuaikan.', true);
    }


    /*
    |--------------------------------------------------------------------------
    | BATALKAN PENGAJUAN REFUND OUTING
    |--------------------------------------------------------------------------
    */

    public function batalkanRefund(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $request->validate([
            'konfirmasi_pembatalan' => 'accepted',
        ]);

        return $this->proses($id, function ($r, $p) {

            if (!$p->isRefundDiproses()) {
                $this->gagal(
                    'Tidak ada pengajuan refund yang dapat dibatalkan.'
                );
            }

            $this->validasiRefundOuting($r, $p);

            $p->update([
                'status_refund' => 'Dibatalkan',
            ]);

            $this->catatan(
                $r,
                'Pengajuan refund dibatalkan oleh Admin.'
            );

            $r->save();

        }, 'Pengajuan refund dibatalkan. Reservasi dapat dikelola kembali.', true);
    }
}
