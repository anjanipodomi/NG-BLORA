<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\TransaksiPembayaran;
use App\Services\PendapatanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Auth;
use Midtrans\Transaction;

class PosMenuController extends Controller
{
    private const CART_KEY = 'kasir_menu_cart';

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $menus = Menu::query()
            ->tersedia()
            ->when($search !== '', function ($query) use ($search) {
                $query->search($search);
            })
            ->orderBy('kategori')
            ->orderBy('nama_menu')
            ->get();

        $cart = $this->getCart();

        $total = collect($cart)->sum(
            fn ($item) => $item['harga'] * $item['qty']
        );

        return view('kasir.pos-menu.index', [
            'menus' => $menus,
            'cart' => $cart,
            'total' => $total,
            'search' => $search,
            'kasir' => auth('admin')->user(),
        ]);
    }
    
    public function tambah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_menu' => ['required', 'integer', 'exists:menus,id_menu'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $menu = Menu::query()
            ->tersedia()
            ->findOrFail($validated['id_menu']);

        $cart = $this->getCart();

        $id = (string) $menu->id_menu;
        $qty = (int) $validated['qty'];

        $jumlahBaru = ($cart[$id]['qty'] ?? 0) + $qty;

        if ($jumlahBaru > 99) {
            return back()->with(
                'error',
                'Maksimal 99 item untuk setiap produk.'
            );
        }

        $cart[$id] = [
            'id_menu' => $menu->id_menu,
            'nama' => $menu->nama_menu,
            'harga' => (int) $menu->harga,
            'qty' => $jumlahBaru,
            'catatan' => $cart[$id]['catatan'] ?? '',
        ];

        session()->put(self::CART_KEY, $cart);

        return redirect()
            ->route('kasir.menu.pos')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_menu' => ['required', 'integer'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'catatan.max' =>
                'Catatan pesanan maksimal 255 karakter.',
        ]);

        $cart = $this->getCart();
        $id = (string) $validated['id_menu'];

        if (!isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ada di keranjang.');
        }

        $menu = Menu::query()
            ->tersedia()
            ->find($validated['id_menu']);

        if (!$menu) {
            return back()->with(
                'error',
                'Produk sudah tidak tersedia. Silakan hapus dari keranjang.'
            );
        }

        $cart[$id]['qty'] = (int) $validated['qty'];
        $cart[$id]['harga'] = (int) $menu->harga;
        $cart[$id]['catatan'] = trim(
            (string) ($validated['catatan'] ?? '')
        );

        session()->put(self::CART_KEY, $cart);

        return redirect()->route('kasir.menu.pos');
    }

    public function hapus(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_menu' => ['required', 'integer'],
        ]);

        $cart = $this->getCart();
        unset($cart[(string) $validated['id_menu']]);

        session()->put(self::CART_KEY, $cart);

        return redirect()
            ->route('kasir.menu.pos')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    public function kosongkan(): RedirectResponse
    {
        session()->forget(self::CART_KEY);

        return redirect()
            ->route('kasir.menu.pos')
            ->with('success', 'Keranjang dikosongkan.');
    }


    public function bayar(Request $request): RedirectResponse
    {

        $validated = $request->validate([
            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
            ],
            'metode_pembayaran' => [
                'required',
                'in:QRIS,Cash',
            ],

            'catatan_menu' => ['nullable', 'array'],
            'catatan_menu.*' => ['nullable', 'string', 'max:255'],
            'uang_diterima' => [
                'required_if:metode_pembayaran,Cash',
                'nullable',
                'regex:/^\d+(?:\.\d{3})*$/',
            ],
        ], [
            'metode_pembayaran.required' =>
                'Pilih metode pembayaran terlebih dahulu.',

            'uang_diterima.required_if' =>
                'Masukkan nominal uang yang diterima.',

            'uang_diterima.regex' =>
                'Gunakan nominal seperti 50000 atau 50.000.',
        ]);

        if ($validated['metode_pembayaran'] === 'QRIS') {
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
            return back()->with('error', 'Keranjang masih kosong.');
        }

        // Ambil ulang harga dari database, bukan dari session.
        $items = [];
        $total = 0;

        foreach ($cart as $item) {
            $menu = Menu::query()
                ->tersedia()
                ->find($item['id_menu'] ?? null);

            $qty = (int) ($item['qty'] ?? 0);

            if (!$menu || $qty < 1 || $qty > 99) {
                return back()->with(
                    'error',
                    'Ada menu yang tidak tersedia atau jumlahnya tidak valid.'
                );
            }

            $harga = (int) $menu->harga;
            $subtotal = $harga * $qty;

            
            $items[] = [
                'id' => $menu->id_menu,
                'nama' => $menu->nama_menu,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $subtotal,
                'catatan' => trim(
                    (string) (
                        array_key_exists(
                            $menu->id_menu,
                            $validated['catatan_menu'] ?? []
                        )
                        ? $validated['catatan_menu'][$menu->id_menu]
                        : ($item['catatan'] ?? '')
                    )
                ),
            ];

            $total += $subtotal;
        }

        if ($total <= 0) {
            return back()->with('error', 'Total transaksi tidak valid.');
        }


        // Periksa uang Cash sebelum membuat pesanan.
        if ($validated['metode_pembayaran'] === 'Cash') {
            $uangDiterimaAwal = (int) str_replace(
                '.',
                '',
                $validated['uang_diterima']
            );

            if ($uangDiterimaAwal < $total) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Uang diterima kurang dari total belanja.'
                    );
            }
        }

        $pesanan = null;

        try {
            $pesanan = DB::transaction(function () use ($validated, $items, $total) {
                $pesanan = Pesanan::create([
                    'id_user' => Auth::guard('admin')->id(),
                    'kode_pesanan' => 'POSM-' . now()->format('YmdHis')
                        . '-' . strtoupper(Str::random(6)),
                    'nama_pelanggan' => trim($validated['nama_pelanggan']),
                    'no_wa' => '-',
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'total_harga' => $total,
                    'status' => 'Menunggu Pembayaran',
                ]);

                foreach ($items as $item) {
                    DetailPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'id_menu' => $item['id'],
                        'qty' => $item['qty'],
                        'harga' => $item['harga'],
                        'subtotal' => $item['subtotal'],
                        'status_item' => 'Menunggu',
                        'catatan' => $item['catatan'] !== ''
                            ? $item['catatan']
                            : null,
                    ]);
                }

                return $pesanan;
            });

            
            if ($validated['metode_pembayaran'] === 'Cash') {

                $uangDiterima = (int) str_replace(
                    '.',
                    '',
                    $validated['uang_diterima']
                );

                if ($uangDiterima < $total) {
                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Uang diterima kurang dari total belanja.'
                        );
                }

                $kembalian = DB::transaction(
                    function () use ($pesanan, $uangDiterima) {

                        $locked = Pesanan::query()
                            ->whereKey($pesanan->getKey())
                            ->where(
                                'id_user',
                                Auth::guard('admin')->id()
                            )
                            ->where(
                                'metode_pembayaran',
                                'Cash'
                            )
                            ->lockForUpdate()
                            ->firstOrFail();

                        if (
                            $locked->status !== 'Menunggu Pembayaran'
                        ) {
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

                        $locked->status = 'Menunggu Pengambilan';
                        $locked->save();

                        TransaksiPembayaran::create([
                            'id_pesanan' => $locked->id_pesanan,
                            'kanal' => 'POS_MENU',
                            'metode_pembayaran' => 'Cash',
                            'jenis' => 'Penerimaan',
                            'jumlah' => $totalTagihan,
                            'dibayar_pada' => now('Asia/Jakarta'),
                            'referensi' =>
                                'CASH-POSM-' . $locked->id_pesanan,
                            'keterangan' =>
                                'Pembayaran tunai langsung di halaman POS Menu',
                        ]);

                        return $uangDiterima - $totalTagihan;
                    }
                );

                
                session()->forget(self::CART_KEY);

                return redirect()
                    ->route('kasir.menu.pos.hasil', [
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
            }

            Config::$serverKey = config('services.midtrans.server_key');
            Config::$clientKey = config('services.midtrans.client_key');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            Config::$curlOptions = [
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_HTTPHEADER => [],
            ];

            Log::info('POS Menu: Memulai permintaan ke Midtrans', [
                'kode_pesanan' => $pesanan->kode_pesanan,
            ]);


            $payments = ['other_qris'];

            $params = [
                'transaction_details' => [
                    'order_id' => $pesanan->kode_pesanan,
                    'gross_amount' => $total,
                ],
                'item_details' => array_map(
                    fn ($item) => [
                        'id' => (string) $item['id'],
                        'price' => $item['harga'],
                        'quantity' => $item['qty'],
                        'name' => mb_substr($item['nama'], 0, 50),
                    ],
                    $items
                ),
                'customer_details' => [
                    'first_name' => trim($validated['nama_pelanggan']),
                ],
                'enabled_payments' => $payments,
                'callbacks' => [
                    'finish' => route('kasir.menu.pos.hasil', [
                        'kode' => $pesanan->kode_pesanan,
                    ]),
                ],
            ];

            $snap = Snap::createTransaction($params);


            Log::info('POS Menu: Midtrans berhasil merespons', [
                'kode_pesanan' => $pesanan->kode_pesanan,
            ]);

            if (empty($snap->redirect_url)) {
                throw new \RuntimeException('URL pembayaran Midtrans tidak tersedia.');
            }

            session()->forget(self::CART_KEY);

            return redirect()->away($snap->redirect_url);

        } catch (\Throwable $e) {
            Log::error('Checkout POS Menu gagal', [
                'pesanan' => $pesanan?->kode_pesanan,
                'message' => $e->getMessage(),
            ]);

            if ($pesanan) {
                try {
                    Pesanan::whereKey($pesanan->getKey())
                        ->where('status', 'Menunggu Pembayaran')
                        ->update(['status' => 'Pembayaran Gagal']);
                } catch (\Throwable $statusError) {
                    report($statusError);
                }
            }

            return back()->with(
                'error',
                'Gagal membuat pembayaran. Periksa konfigurasi Midtrans dan log Laravel.'
            );
        }
    }

    public function riwayat(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $allowedStatuses = [
            'Menunggu Pembayaran',
            'Lunas',
            'Menunggu Pengambilan',
            'Selesai',
            'Batal',
            'Pembayaran Gagal',
        ];

        $query = Pesanan::query()
            ->with('details.menu')
            ->where('kode_pesanan', 'like', 'POSM-%')
            ->where('created_at', '>=', now()->subDays(30));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%");
            });
        }

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $pesanans = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // RINGKASAN PENDAPATAN POS MENU HARI INI
        // ==========================================

        $hariIni = now('Asia/Jakarta');

        $ringkasanPendapatan = PendapatanService::ringkasan(
            'hari_ini',
            'POS_MENU'
        );

        $totalCashHariIni = $ringkasanPendapatan['cash'];

        $totalQrisHariIni = $ringkasanPendapatan['qris'];

        $totalPendapatanHariIni =
            $ringkasanPendapatan['pendapatan_bersih'];

        return view('kasir.pos-menu.riwayat', [
            'pesanans' => $pesanans,
            'search' => $search,
            'status' => $status,
            'allowedStatuses' => $allowedStatuses,
            'kasir' => Auth::guard('admin')->user(),

            // Ringkasan pendapatan harian
            'totalQrisHariIni' => $totalQrisHariIni,
            'totalCashHariIni' => $totalCashHariIni,
            'totalPendapatanHariIni' => $totalPendapatanHariIni,
            'tanggalPendapatan' => $hariIni->format('d/m/Y'),
        ]);
    }


    public function cekPembayaran(string $kode): RedirectResponse
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->where('id_user', Auth::guard('admin')->id())
            ->where('kode_pesanan', 'like', 'POSM-%')
            ->firstOrFail();

        if (in_array($pesanan->status, [
            'Lunas',
            'Menunggu Pengambilan',
            'Selesai',
        ], true)) {
            return back()->with(
                'success',
                'Pembayaran transaksi ini sudah terkonfirmasi.'
            );
        }

        if ($pesanan->status === 'Batal') {
            return back()->with(
                'error',
                'Pesanan yang sudah dibatalkan tidak dapat dikonfirmasi.'
            );
        }

        try {
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$clientKey = config('services.midtrans.client_key');
            Config::$isProduction = false;
            Config::$isSanitized = true;

            $response = Transaction::status($pesanan->kode_pesanan);

            $status = strtolower(
                (string) ($response->transaction_status ?? '')
            );

            $fraud = strtolower(
                (string) ($response->fraud_status ?? '')
            );

            $orderId = (string) ($response->order_id ?? '');
            $amount = (float) ($response->gross_amount ?? -1);
            $currency = strtoupper(
                (string) ($response->currency ?? 'IDR')
            );

            if (
                $orderId !== $pesanan->kode_pesanan ||
                (int) round($amount * 100) !==
                    (int) $pesanan->total_harga * 100 ||
                $currency !== 'IDR'
            ) {
                return back()->with(
                    'error',
                    'Data pembayaran Midtrans tidak sesuai dengan pesanan.'
                );
            }

            $berhasil = $status === 'settlement'
                || ($status === 'capture' && $fraud === 'accept');

            
            if ($berhasil) {
                DB::transaction(function () use ($pesanan, $response) {
                    $locked = Pesanan::query()
                        ->whereKey($pesanan->getKey())
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (in_array(
                        $locked->status,
                        ['Menunggu Pembayaran', 'Pembayaran Gagal'],
                        true
                    )) {
                        $locked->status = 'Menunggu Pengambilan';
                        $locked->save();
                    }

                    // Sinkronkan penerimaan dengan Dashboard Admin.
                    $this->catatPembayaranQris($locked, $response);
                });

                return back()->with(
                    'success',
                    'Pembayaran berhasil dikonfirmasi oleh Midtrans.'
                );
            }

            if (in_array($status, [
                'deny',
                'cancel',
                'expire',
                'failure',
            ], true)) {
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
                    'Pembayaran tidak berhasil. Status Midtrans: ' . $status
                );
            }

            return back()->with(
                'error',
                'Pembayaran belum berhasil. Status Midtrans: ' . $status
            );

        } catch (\Throwable $e) {
            Log::error('Gagal mengecek pembayaran POS Menu', [
                'kode_pesanan' => $kode,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Gagal menghubungi Midtrans. Silakan coba lagi.'
            );
        }
    }


