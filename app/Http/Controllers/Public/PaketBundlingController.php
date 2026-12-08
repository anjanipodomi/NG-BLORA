<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PaketBundling;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\ReservasiOuting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaketBundlingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    | Menampilkan seluruh paket bundling yang tersedia untuk public.
    |
    | Public hanya dapat melihat data.
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY
        |--------------------------------------------------------------------------
        |
        | Hanya paket bundling dengan status Tersedia
        | yang ditampilkan kepada public.
        |
        | Relasi menu dan wahana ikut diambil agar
        | komponen paket dapat ditampilkan di halaman.
        |
        */

        $query = PaketBundling::query()
            ->where('status', 'Tersedia')
            ->with([
                'menus',
                'wahanas',
            ]);


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        |
        | Public dapat mencari berdasarkan:
        | - nama paket
        | - untuk
        | - deskripsi
        |
        */

        if ($request->filled('search')) {

            $search = trim(
                (string) $request->input('search')
            );

            $query->where(function ($q) use ($search) {

                $q->where(
                    'nama_paket',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'untuk',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'deskripsi',
                    'like',
                    '%' . $search . '%'
                );
            });
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER UNTUK
        |--------------------------------------------------------------------------
        |
        | Digunakan untuk memfilter paket berdasarkan
        | target/peruntukan paket.
        |
        */

        if ($request->filled('untuk')) {

            $untuk = trim(
                (string) $request->input('untuk')
            );

            $query->where(
                'untuk',
                $untuk
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SORTING
        |--------------------------------------------------------------------------
        |
        | Pilihan:
        | - nama_asc
        | - nama_desc
        | - harga_asc
        | - harga_desc
        | - terbaru
        |
        */

        $sort = $request->input(
            'sort',
            'nama_asc'
        );

        switch ($sort) {

            case 'nama_desc':

                $query->orderBy(
                    'nama_paket',
                    'desc'
                );

                break;


            case 'harga_asc':

                $query->orderBy(
                    'harga',
                    'asc'
                );

                break;


            case 'harga_desc':

                $query->orderBy(
                    'harga',
                    'desc'
                );

                break;


            case 'terbaru':

                $query->orderByDesc(
                    'id_paket_bundling'
                );

                break;


            default:

                $query->orderBy(
                    'nama_paket',
                    'asc'
                );

                break;
        }


        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $paketBundlings = $query->get();


        /*
        |--------------------------------------------------------------------------
        | UNTUK OPTIONS
        |--------------------------------------------------------------------------
        |
        | Mengambil daftar peruntukan paket secara dinamis
        | dari paket bundling yang tersedia.
        |
        */

        $untukOptions = PaketBundling::query()
            ->where('status', 'Tersedia')
            ->whereNotNull('untuk')
            ->where('untuk', '!=', '')
            ->select('untuk')
            ->distinct()
            ->orderBy('untuk', 'asc')
            ->pluck('untuk');


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'public.paketbundling.index',
            compact(
                'paketBundlings',
                'untukOptions'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    | Menampilkan detail satu paket bundling.
    |--------------------------------------------------------------------------
    */

    public function show(int $id): View
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL PAKET BUNDLING
        |--------------------------------------------------------------------------
        |
        | Public hanya dapat melihat paket bundling
        | yang statusnya masih Tersedia.
        |
        | Relasi menu dan wahana juga diambil untuk
        | menampilkan isi dari paket.
        |
        */

        $paketBundling = PaketBundling::query()
            ->where('status', 'Tersedia')
            ->with([
                'menus',
                'wahanas',
            ])
            ->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'public.paketbundling.show',
            compact('paketBundling')
        );
    }

    public function reservasi(int $id): View
    {
        $paketBundling = PaketBundling::query()
            ->where('status', 'Tersedia')
            ->with([
                'menus',
                'wahanas',
            ])
            ->findOrFail($id);

        $tanggalMinimal = now('Asia/Jakarta')
            ->addDays(7)
            ->toDateString();

        return view(
            'public.paketbundling.reservasi',
            compact(
                'paketBundling',
                'tanggalMinimal'
            )
        );
    }

    public function storeReservasi(
        Request $request,
        int $id
    ): RedirectResponse
    {
        $tanggalMinimal = now('Asia/Jakarta')
            ->addDays(7)
            ->toDateString();

        $validated = $request->validate([
            'nama_sekolah' => [
                'required',
                'string',
                'max:255',
            ],

            'jenjang_sekolah' => [
                'required',
                'in:TK,SD,SMP',
            ],

            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
            ],

            'no_wa' => [
                'required',
                'regex:/^8[0-9]{8,11}$/',
            ],

            'jumlah_peserta_rencana' => [
                'required',
                'integer',
                'min:1',
                'max:40',
            ],

            'tanggal_kunjungan' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $tanggalMinimal,
            ],


            'skema_pembayaran' => [
                'required',
                'in:Tanpa DP,DP,Lunas',
            ],

            'catatan_pelanggan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ], [
            'nama_sekolah.required' =>
                'Nama sekolah wajib diisi.',

            'jenjang_sekolah.required' =>
                'Jenjang sekolah wajib dipilih.',

            'jenjang_sekolah.in' =>
                'Paket Outing hanya tersedia untuk TK, SD, dan SMP.',

            'nama_pelanggan.required' =>
                'Nama penanggung jawab wajib diisi.',

            'no_wa.required' =>
                'Nomor WhatsApp wajib diisi.',

            'no_wa.regex' =>
                'Nomor WhatsApp harus diawali angka 8 dan terdiri dari 9–12 digit.',

            'jumlah_peserta_rencana.required' =>
                'Jumlah peserta wajib diisi.',

            'jumlah_peserta_rencana.integer' =>
                'Jumlah peserta harus berupa angka bulat.',

            'jumlah_peserta_rencana.min' =>
                'Jumlah peserta minimal 1 orang.',

            'jumlah_peserta_rencana.max' =>
                'Jumlah peserta maksimal 40 orang per rombongan.',

            'tanggal_kunjungan.required' =>
                'Tanggal kunjungan wajib dipilih.',

            'tanggal_kunjungan.after_or_equal' =>
                'Reservasi harus dilakukan minimal H-7 sebelum kunjungan.',

            'skema_pembayaran.required' =>
                'Skema pembayaran wajib dipilih.',
        ]);

        try {

            $reservasi = DB::transaction(function () use (
                $validated,
                $id
            ) {

                $paket = PaketBundling::query()
                    ->where('status', 'Tersedia')
                    ->lockForUpdate()
                    ->findOrFail($id);

                $memilikiHtm = $paket->wahanas()
                    ->where('kategori', 'HTM')
                    ->where('status', 'Tersedia')
                    ->exists();

                if (!$memilikiHtm) {
                    throw ValidationException::withMessages([
                        'paket' =>
                            'Paket Outing sedang tidak dapat dipesan.',
                    ]);
                }

                $harga = (int) $paket->harga;

                if ($harga <= 0) {
                    throw ValidationException::withMessages([
                        'paket' =>
                            'Harga Paket Outing tidak valid.',
                    ]);
                }

                $skema = $validated['skema_pembayaran'];

                $persentaseDp = (int) config(
                    'outing.dp_percentage',
                    50
                );

                $nominalDp = 0;

                if ($skema === 'DP') {

                    $nominalDp = (int) ceil(
                        $harga * $persentaseDp / 100
                    );

                    if ($nominalDp <= 0 || $nominalDp >= $harga) {
                        throw ValidationException::withMessages([
                            'skema_pembayaran' =>
                                'Nominal DP tidak valid.',
                        ]);
                    }
                }

                $kodePesanan = 'OUT-'
                    . now('Asia/Jakarta')->format('Ymd')
                    . '-'
                    . strtoupper(Str::random(10));

                $pesanan = Pesanan::create([
                    'id_user' => null,

                    'kode_pesanan' => $kodePesanan,

                    'nama_pelanggan' =>
                        trim($validated['nama_pelanggan']),

                    'no_wa' =>
                        '+62' . $validated['no_wa'],

                    'metode_pembayaran' =>
                    $skema === 'Tanpa DP'
                        ? 'Cash'
                        : 'QRIS',

                    'total_harga' => $harga,

                    'status' => 'Menunggu Pembayaran',
                ]);

                DetailPesanan::create([
                    'id_pesanan' =>
                        $pesanan->id_pesanan,

                    'id_paket_bundling' =>
                        $paket->id_paket_bundling,

                    'tanggal_kunjungan' =>
                        $validated['tanggal_kunjungan'],

                    'qty' => 1,

                    'qty_terpakai' => 0,

                    'harga' => $harga,

                    'subtotal' => $harga,

                    'status_item' => 'Menunggu',
                ]);

                return ReservasiOuting::create([
                    'id_pesanan' =>
                        $pesanan->id_pesanan,

                    'nama_sekolah' =>
                        trim($validated['nama_sekolah']),

                    'jenjang_sekolah' =>
                        $validated['jenjang_sekolah'],

                    'jumlah_peserta_rencana' =>
                        (int) $validated['jumlah_peserta_rencana'],

                    'jumlah_peserta_aktual' => null,

                    'tanggal_kunjungan' =>
                        $validated['tanggal_kunjungan'],


                    'harga_per_rombongan' => $harga,

                    'total_estimasi' => $harga,

                    'total_final' => null,

                    'dp_ditetapkan' => $nominalDp,

                    'skema_pembayaran' =>
                        $validated['skema_pembayaran'],

                    'status_reservasi' =>
                        ReservasiOuting::STATUS_BELUM_TERJADWAL,

                    'dikonfirmasi_pada' => null,

                    'disetujui_pada' => null,

                    'ditolak_pada' => null,

                    'catatan_pelanggan' =>
                        $validated['catatan_pelanggan'] ?? null,
                ]);

            });

            session()->put(
                'reservasi_outing_terakhir',
                $reservasi->id_reservasi
            );

            session()->save();

            if (in_array(
                $reservasi->skema_pembayaran,
                ['DP', 'Lunas'],
                true
            )) {
                $pesanan = $reservasi->pesanan;

                $nominalBayar =
                    $reservasi->skema_pembayaran === 'DP'
                        ? (int) $reservasi->dp_ditetapkan
                        : (int) $reservasi->total_estimasi;

                Config::$serverKey =
                    config('services.midtrans.server_key');

                Config::$clientKey =
                    config('services.midtrans.client_key');

                Config::$isProduction = (bool) config(
                    'services.midtrans.is_production',
                    false
                );
                Config::$isSanitized = true;
                Config::$is3ds = true;

                $params = [
                    'transaction_details' => [
                        'order_id' => $pesanan->kode_pesanan,
                        'gross_amount' => $nominalBayar,
                    ],

                    'item_details' => [
                        [
                            'id' => 'OUTING-' . $reservasi->id_reservasi,
                            'price' => $nominalBayar,
                            'quantity' => 1,
                            'name' => 'Pembayaran '
                                . $reservasi->skema_pembayaran
                                . ' Paket Outing',
                        ],
                    ],

                    'customer_details' => [
                        'first_name' => $pesanan->nama_pelanggan,
                        'phone' => $pesanan->no_wa,
                    ],

                    'enabled_payments' => [
                        'other_qris',
                    ],

                    'callbacks' => [
                        'finish' => route(
                            'public.paketbundling.reservasi.berhasil'
                        ),
                    ],
                ];

                $snap = Snap::createTransaction($params);

                if (empty($snap->redirect_url)) {
                    throw new \RuntimeException(
                        'URL pembayaran Midtrans tidak tersedia.'
                    );
                }

                session()->put(
                    'reservasi_outing_terakhir',
                    $reservasi->id_reservasi
                );

                session()->save();

                return redirect()->away(
                    $snap->redirect_url
                );
            }

        return redirect()
            ->route('public.paketbundling.reservasi.berhasil');

        } catch (ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Reservasi gagal disimpan. Silakan coba kembali.'
                );
        }
    }

    public function reservasiBerhasil()
    {
        $idReservasi = session(
            'reservasi_outing_terakhir'
        );

        if (!$idReservasi) {
            return redirect()
                ->route('public.paketbundling.index');
        }

        $data = ReservasiOuting::query()
            ->with([
                'pesanan.details.paketBundling',
            ])
            ->find($idReservasi);

        if (!$data || !$data->pesanan) {

            return redirect()
                ->route('public.paketbundling.index')
                ->with(
                    'error',
                    'Data reservasi tidak ditemukan.'
                );
        }

        if (in_array(
            $data->skema_pembayaran,
            ['DP', 'Lunas'],
            true
        )) {

            app(PesananController::class)
                ->sinkronisasiPembayaranQris(
                    $data->pesanan
                );

            $data->refresh();
        }

        $paket = $data->pesanan
            ->details
            ->first()
            ?->paketBundling;

        $reservasi = [
            'nama_sekolah' =>
                $data->nama_sekolah,

            'jenjang_sekolah' =>
                $data->jenjang_sekolah,
            
            'jumlah_peserta_rencana' =>
                $data->jumlah_peserta_rencana,

            'nama_pelanggan' =>
                $data->pesanan->nama_pelanggan,

            'no_wa' =>
                $data->pesanan->no_wa,

            'nama_paket' =>
                $paket?->nama_paket ?? 'Paket Outing',

            'tanggal_kunjungan' =>
                $data->tanggal_kunjungan->format('d/m/Y'),

            'skema_pembayaran' =>
                $data->skema_pembayaran,

            'total_estimasi' =>
                $data->total_estimasi,

            'total_dibayar' =>
                $data->total_dibayar,

            'sisa_pembayaran' =>
                $data->sisa_pembayaran,

            'status_pembayaran' =>
                $data->status_pembayaran,

            'status_reservasi' =>
                $data->status_reservasi_label,
        ];

        return view(
            'public.paketbundling.berhasil',
            compact('reservasi')
        );
    }
}