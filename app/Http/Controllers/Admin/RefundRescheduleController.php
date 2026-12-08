<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Outlet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\RiwayatPerubahanPesanan;
use App\Models\TransaksiPembayaran;

class RefundRescheduleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QUERY DASAR PESANAN HTM / WAHANA
    |--------------------------------------------------------------------------
    */

    private function queryPesanan(): Builder
    {
        return Pesanan::query()
            ->where('kode_pesanan', 'not like', 'POSH-%')
            ->pesananHtmWahana();
    }

    private function filterTiketSatuan(Builder $query): Builder
    {
        return $query
            ->whereNotNull('id_tiket_wahana')
            ->whereNull('id_paket_bundling')
            ->whereNull('id_menu')
            ->whereNull('id_oleh_oleh');
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PESANAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $daftarStatus = [
            'Menunggu Pembayaran',
            'Pembayaran Gagal',
            'Sudah Dibayar',
            'Selesai',
            'Batal',
            'Refund',
            'Reschedule',
        ];

        $filters = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'outlet' => [
                'nullable',
                'string',
                'max:30',
            ],

            'status' => [
                'nullable',
                'in:' . implode(',', $daftarStatus),
            ],

            'tanggal_pembelian' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'tanggal_kunjungan' => [
                'nullable',
                'date_format:Y-m-d',
            ],
        ]);

        $search = trim($filters['search'] ?? '');

        $outlet = $filters['outlet'] ?? '';

        $status = $filters['status'] ?? '';

        $tanggalPembelian =
            $filters['tanggal_pembelian'] ?? '';

        $tanggalKunjungan =
            $filters['tanggal_kunjungan'] ?? '';

        /*
        |--------------------------------------------------------------------------
        | OUTLET DINAMIS
        |--------------------------------------------------------------------------
        */

        $outlets = Outlet::query()
            ->orderBy('nama_outlet')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | QUERY UTAMA
        |--------------------------------------------------------------------------
        */

        $query = $this->queryPesanan()
            ->with([
                'details.tiketWahana.outlet',
                'details.menu',
                'details.olehOleh',
                'details.paketBundling',
                'transaksiPembayarans',
                'riwayatPerubahanPesanans',
            ]);

        /*
        |--------------------------------------------------------------------------
        | PENCARIAN
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {

            $query->where(function (Builder $q) use ($search) {

                $q->where(
                    'nama_pelanggan',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'no_wa',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'kode_pesanan',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhereHas(
                    'details.tiketWahana',
                    function (Builder $tiket) use ($search) {

                        $tiket->where(
                            'nama_wahana',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );

                // Mendukung pencarian nomor WhatsApp
                // dengan awalan 08, 62, atau +62.

                $nomor = preg_replace(
                    '/\D/',
                    '',
                    $search
                );

                if (
                    strlen($nomor) >= 8
                    && preg_match('/^[0-9+\s()-]+$/', $search)
                ) {

                    if (str_starts_with($nomor, '62')) {

                        $nomor = substr($nomor, 2);

                    } elseif (str_starts_with($nomor, '0')) {

                        $nomor = substr($nomor, 1);
                    }

                    if (strlen($nomor) >= 8) {

                        $q->orWhere(
                            'no_wa',
                            'like',
                            '%' . $nomor . '%'
                        );
                    }
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER OUTLET
        |--------------------------------------------------------------------------
        */

        if ($outlet !== '' || $tanggalKunjungan !== '') {

            $query->whereHas(
                'details',
                function (Builder $detail) use (
                    $outlet,
                    $tanggalKunjungan
                ) {

                    $this->filterTiketSatuan($detail);

                    if ($outlet === 'tanpa_outlet') {

                        $detail->whereHas(
                            'tiketWahana',
                            function (Builder $tiket) {

                                $tiket->whereNull('id_outlet');
                            }
                        );

                    } elseif ($outlet !== '') {

                        $detail->whereHas(
                            'tiketWahana',
                            function (Builder $tiket) use ($outlet) {

                                $tiket->where(
                                    'id_outlet',
                                    $outlet
                                );
                            }
                        );
                    }

                    if ($tanggalKunjungan !== '') {

                        $detail->whereDate(
                            'tanggal_kunjungan',
                            $tanggalKunjungan
                        );
                    }
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL PEMBELIAN
        |--------------------------------------------------------------------------
        */

        if ($tanggalPembelian !== '') {

            $awalHari = \Carbon\Carbon::parse(
                $tanggalPembelian,
                'Asia/Jakarta'
            )->startOfDay()->utc();

            $akhirHari = \Carbon\Carbon::parse(
                $tanggalPembelian,
                'Asia/Jakarta'
            )->endOfDay()->utc();

            $query->whereBetween('created_at', [
                $awalHari,
                $akhirHari,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($status === 'Sudah Dibayar') {

            $query->whereIn('status', [
                'Lunas',
                'Menunggu Pengambilan',
                'Selesai',
            ]);

        } elseif ($status === 'Refund') {

            $query->whereHas(
                'riwayatPerubahanPesanans',
                function (Builder $riwayat) {

                    $riwayat->where(
                        'jenis_perubahan',
                        'Refund'
                    );
                }
            );

        } elseif ($status === 'Reschedule') {

            $query->whereHas(
                'riwayatPerubahanPesanans',
                function (Builder $riwayat) {

                    $riwayat->where(
                        'jenis_perubahan',
                        'Reschedule'
                    );
                }
            );

        } elseif ($status !== '') {

            $query->where('status', $status);
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN GLOBAL
        |--------------------------------------------------------------------------
        */

        $ringkasan = [

            'total_pesanan' =>
                $this->queryPesanan()->count(),

            'sudah_dibayar' =>
                $this->queryPesanan()
                    ->whereIn('status', [
                        'Lunas',
                        'Menunggu Pengambilan',
                        'Selesai',
                    ])
                    ->count(),

            'pernah_reschedule' =>
                $this->queryPesanan()
                    ->whereHas(
                        'riwayatPerubahanPesanans',
                        fn (Builder $q) =>
                            $q->where(
                                'jenis_perubahan',
                                'Reschedule'
                            )
                    )
                    ->count(),

            'pernah_refund' =>
                $this->queryPesanan()
                    ->whereHas(
                        'riwayatPerubahanPesanans',
                        fn (Builder $q) =>
                            $q->where(
                                'jenis_perubahan',
                                'Refund'
                            )
                    )
                    ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $pesanans = $query
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view(
            'Admin.refund-reschedule.index',
            compact(
                'pesanans',
                'outlets',
                'ringkasan',
                'daftarStatus',
                'search',
                'outlet',
                'status',
                'tanggalPembelian',
                'tanggalKunjungan'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PESANAN
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        $pesanan = $this->queryPesanan()

            ->with([
                'details.tiketWahana.outlet',
                'details.menu',
                'details.olehOleh',
                'details.paketBundling',
                'transaksiPembayarans',
                'riwayatPerubahanPesanans',
            ])

            ->where('id_pesanan', $id)

            ->firstOrFail();

        $detailTiket = $pesanan->details

            ->filter(
                fn ($detail) =>
                    $detail->isTiketWahanaSatuan()
            )

            ->values();

        $detailProdukLain = $pesanan->details

            ->reject(
                fn ($detail) =>
                    $detail->isTiketWahanaSatuan()
            )

            ->values();

        $riwayatPembayaran =
            $pesanan->transaksiPembayarans

                ->sortByDesc('dibayar_pada')

                ->values();

        $riwayatPerubahan =
            $pesanan->riwayatPerubahanPesanans

                ->sortByDesc('diproses_pada')

                ->values();

        $ringkasan = [

            'total_tiket' =>
                $detailTiket->sum('qty'),

            'total_digunakan' =>
                $detailTiket->sum('qty_terpakai'),

            'total_refund_tiket' =>
                $detailTiket->sum('qty_refund'),

            'total_hangus' =>
                $detailTiket->sum('qty_hangus'),

            'total_tersedia' =>
                $detailTiket->sum('qty_tersedia'),

            'total_penerimaan' =>
                $pesanan->total_penerimaan_wahana,

            'total_refund' =>
                $pesanan->total_refund_wahana,

            'pendapatan_bersih' =>
                $pesanan->pendapatan_bersih_wahana,
        ];

        $bisaDikelola =
            $pesanan->bisa_dikelola_wahana;

        return view(
            'Admin.refund-reschedule.show',
            compact(
                'pesanan',
                'detailTiket',
                'detailProdukLain',
                'riwayatPembayaran',
                'riwayatPerubahan',
                'ringkasan',
                'bisaDikelola'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESCHEDULE PESANAN HTM / WAHANA
    |--------------------------------------------------------------------------
    */

    public function reschedule(Request $request, int $id)
    {
        $hariIni = now('Asia/Jakarta')->toDateString();

        $validated = $request->validate([
            'tanggal_kunjungan' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $hariIni,
            ],

            'alasan' => [
                'required',
                'string',
                'min:5',
                'max:1000',
            ],

            'konfirmasi_reschedule' => [
                'accepted',
            ],
        ], [
            'tanggal_kunjungan.required' =>
                'Silakan pilih tanggal kunjungan baru.',

            'tanggal_kunjungan.after_or_equal' =>
                'Tanggal kunjungan baru tidak boleh sebelum hari ini.',

            'alasan.required' =>
                'Alasan reschedule wajib diisi.',

            'alasan.min' =>
                'Alasan minimal terdiri dari 5 karakter.',

            'konfirmasi_reschedule.accepted' =>
                'Silakan konfirmasi perubahan tanggal kunjungan.',
        ]);

        $admin = auth('admin')->user();

        abort_unless(
            $admin && $admin->role === 'admin',
            403
        );

        DB::transaction(function () use (
            $id,
            $validated,
            $admin
        ) {

            $sekarang = now('Asia/Jakarta');
            $hariIni = $sekarang->toDateString();

            $pesanan = $this->queryPesanan()
                ->where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->isTerkunciRefund()) {
                throw ValidationException::withMessages([
                    'reschedule' =>
                        'Pesanan sedang atau telah di-refund sehingga tidak dapat di-reschedule.',
                ]);
            }

            $details = $pesanan->details()
                ->lockForUpdate()
                ->get();

            $details->load('tiketWahana.outlet');

            $pesanan->setRelation('details', $details);

            $pesanan->load([
                'transaksiPembayarans',
                'riwayatPerubahanPesanans',
            ]);

            $detailTiket = $details->filter(
                fn ($detail) =>
                    $detail->isTiketWahanaSatuan()
            );

            /*
            |--------------------------------------------------------------------------
            | VALIDASI KELAYAKAN PESANAN
            |--------------------------------------------------------------------------
            */

            if (
                $detailTiket->isEmpty()
                || $detailTiket->count() !== $details->count()
                || !$pesanan->bisa_dikelola_wahana
                || !in_array($pesanan->status, [
                    'Lunas',
                    'Menunggu Pengambilan',
                ], true)
                || $pesanan->metode_pembayaran !== 'QRIS'
                || (int) $pesanan->total_penerimaan_wahana
                    !== (int) $pesanan->total_harga
                || (int) $pesanan->total_refund_wahana > 0
            ) {

                throw ValidationException::withMessages([
                    'reschedule' =>
                        'Pesanan tidak memenuhi syarat reschedule.',
                ]);

            }

            $tanggalBaru =
                $validated['tanggal_kunjungan'];

            if ($tanggalBaru < $hariIni) {

                throw ValidationException::withMessages([
                    'tanggal_kunjungan' =>
                        'Tanggal baru tidak boleh sebelum hari ini.',
                ]);

            }

            foreach ($detailTiket as $detail) {

                $tanggalLama =
                    $detail->tanggal_kunjungan?->toDateString();

                if (
                    !$tanggalLama
                    || $tanggalLama <= $hariIni
                    || (int) $detail->qty_terpakai > 0
                    || (int) $detail->qty_refund > 0
                    || $detail->status_item === 'Selesai'
                    || !$detail->tiketWahana
                ) {

                    throw ValidationException::withMessages([
                        'reschedule' =>
                            'Terdapat tiket yang tidak memenuhi syarat reschedule.',
                    ]);

                }

            }

            $semuaTanggalSama = $detailTiket->every(
                fn ($detail) =>
                    $detail->tanggal_kunjungan?->toDateString()
                        === $tanggalBaru
            );

            if ($semuaTanggalSama) {

                throw ValidationException::withMessages([
                    'tanggal_kunjungan' =>
                        'Tanggal baru harus berbeda dari tanggal kunjungan saat ini.',
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN PERUBAHAN DAN RIWAYAT
            |--------------------------------------------------------------------------
            */

            $kodePerubahan = (string) Str::uuid();

            foreach ($detailTiket as $detail) {

                $tanggalLama =
                    $detail->tanggal_kunjungan->toDateString();

                if ($tanggalLama === $tanggalBaru) {
                    continue;
                }

                $tiket = $detail->tiketWahana;
                $outlet = $tiket->outlet;

                RiwayatPerubahanPesanan::create([
                    'id_pesanan' =>
                        $pesanan->id_pesanan,

                    'id_detail_pesanan' =>
                        $detail->id_detail_pesanan,

                    'id_admin' =>
                        $admin->id_user,

                    'id_outlet' =>
                        $outlet?->id_outlet,

                    'id_transaksi_pembayaran' =>
                        null,

                    'nama_admin' =>
                        $admin->nama,

                    'nama_outlet' =>
                        $outlet?->nama_outlet,

                    'nama_tiket' =>
                        $tiket->nama_wahana,

                    'kategori_tiket' =>
                        $tiket->kategori,

                    'kode_perubahan' =>
                        $kodePerubahan,

                    'jenis_perubahan' =>
                        'Reschedule',

                    'tanggal_lama' =>
                        $tanggalLama,

                    'tanggal_baru' =>
                        $tanggalBaru,

                    'qty_refund' =>
                        0,

                    'nominal_refund' =>
                        0,

                    'alasan' =>
                        trim($validated['alasan']),

                    'diproses_pada' =>
                        $sekarang,
                ]);

                $detail->update([
                    'tanggal_kunjungan' => $tanggalBaru,
                ]);

            }

        }, 3);

        return redirect()
            ->route('admin.refund-reschedule.show', $id)
            ->with(
                'success',
                'Reschedule berhasil. Tanggal kunjungan seluruh tiket telah diperbarui.'
            );
    }

    private function validasiKelayakanRefund(
        Pesanan $pesanan,
        $details,
        bool $periksaTanggal = true
    ): int {

        if (
            $pesanan->metode_pembayaran !== 'QRIS'
            || !in_array(
                $pesanan->status,
                ['Menunggu Pengambilan', 'Lunas'],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'refund' => 'Pembayaran pesanan belum memenuhi ketentuan refund.',
            ]);
        }

        if (
            $details->isEmpty()
            || $pesanan->reservasiOuting()->exists()
        ) {
            throw ValidationException::withMessages([
                'refund' => 'Pesanan bukan transaksi HTM/Wahana satuan.',
            ]);
        }

        $hariIni = now('Asia/Jakarta')->toDateString();

        foreach ($details as $detail) {

            if (
                !$detail->isTiketWahanaSatuan()
                || !$detail->tiketWahana
            ) {
                throw ValidationException::withMessages([
                    'refund' => 'Refund hanya berlaku untuk pesanan yang seluruh itemnya berupa HTM/Wahana.',
                ]);
            }

            if (
                (int) $detail->qty < 1
                || (int) $detail->qty_terpakai > 0
                || (int) $detail->qty_refund > 0
            ) {
                throw ValidationException::withMessages([
                    'refund' => 'Tiket sudah digunakan atau pernah di-refund.',
                ]);
            }

            if (
                !$detail->tanggal_kunjungan
                || (
                    $periksaTanggal
                    && $detail->tanggal_kunjungan->toDateString() <= $hariIni
                )
            ) {
                throw ValidationException::withMessages([
                    'refund' => 'Pengajuan refund harus dilakukan sebelum tanggal kunjungan.',
                ]);
            }
        }

        $transaksi = TransaksiPembayaran::query()
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->lockForUpdate()
            ->get();

        $penerimaan = (int) $transaksi
            ->where('kanal', 'WEB_WAHANA')
            ->where('metode_pembayaran', 'QRIS')
            ->where('jenis', 'Penerimaan')
            ->sum('jumlah');

        $refundSebelumnya = $transaksi
            ->contains('jenis', 'Refund');

        $subtotal = (int) $details->sum('subtotal');

        if (
            $refundSebelumnya
            || $penerimaan <= 0
            || $penerimaan !== $subtotal
            || $penerimaan !== (int) $pesanan->total_harga
        ) {
            throw ValidationException::withMessages([
                'refund' => 'Data pembayaran tidak sesuai atau refund sudah pernah tercatat.',
            ]);
        }

        return $penerimaan;
    }

    public function ajukanRefund(Request $request, int $id)
    {
        $data = $request->validate([
            'alasan_refund' => [
                'required',
                'string',
                'max:1000',
            ],
            'konfirmasi_pengajuan' => [
                'accepted',
            ],
        ]);

        $admin = auth('admin')->user();

        DB::transaction(function () use ($id, $data, $admin) {

            $pesanan = $this->queryPesanan()
                ->where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->isTerkunciRefund()) {
                throw ValidationException::withMessages([
                    'refund' => 'Pesanan sedang atau telah di-refund.',
                ]);
            }

            $details = $pesanan->details()
                ->lockForUpdate()
                ->get();

            $this->validasiKelayakanRefund(
                $pesanan,
                $details
            );

            $pesanan->update([
                'status_refund' => 'Diproses',
                'kode_refund' => (string) Str::uuid(),
                'alasan_refund' => trim($data['alasan_refund']),
                'id_admin_refund' => $admin->id_user,
                'refund_diajukan_pada' => now('Asia/Jakarta'),
                'refund_selesai_pada' => null,
            ]);

        });

        return redirect()
            ->route('admin.refund-reschedule.show', $id)
            ->with(
                'success',
                'Pengajuan refund berhasil dicatat. Seluruh tiket telah dikunci sementara. Lanjutkan pengembalian dana melalui Dashboard Midtrans.'
            );
    }

    public function konfirmasiRefund(Request $request, int $id)
{
    $hariIni = now('Asia/Jakarta')->toDateString();

    $data = $request->validate([
        'referensi_refund' => [
            'nullable',
            'string',
            'max:150',
        ],
        'tanggal_refund' => [
            'required',
            'date_format:Y-m-d',
            'before_or_equal:' . $hariIni,
        ],
        'konfirmasi_refund' => [
            'accepted',
        ],
    ]);

    $admin = auth('admin')->user();

    DB::transaction(function () use ($id, $data, $admin) {

        $pesanan = $this->queryPesanan()
            ->where('id_pesanan', $id)
            ->lockForUpdate()
            ->firstOrFail();

        if (!$pesanan->isRefundDiproses()) {
            throw ValidationException::withMessages([
                'refund' => 'Tidak ada pengajuan refund yang sedang diproses.',
            ]);
        }

        if (
            !$pesanan->kode_refund
            || !$pesanan->refund_diajukan_pada
        ) {
            throw ValidationException::withMessages([
                'refund' => 'Data pengajuan refund tidak lengkap.',
            ]);
        }

        $details = $pesanan->details()
            ->lockForUpdate()
            ->get();

        // Tanggal kunjungan tidak diperiksa ulang karena
        // pengajuan sudah disetujui sebelum tanggal kunjungan.
        $nominalRefund = $this->validasiKelayakanRefund(
            $pesanan,
            $details,
            false
        );

        $tanggalPengajuan = $pesanan
            ->refund_diajukan_pada
            ->toDateString();

        if ($data['tanggal_refund'] < $tanggalPengajuan) {
            throw ValidationException::withMessages([
                'tanggal_refund' =>
                    'Tanggal pengembalian dana tidak boleh sebelum tanggal pengajuan.',
            ]);
        }

        $referensiAsli = trim(  
            (string) ($data['referensi_refund'] ?? '')
        );

        $referensi = 'REF-WAHANA-' . $pesanan->kode_pesanan;

        if ($referensiAsli === '') {
            $referensiAsli = 'Tidak dicantumkan oleh Admin';
        }

        if (
            TransaksiPembayaran::where(
                'referensi',
                $referensi
            )->exists()
        ) {
            throw ValidationException::withMessages([
                'referensi_refund' =>
                    'Referensi refund sudah pernah digunakan.',
            ]);
        }

        $sekarang = now('Asia/Jakarta');

        $waktuRefund = $data['tanggal_refund']
            . ' '
            . (
                $data['tanggal_refund'] === $sekarang->toDateString()
                    ? $sekarang->format('H:i:s')
                    : '00:00:00'
            );

        /*
        |--------------------------------------------------------------------------
        | CATAT TRANSAKSI REFUND
        |--------------------------------------------------------------------------
        */

        $transaksiRefund = TransaksiPembayaran::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'kanal' => 'WEB_WAHANA',
            'metode_pembayaran' => 'QRIS',
            'jenis' => 'Refund',
            'jumlah' => $nominalRefund,
            'dibayar_pada' => $waktuRefund,
            'referensi' => $referensi,
            'keterangan' =>
                'Refund manual melalui Dashboard Midtrans. '
                . 'Referensi Midtrans: ' . $referensiAsli
                . '. Alasan: ' . $pesanan->alasan_refund,
        ]);

        /*
        |--------------------------------------------------------------------------
        | CATAT REFUND SETIAP DETAIL TIKET
        |--------------------------------------------------------------------------
        */

        foreach ($details as $detail) {

            $tiket = $detail->tiketWahana;
            $outlet = $tiket->outlet;

            RiwayatPerubahanPesanan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_detail_pesanan' => $detail->id_detail_pesanan,
                'id_admin' => $admin->id_user,
                'id_outlet' => $outlet?->id_outlet,
                'id_transaksi_pembayaran' => $transaksiRefund->id,

                'nama_admin' => $admin->nama,
                'nama_outlet' => $outlet?->nama_outlet,
                'nama_tiket' => $tiket->nama_wahana,
                'kategori_tiket' => $tiket->kategori,

                'kode_perubahan' => $pesanan->kode_refund,
                'jenis_perubahan' => 'Refund',

                'tanggal_lama' => $detail
                    ->tanggal_kunjungan
                    ?->toDateString(),

                'tanggal_baru' => null,

                'qty_refund' => (int) $detail->qty,
                'nominal_refund' => (int) $detail->subtotal,

                'alasan' => $pesanan->alasan_refund,
                'diproses_pada' => $sekarang,
            ]);

            $detail->update([
                'qty_refund' => (int) $detail->qty,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | NONAKTIFKAN PESANAN
        |--------------------------------------------------------------------------
        */

            $pesanan->update([
                'status' => 'Batal',
                'status_refund' => 'Berhasil',
                'refund_selesai_pada' => $sekarang,
            ]);

        });

        return redirect()
            ->route('admin.refund-reschedule.show', $id)
            ->with(
                'success',
                'Refund berhasil dicatat. Seluruh tiket telah dinonaktifkan dan transaksi pengembalian dana telah tersimpan.'
            );
    }

    public function batalkanRefund(Request $request, int $id)
    {
        $request->validate([
            'konfirmasi_pembatalan' => [
                'accepted',
            ],
        ]);

        DB::transaction(function () use ($id) {

            $pesanan = $this->queryPesanan()
                ->where('id_pesanan', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pesanan->isRefundDiproses()) {
                throw ValidationException::withMessages([
                    'refund' => 'Tidak ada pengajuan refund yang dapat dibatalkan.',
                ]);
            }

            $details = $pesanan->details()
                ->lockForUpdate()
                ->get();

            $this->validasiKelayakanRefund(
                $pesanan,
                $details,
                false
            );

            $pesanan->update([
                'status_refund' => 'Dibatalkan',
            ]);

        });

        return redirect()
            ->route('admin.refund-reschedule.show', $id)
            ->with(
                'success',
                'Pengajuan refund dibatalkan. Tiket kembali mengikuti ketentuan penggunaan dan tanggal kunjungan.'
            );
    }
}