public function cash(string $kode): View
{
    $pesanan = Pesanan::query()
        ->where('kode_pesanan', $kode)
        ->where('kode_pesanan', 'like', 'POSM-%')
        ->where('id_user', Auth::guard('admin')->id())
        ->where('metode_pembayaran', 'Cash')
        ->with('details.menu')
        ->firstOrFail();

    return view('kasir.pos-menu.cash', [
        'pesanan' => $pesanan,
        'kasir' => Auth::guard('admin')->user(),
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
            'uang_diterima.required' => 'Masukkan uang yang diterima.',
            'uang_diterima.regex' => 'Gunakan angka, misalnya 50000 atau 50.000.',
        ]);

        $validated['uang_diterima'] = (int) str_replace(
            '.',
            '',
            $validated['uang_diterima']
        );


        try {
            $hasil = DB::transaction(function () use ($kode, $validated) {
                $pesanan = Pesanan::query()
                    ->where('kode_pesanan', $kode)
                    ->where('kode_pesanan', 'like', 'POSM-%')
                    ->where('id_user', Auth::guard('admin')->id())
                    ->where('metode_pembayaran', 'Cash')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pesanan->status !== 'Menunggu Pembayaran') {
                    return [
                        'success' => false,
                        'message' => 'Transaksi ini sudah diproses atau dibatalkan.',
                    ];
                }

                $uangDiterima = (int) $validated['uang_diterima'];
                $total = (int) $pesanan->total_harga;

                if ($uangDiterima < $total) {
                    return [
                        'success' => false,
                        'message' => 'Uang diterima kurang dari total pembayaran.',
                    ];
                }

                // Menunggu Pengambilan = sudah dibayar,
                // sesuai status yang digunakan proyek saat ini.
                $pesanan->status = 'Menunggu Pengambilan';
                $pesanan->save();


                TransaksiPembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'kanal' => 'POS_MENU',
                    'metode_pembayaran' => 'Cash',
                    'jenis' => 'Penerimaan',
                    'jumlah' => $total,
                    'dibayar_pada' => now('Asia/Jakarta'),
                    'referensi' => 'CASH-POSM-' . $pesanan->id_pesanan,
                    'keterangan' => 'Pembayaran tunai Kasir Menu',
                ]);

                return [
                    'success' => true,
                    'kembalian' => $uangDiterima - $total,
                ];
            });

            if (!$hasil['success']) {
                return back()->with('error', $hasil['message']);
            }

            return redirect()
                ->route('kasir.menu.pos.cash', ['kode' => $kode])
                ->with(
                    'success',
                    'Pembayaran Cash berhasil dikonfirmasi.'
                )
                ->with('kembalian_cash', $hasil['kembalian']);

        } catch (\Throwable $e) {
            Log::error('Konfirmasi Cash POS Menu gagal', [
                'kode_pesanan' => $kode,
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Konfirmasi pembayaran gagal. Silakan coba lagi.'
            );
        }
    }


    public function hasil(string $kode): View
    {
        $pesanan = Pesanan::query()
            ->where('kode_pesanan', $kode)
            ->where('kode_pesanan', 'like', 'POSM-%')
            ->where('id_user', Auth::guard('admin')->id())
            ->with('details.menu')
            ->firstOrFail();

        // Verifikasi status langsung ke Midtrans.
        // Jangan percaya status yang ada di URL browser.
        if (
            $pesanan->metode_pembayaran === 'QRIS' &&
            $pesanan->status === 'Menunggu Pembayaran'
        ) {
            try {
                Config::$serverKey = config('services.midtrans.server_key');
                Config::$clientKey = config('services.midtrans.client_key');
                Config::$isProduction = filter_var(
                    config('services.midtrans.is_production', false),
                    FILTER_VALIDATE_BOOLEAN
                );

                $response = Transaction::status($pesanan->kode_pesanan);

                $status = strtolower(
                    (string) ($response->transaction_status ?? '')
                );

                $fraud = strtolower(
                    (string) ($response->fraud_status ?? '')
                );

                $berhasil = $status === 'settlement'
                    || ($status === 'capture' && $fraud === 'accept');

                $kodeSesuai = (string) ($response->order_id ?? '')
                    === $pesanan->kode_pesanan;

                $nominalSesuai = is_numeric(
                    $response->gross_amount ?? null
                ) && (int) round(
                    (float) $response->gross_amount * 100
                ) === (int) $pesanan->total_harga * 100;

                $mataUangSesuai = strtoupper(
                    (string) ($response->currency ?? 'IDR')
                ) === 'IDR';

                if (
                    $berhasil &&
                    $kodeSesuai &&
                    $nominalSesuai &&
                    $mataUangSesuai
                ) {
                    DB::transaction(function () use ($pesanan, $response) {
                        $locked = Pesanan::query()
                            ->whereKey($pesanan->getKey())
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($locked->status === 'Menunggu Pembayaran') {
                            $locked->status = 'Menunggu Pengambilan';
                            $locked->save();
                        }

                        // Catat pembayaran QRIS untuk Dashboard Admin.
                        $this->catatPembayaranQris(
                            $locked,
                            $response
                        );
                    });
                }

            } catch (\Throwable $e) {
                Log::warning('Pemeriksaan hasil QRIS gagal', [
                    'kode_pesanan' => $kode,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $pesanan->refresh();

        return view('kasir.pos-menu.hasil', [
            'pesanan' => $pesanan,
        ]);
    }


    /**
     * Mencatat penerimaan QRIS POS Menu setelah status
     * pembayaran berhasil diverifikasi melalui Midtrans.
     *
     * Dipanggil saat pesanan sudah dikunci dalam transaksi DB.
     */
    private function catatPembayaranQris(
        Pesanan $pesanan,
        object $response
    ): void {
        // Hanya berlaku untuk transaksi QRIS POS Menu.
        if (
            !str_starts_with($pesanan->kode_pesanan, 'POSM-') ||
            $pesanan->metode_pembayaran !== 'QRIS'
        ) {
            return;
        }

        // Jangan mencatat pesanan yang batal.
        if ($pesanan->status === 'Batal') {
            return;
        }

        // Catat hanya jika status pesanan sudah dibayar.
        if (!in_array(
            $pesanan->status,
            ['Menunggu Pengambilan', 'Lunas', 'Selesai'],
            true
        )) {
            return;
        }

        // Utamakan waktu settlement dari Midtrans.
        $waktuPembayaran = now('Asia/Jakarta');
        $keteranganWaktu = '';

        if (!empty($response->settlement_time)) {
            try {
                $waktuPembayaran = \Carbon\Carbon::parse(
                    $response->settlement_time,
                    'Asia/Jakarta'
                );
            } catch (\Throwable $e) {
                $keteranganWaktu =
                    'Waktu settlement tidak valid; menggunakan waktu konfirmasi. ';
            }
        } else {
            $keteranganWaktu =
                'Waktu settlement tidak tersedia; menggunakan waktu konfirmasi. ';
        }

        // Referensi sama dengan webhook Midtrans.
        // Satu transaksi QRIS hanya memiliki satu penerimaan.
        TransaksiPembayaran::firstOrCreate(
            [
                'referensi' => 'QRIS-' . $pesanan->kode_pesanan,
            ],
            [
                'id_pesanan' => $pesanan->id_pesanan,
                'kanal' => 'POS_MENU',
                'metode_pembayaran' => 'QRIS',
                'jenis' => 'Penerimaan',
                'jumlah' => (int) $pesanan->total_harga,
                'dibayar_pada' => $waktuPembayaran,
                'keterangan' =>
                    $keteranganWaktu .
                    'Pembayaran QRIS POS Menu terverifikasi melalui Midtrans.',
            ]
        );
    }

    private function getCart(): array
    {
        $cart = session()->get(self::CART_KEY, []);

        return is_array($cart) ? $cart : [];
    }
}
