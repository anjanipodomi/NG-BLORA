<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\OlehOleh;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\TransaksiPembayaran;
use App\Services\PendapatanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PosOlehOlehController extends Controller
{
    private const CART_KEY = 'kasir_oleholeh_cart';

    // Menampilkan katalog dan keranjang
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $produks = OlehOleh::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('jenis', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama')
            ->get();

        $cart = $this->getCart();

        $total = collect($cart)->sum(function ($item) {
            return (int) $item['harga'] * (int) $item['qty'];
        });

        return view('kasir.pos-oleholeh.index', [
            'produks' => $produks,
            'cart' => $cart,
            'total' => $total,
            'search' => $search,
            'kasir' => Auth::guard('admin')->user(),
        ]);
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_oleh_oleh' => [
                'required',
                'integer',
                'exists:oleh_olehs,id_oleh_oleh',
            ],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $produk = OlehOleh::query()
            ->where('status', 'Tersedia')
            ->where('stok', '>', 0)
            ->findOrFail($validated['id_oleh_oleh']);

        $cart = $this->getCart();

        $id = (string) $produk->id_oleh_oleh;
        $qty = (int) $validated['qty'];

        $jumlahBaru = (int) ($cart[$id]['qty'] ?? 0) + $qty;

        if ($jumlahBaru > 99) {
            return back()->with(
                'error',
                'Maksimal 99 item untuk setiap produk.'
            );
        }

        if ($jumlahBaru > (int) $produk->stok) {
            return back()->with(
                'error',
                'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok
            );
        }

        $cart[$id] = [
            'id_oleh_oleh' => $produk->id_oleh_oleh,
            'nama' => $produk->nama,
            'harga' => (int) $produk->harga,
            'qty' => $jumlahBaru,
        ];

        session()->put(self::CART_KEY, $cart);

        return redirect()
            ->route('kasir.oleholeh.pos')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Memperbarui jumlah produk
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_oleh_oleh' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'qty.required' => 'Jumlah barang wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka bulat.',
            'qty.min' => 'Jumlah minimal 1 barang.',
            'qty.max' => 'Jumlah maksimal 99 barang.',
        ]);

        $cart = $this->getCart();
        $id = (string) $validated['id_oleh_oleh'];

        if (!isset($cart[$id])) {
            return back()->with(
                'error',
                'Produk tidak ditemukan di keranjang.'
            );
        }

        $produk = OlehOleh::query()
            ->where('status', 'Tersedia')
            ->where('stok', '>', 0)
            ->find($validated['id_oleh_oleh']);

        if (!$produk) {
            return back()->with(
                'error',
                'Produk sudah tidak tersedia.'
            );
        }

        $qty = (int) $validated['qty'];

        if ($qty > (int) $produk->stok) {
            return back()->with(
                'error',
                'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok
            );
        }

        $cart[$id]['qty'] = $qty;
        $cart[$id]['harga'] = (int) $produk->harga;

        session()->put(self::CART_KEY, $cart);

        return redirect()
            ->route('kasir.oleholeh.pos')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus satu produk dari keranjang
    public function hapus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_oleh_oleh' => ['required', 'integer'],
        ]);

        $cart = $this->getCart();
        $id = (string) $validated['id_oleh_oleh'];

        if (!isset($cart[$id])) {
            return back()->with(
                'error',
                'Produk tidak ditemukan di keranjang.'
            );
        }

        unset($cart[$id]);

        session()->put(self::CART_KEY, $cart);

        return redirect()
            ->route('kasir.oleholeh.pos')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // Mengosongkan seluruh keranjang
    public function kosongkan(): RedirectResponse
    {
        session()->forget(self::CART_KEY);

        return redirect()
            ->route('kasir.oleholeh.pos')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    public function bayar(Request $request): RedirectResponse
    {
        
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'metode_pembayaran' => ['required', 'in:Cash,QRIS'],
            'uang_diterima' => [
                'required_if:metode_pembayaran,Cash',
                'nullable',
                'regex:/^\d+(?:\.\d{3})*$/',
            ],
        ], [
            'metode_pembayaran.required' =>
                'Pilih metode pembayaran terlebih dahulu.',
            'uang_diterima.required_if' =>
                'Masukkan uang yang diterima.',
            'uang_diterima.regex' =>
                'Gunakan nominal seperti 50000 atau 50.000.',
        ]);

        $metode = $validated['metode_pembayaran'];

        if ($metode === 'QRIS') {
            if (
                !config('services.midtrans.server_key') ||
                !config('services.midtrans.client_key')
            ) {
                return back()->with(
                    'error',
                    'Konfigurasi Midtrans belum lengkap.'
                );
            }

            if (filter_var(
                config('services.midtrans.is_production', false),
                FILTER_VALIDATE_BOOLEAN
            )) {
                return back()->with(
                    'error',
                    'Gunakan Midtrans Sandbox selama pengujian.'
                );
            }
        }

        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()
                ->route('kasir.oleholeh.pos')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $pesanan = DB::transaction(function () use ($cart, $validated) {
                $ids = collect($cart)
                    ->pluck('id_oleh_oleh')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                $produks = OlehOleh::query()
                    ->whereIn('id_oleh_oleh', $ids)
                    ->orderBy('id_oleh_oleh')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_oleh_oleh');

                $total = 0;
                $items = [];

                foreach ($cart as $item) {
                    $id = (int) $item['id_oleh_oleh'];
                    $qty = (int) $item['qty'];

                    $produk = $produks->get($id);

                    if (
                        !$produk ||
                        $produk->status !== 'Tersedia' ||
                        $qty < 1 ||
                        $qty > 99 ||
                        $qty > (int) $produk->stok
                    ) {
                        throw new \RuntimeException(
                            'Stok produk berubah. Periksa keranjang.'
                        );
                    }

                    $harga = (int) $produk->harga;
                    $subtotal = $harga * $qty;

                    $items[] = [
                        'id_oleh_oleh' => $id,
                        'nama' => $produk->nama,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ];

                    $total += $subtotal;
                }

                if (empty($items) || $total <= 0) {
                    throw new \RuntimeException(
                        'Total transaksi tidak valid.'
                    );
                }


                // Validasi Cash dilakukan sebelum pesanan dibuat.
                if ($validated['metode_pembayaran'] === 'Cash') {
                    $uangDiterima = (int) str_replace(
                        '.',
                        '',
                        $validated['uang_diterima']
                    );

                    if ($uangDiterima < $total) {
                        throw new \RuntimeException(
                            'Uang diterima kurang dari total belanja.'
                        );
                    }
                }

                $pesanan = new Pesanan();
                $pesanan->id_user = Auth::guard('admin')->id();
                $pesanan->kode_pesanan =
                    'POSO-' . now()->format('YmdHis')
                    . '-' . strtoupper(Str::random(6));
                $pesanan->nama_pelanggan = $validated['nama_pelanggan'];
                $pesanan->no_wa = '-';
                $pesanan->metode_pembayaran =
                    $validated['metode_pembayaran'];
                $pesanan->total_harga = $total;
                $pesanan->status = 'Menunggu Pembayaran';
                $pesanan->save();

                foreach ($items as $item) {
                    $detail = new DetailPesanan();
                    $detail->id_pesanan = $pesanan->id_pesanan;
                    $detail->id_oleh_oleh = $item['id_oleh_oleh'];
                    $detail->qty = $item['qty'];
                    $detail->harga = $item['harga'];
                    $detail->subtotal = $item['subtotal'];
                    $detail->save();
                }

                return $pesanan;
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Gagal membuat transaksi. Periksa log Laravel.'
            );
        }


        // CASH: pembayaran diselesaikan langsung dari halaman POS.
        if ($metode === 'Cash') {
            $uangDiterima = (int) str_replace(
                '.',
                '',
                $validated['uang_diterima']
            );

            try {
                $kembalian = DB::transaction(function () use (
                    $pesanan,
                    $uangDiterima
                ) {
                    $locked = Pesanan::query()
                        ->whereKey($pesanan->getKey())
                        ->where('id_user', Auth::guard('admin')->id())
                        ->where('metode_pembayaran', 'Cash')
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($locked->status !== 'Menunggu Pembayaran') {
                        throw new \RuntimeException(
                            'Transaksi sudah diproses.'
                        );
                    }

                    $totalTagihan = (int) $locked->total_harga;

                    if ($uangDiterima < $totalTagihan) {
                        throw new \RuntimeException(
                            'Uang diterima kurang dari total belanja.'
                        );
                    }

                    $details = $locked->detailPesanans()
                        ->whereNotNull('id_oleh_oleh')
                        ->orderBy('id_oleh_oleh')
                        ->get();

                    if ($details->isEmpty()) {
                        throw new \RuntimeException(
                            'Detail produk tidak ditemukan.'
                        );
                    }

                    $jumlahPerProduk = $details
                        ->groupBy('id_oleh_oleh')
                        ->map(fn ($baris) => (int) $baris->sum('qty'))
                        ->sortKeys();

                    $produks = OlehOleh::query()
                        ->whereIn(
                            'id_oleh_oleh',
                            $jumlahPerProduk->keys()->all()
                        )
                        ->orderBy('id_oleh_oleh')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id_oleh_oleh');

                    // Periksa semua stok sebelum mengurangi stok.
                    foreach ($jumlahPerProduk as $id => $qty) {
                        $produk = $produks->get($id);

                        if (
                            !$produk ||
                            $qty < 1 ||
                            (int) $produk->stok < $qty
                        ) {
                            throw new \RuntimeException(
                                'Stok produk tidak mencukupi. Periksa keranjang.'
                            );
                        }
                    }

                    // Kurangi stok tepat satu kali.
                    foreach ($jumlahPerProduk as $id => $qty) {
                        $produk = $produks->get($id);

                        $stokBaru = (int) $produk->stok - $qty;
                        $produk->stok = $stokBaru;
                        $produk->status = $stokBaru > 0
                            ? 'Tersedia'
                            : 'Tidak Tersedia';

                        $produk->save();
                    }

                    foreach ($details as $detail) {
                        $detail->status_item = 'Selesai';
                        $detail->save();
                    }

                    $locked->status = 'Selesai';
                    $locked->save();

                    TransaksiPembayaran::create([
                        'id_pesanan' => $locked->id_pesanan,
                        'kanal' => 'POS_OLEHOLEH',
                        'metode_pembayaran' => 'Cash',
                        'jenis' => 'Penerimaan',
                        'jumlah' => $totalTagihan,
                        'dibayar_pada' => now('Asia/Jakarta'),
                        'referensi' =>
                            'CASH-POSO-' . $locked->id_pesanan,
                        'keterangan' =>
                            'Pembayaran tunai langsung di POS Oleh-Oleh',
                    ]);

                    return $uangDiterima - $totalTagihan;
                });

                session()->forget(self::CART_KEY);

                return redirect()
                    ->route('kasir.oleholeh.pos.hasil', [
                        'kode' => $pesanan->kode_pesanan,
                    ])
                    ->with('cash_receipt', [
                        'kode_pesanan' => $pesanan->kode_pesanan,
                        'uang_diterima' => $uangDiterima,
                        'kembalian' => $kembalian,
                    ])
                    ->with(
                        'success',
                        'Pembayaran Cash berhasil dikonfirmasi.'
                    );

            } catch (\RuntimeException $e) {
                return back()
                    ->withInput()
                    ->with('error', $e->getMessage());

            } catch (\Throwable $e) {
                Log::error('Pembayaran Cash POS Oleh-Oleh gagal', [
                    'kode_pesanan' => $pesanan->kode_pesanan,
                    'message' => $e->getMessage(),
                ]);

                return back()->with(
                    'error',
                    'Gagal memproses pembayaran Cash. Periksa log Laravel.'
                );
            }
        }

        // QRIS: menuju Midtrans Sandbox.
        try {
            Config::$serverKey =
                config('services.midtrans.server_key');

            Config::$clientKey =
                config('services.midtrans.client_key');

            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $details = $pesanan->detailPesanans()
                ->with('olehOleh')
                ->get();

            $itemDetails = [];

            foreach ($details as $detail) {
                $itemDetails[] = [
                    'id' => 'OLEH-' . $detail->id_oleh_oleh,
                    'price' => (int) $detail->harga,
                    'quantity' => (int) $detail->qty,
                    'name' => mb_substr(
                        $detail->olehOleh?->nama ?? 'Oleh-Oleh',
                        0,
                        50
                    ),
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $pesanan->kode_pesanan,
                    'gross_amount' => (int) $pesanan->total_harga,
                ],
                'customer_details' => [
                    'first_name' => $pesanan->nama_pelanggan,
                ],
                'item_details' => $itemDetails,
                'enabled_payments' => ['other_qris'],
                'callbacks' => [
                    'finish' => route('kasir.oleholeh.pos.hasil', [
                        'kode' => $pesanan->kode_pesanan,
                    ]),
                ],
            ];

            $snap = Snap::createTransaction($params);

            if (empty($snap->redirect_url)) {
                throw new \RuntimeException(
                    'URL pembayaran QRIS tidak tersedia.'
                );
            }

            session()->forget(self::CART_KEY);

            return redirect()->away($snap->redirect_url);

        } catch (\Throwable $e) {
            Log::error('Pembuatan QRIS POS Oleh-Oleh gagal', [
                'kode_pesanan' => $pesanan->kode_pesanan,
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->route('kasir.oleholeh.pos')
                ->with(
                    'error',
                    'Gagal membuka QRIS. Pesanan ' .
                    $pesanan->kode_pesanan .
                    ' sudah tercatat tetapi belum dibayar. ' .
                    'Periksa riwayat sebelum membuat transaksi baru.'
                );
        }
    }


    public function cash(string $kode): View
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->where('kode_pesanan', 'like', 'POSO-%')
            ->where('id_user', Auth::guard('admin')->id())
            ->where('metode_pembayaran', 'Cash')
            ->with('detailPesanans.olehOleh')
            ->firstOrFail();

        return view('kasir.pos-oleholeh.cash', [
            'pesanan' => $pesanan,
        ]);
    }

    public function konfirmasiCash(
        Request $request,
        string $kode
    ): RedirectResponse {
        $validated = $request->validate([
            'uang_diterima' => [
                'required',
                'string',
                'regex:/^\d+(?:\.\d{3})*$/',
            ],
        ], [
            'uang_diterima.required' => 'Masukkan uang diterima.',
            'uang_diterima.regex' => 'Contoh nominal: 50000 atau 50.000.',
        ]);

        $uangDiterima = (int) str_replace(
            '.',
            '',
            $validated['uang_diterima']
        );

        try {
            $hasil = DB::transaction(function () use ($kode, $uangDiterima) {
                $pesanan = Pesanan::query()
                    ->where('kode_pesanan', $kode)
                    ->where('kode_pesanan', 'like', 'POSO-%')
                    ->where('id_user', Auth::guard('admin')->id())
                    ->where('metode_pembayaran', 'Cash')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pesanan->status !== 'Menunggu Pembayaran') {
                    throw new \RuntimeException(
                        'Transaksi sudah diproses atau dibatalkan.'
                    );
                }

                $total = (int) $pesanan->total_harga;

                if ($uangDiterima < $total) {
                    throw new \RuntimeException(
                        'Uang diterima belum mencukupi.'
                    );
                }

                $details = $pesanan->detailPesanans()
                    ->whereNotNull('id_oleh_oleh')
                    ->orderBy('id_oleh_oleh')
                    ->get();

                if ($details->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail produk tidak ditemukan.'
                    );
                }

                $jumlahPerProduk = $details
                    ->groupBy('id_oleh_oleh')
                    ->map(fn ($baris) => $baris->sum('qty'))
                    ->sortKeys();

                $produks = OlehOleh::query()
                    ->whereIn('id_oleh_oleh', $jumlahPerProduk->keys())
                    ->orderBy('id_oleh_oleh')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_oleh_oleh');

                // Periksa SEMUA stok dahulu.
                foreach ($jumlahPerProduk as $id => $qty) {
                    $produk = $produks->get($id);

                    if (!$produk || (int) $produk->stok < $qty) {
                        throw new \RuntimeException(
                            'Stok tidak cukup. Periksa stok produk sebelum konfirmasi.'
                        );
                    }
                }

                // Stok dikurangi hanya saat pembayaran berhasil.
                foreach ($jumlahPerProduk as $id => $qty) {
                    $produk = $produks->get($id);
                    $stokBaru = (int) $produk->stok - $qty;

                    $produk->stok = $stokBaru;
                    $produk->status = $stokBaru > 0
                        ? 'Tersedia'
                        : 'Tidak Tersedia';
                    $produk->save();
                }

                // Tandai detail sebagai selesai agar proses
                // verifikasi lama tidak memotong stok lagi.
                foreach ($details as $detail) {
                    $detail->status_item = 'Selesai';
                    $detail->save();
                }

                $pesanan->status = 'Selesai';
                $pesanan->save();


                TransaksiPembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'kanal' => 'POS_OLEHOLEH',
                    'metode_pembayaran' => 'Cash',
                    'jenis' => 'Penerimaan',
                    'jumlah' => $total,
                    'dibayar_pada' => now('Asia/Jakarta'),
                    'referensi' => 'CASH-POSO-' . $pesanan->id_pesanan,
                    'keterangan' => 'Pembayaran tunai Kasir Oleh-Oleh',
                ]);

                return [
                    'kembalian' => $uangDiterima - $total,
                ];
            });

            return redirect()
                ->route('kasir.oleholeh.pos.cash', [
                    'kode' => $kode,
                ])
                ->with('success', 'Pembayaran Cash berhasil.')
                ->with('kembalian_cash', $hasil['kembalian']);

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Konfirmasi gagal. Periksa log Laravel.'
            );
        }
    }

    public function riwayat(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $allowedStatuses = [
            'Menunggu Pembayaran',
            'Menunggu Pengambilan',
            'Lunas',
            'Selesai',
            'Batal',
            'Pembayaran Gagal',
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = '';
        }

        $query = Pesanan::query()
            ->where('kode_pesanan', 'like', 'POSO-%')
            ->where('created_at', '>=', now()->subDays(30))
            ->with([
                'detailPesanans' => function ($query) {
                    $query->whereNotNull('id_oleh_oleh')
                        ->with('olehOleh');
                },
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', '%' . $search . '%')
                ->orWhere('nama_pelanggan', 'like', '%' . $search . '%');
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $pesanans = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        // =========================================
        // RINGKASAN PENDAPATAN HARI INI
        // =========================================

        $ringkasanPendapatan = PendapatanService::ringkasan(
            'hari_ini',
            'POS_OLEHOLEH'
        );

        $pendapatanCash = $ringkasanPendapatan['cash'];

        $pendapatanQris = $ringkasanPendapatan['qris'];

        $totalPendapatan = $ringkasanPendapatan['pendapatan_bersih'];

        return view('kasir.pos-oleholeh.riwayat', [
            'pesanans' => $pesanans,
            'search' => $search,
            'status' => $status,
            'kasir' => Auth::guard('admin')->user(),

            'pendapatanCash' => $pendapatanCash,
            'pendapatanQris' => $pendapatanQris,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }

    public function hasil(string $kode): View
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->where('kode_pesanan', 'like', 'POSO-%')
            ->where('id_user', Auth::guard('admin')->id())
            ->with('detailPesanans.olehOleh')
            ->firstOrFail();

        // Otomatis verifikasi pembayaran QRIS
        if (
            $pesanan->metode_pembayaran === 'QRIS'
            && in_array($pesanan->status, [
                'Menunggu Pembayaran',
                'Menunggu Pengambilan',
                'Lunas',
                'Selesai',
            ], true)
        ) {
            $sudahTercatat = TransaksiPembayaran::query()
                ->where('id_pesanan', $pesanan->id_pesanan)
                ->where('kanal', 'POS_OLEHOLEH')
                ->where('metode_pembayaran', 'QRIS')
                ->where('jenis', 'Penerimaan')
                ->exists();

            if (
                !$sudahTercatat
                || $pesanan->status !== 'Selesai'
            ) {
                $this->cekPembayaranQris($kode);

                // Ambil ulang data setelah verifikasi
                $pesanan->refresh();
                $pesanan->load('detailPesanans.olehOleh');
            }
        }

        return view('kasir.pos-oleholeh.hasil', [
            'pesanan' => $pesanan,
        ]);
    }


    public function cekPembayaranQris(
        string $kode
    ): RedirectResponse {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->where('kode_pesanan', 'like', 'POSO-%')
            ->where('id_user', Auth::guard('admin')->id())
            ->where('metode_pembayaran', 'QRIS')
            ->firstOrFail();

        
        // Transaksi yang sudah dibayar melalui notifikasi Midtrans
        // tetap boleh diproses untuk menyelesaikan pengurangan stok.
        if (!in_array(
            $pesanan->status,
            [
                'Menunggu Pembayaran',
                'Menunggu Pengambilan',
                'Lunas',
                'Selesai',
            ],
            true
        )) {
            return back()->with(
                'success',
                'Status transaksi: ' . $pesanan->status
            );
        }


        try {
            Config::$serverKey =
                config('services.midtrans.server_key');

            Config::$clientKey =
                config('services.midtrans.client_key');

            Config::$isProduction = false;

            $response = Transaction::status(
                $pesanan->kode_pesanan
            );

            Log::info('DEBUG QRIS OLEHOLEH', [
                'kode_pesanan' => $pesanan->kode_pesanan,
                'status_midtrans' => $response->transaction_status ?? null,
                'gross_amount' => $response->gross_amount ?? null,
                'settlement_time' => $response->settlement_time ?? null,
            ]);

            $status = strtolower(
                (string) ($response->transaction_status ?? '')
            );

            $fraud = strtolower(
                (string) ($response->fraud_status ?? '')
            );

            $orderCocok = (string) ($response->order_id ?? '')
                === $pesanan->kode_pesanan;

            $nominalCocok = is_numeric(
                $response->gross_amount ?? null
            ) && (int) round(
                (float) $response->gross_amount * 100
            ) === (int) $pesanan->total_harga * 100;

            $currencyCocok = strtoupper(
                (string) ($response->currency ?? 'IDR')
            ) === 'IDR';

            if (!$orderCocok || !$nominalCocok || !$currencyCocok) {
                Log::warning('Data transaksi Midtrans tidak cocok', [
                    'kode_pesanan' => $kode,
                ]);

                return back()->with(
                    'error',
                    'Data pembayaran Midtrans tidak sesuai.'
                );
            }

            $berhasil = $status === 'settlement'
                || ($status === 'capture' && $fraud === 'accept');

            // Jika pembayaran belum berhasil
            if (!$berhasil) {
                if (in_array(
                    $status,
                    ['deny', 'cancel', 'expire', 'failure'],
                    true
                )) {
                    DB::transaction(function () use ($pesanan) {
                        $locked = Pesanan::query()
                            ->whereKey($pesanan->getKey())
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($locked->status === 'Menunggu Pembayaran') {
                            $locked->status = 'Pembayaran Gagal';
                            $locked->save();
                        }
                    });

                    return back()->with(
                        'error',
                        'Pembayaran QRIS tidak berhasil atau sudah kedaluwarsa.'
                    );
                }

                return back()->with(
                    'error',
                    'Pembayaran QRIS masih menunggu konfirmasi Midtrans.'
                );
            }

            // =========================================
            // PEMBAYARAN QRIS BERHASIL
            // =========================================

            $waktuPembayaran = !empty($response->settlement_time)
                ? \Illuminate\Support\Carbon::parse(
                    $response->settlement_time,
                    'Asia/Jakarta'
                )
                : now('Asia/Jakarta');

            // Catat penerimaan QRIS setelah verifikasi berhasil.
            DB::transaction(function () use ($pesanan, $waktuPembayaran) {
                $locked = Pesanan::query()
                    ->whereKey($pesanan->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

            
                TransaksiPembayaran::firstOrCreate(
                    [
                        'referensi' => 'QRIS-' . $locked->kode_pesanan,
                    ],
                    [
                        'id_pesanan' => $locked->id_pesanan,
                        'kanal' => 'POS_OLEHOLEH',
                        'metode_pembayaran' => 'QRIS',
                        'jenis' => 'Penerimaan',
                        'jumlah' => (int) $locked->total_harga,
                        'dibayar_pada' => $waktuPembayaran,
                        'keterangan' => 'Pembayaran QRIS POS Oleh-Oleh',
                    ]
                );
            });

            // Lanjutkan proses pengurangan stok
            DB::transaction(function () use ($pesanan) {
                $locked = Pesanan::query()
                    ->whereKey($pesanan->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

            
                
                // Stok boleh diproses untuk pembayaran yang baru
                // dikonfirmasi atau sudah dikonfirmasi webhook.
                // Status Selesai tidak boleh diproses ulang.
                if (!in_array(
                    $locked->status,
                    ['Menunggu Pembayaran', 'Menunggu Pengambilan'],
                    true
                )) {
                    return;
                }


                $details = $locked->detailPesanans()
                    ->whereNotNull('id_oleh_oleh')
                    ->orderBy('id_oleh_oleh')
                    ->get();

                if ($details->isEmpty()) {
                    throw new \RuntimeException(
                        'Detail produk tidak ditemukan.'
                    );
                }

                $jumlahPerProduk = $details
                    ->groupBy('id_oleh_oleh')
                    ->map(fn ($baris) => $baris->sum('qty'))
                    ->sortKeys();

                $produks = OlehOleh::query()
                    ->whereIn(
                        'id_oleh_oleh',
                        $jumlahPerProduk->keys()->all()
                    )
                    ->orderBy('id_oleh_oleh')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_oleh_oleh');

                // Periksa seluruh stok sebelum mengubah stok apa pun.
                foreach ($jumlahPerProduk as $id => $qty) {
                    $produk = $produks->get($id);

                    if (!$produk || (int) $produk->stok < $qty) {
                        throw new \RuntimeException(
                            'Pembayaran diterima, tetapi stok tidak cukup. ' .
                            'Hubungi pengelola untuk penanganan transaksi.'
                        );
                    }
                }

                foreach ($jumlahPerProduk as $id => $qty) {
                    $produk = $produks->get($id);
                    $stokBaru = (int) $produk->stok - (int) $qty;

                    $produk->stok = $stokBaru;
                    $produk->status = $stokBaru > 0
                        ? 'Tersedia'
                        : 'Tidak Tersedia';
                    $produk->save();
                }

                foreach ($details as $detail) {
                    $detail->status_item = 'Selesai';
                    $detail->save();
                }

                $locked->status = 'Selesai';
                $locked->save();
            });

            return redirect()
                ->route('kasir.oleholeh.pos.hasil', [
                    'kode' => $kode,
                ])
                ->with(
                    'success',
                    'Pembayaran QRIS terverifikasi. Stok berhasil diperbarui.'
                );

        } catch (\Throwable $e) {
            Log::error('Verifikasi QRIS POS Oleh-Oleh gagal', [
                'kode_pesanan' => $kode,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                $e instanceof \RuntimeException
                    ? $e->getMessage()
                    : 'Pemeriksaan QRIS gagal. Periksa log Laravel.'
            );
        }
    }


    // Menampilkan halaman pengelolaan stok Oleh-Oleh
    public function stock(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $items = OlehOleh::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('jenis', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pos-oleholeh.stok', [
            'items' => $items,
            'kasir' => Auth::guard('admin')->user(),
            'search' => $search,
        ]);
    }

    // Memperbarui stok produk Oleh-Oleh
    public function updateStock(
        Request $request,
        int $id_oleh_oleh
    ): RedirectResponse {
        $validated = $request->validate([
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        try {
            DB::transaction(function () use (
                $id_oleh_oleh,
                $validated
            ) {
                $produk = OlehOleh::query()
                    ->where('id_oleh_oleh', $id_oleh_oleh)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Perbarui jumlah stok saja.
                // Stok 0 tidak otomatis mengubah status produk.
                $produk->stok = (int) $validated['stok'];
                $produk->save();
            });

            return back()->with(
                'success',
                'Stok berhasil diperbarui.'
            );

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Stok gagal diperbarui. Silakan coba lagi.'
            );
        }
    }

    // Mengambil keranjang Kasir Oleh-Oleh dari session
    private function getCart(): array
    {
        $cart = session()->get(self::CART_KEY, []);

        return is_array($cart) ? $cart : [];
    }
}
