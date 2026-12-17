<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\OlehOleh;
use App\Models\PaketBundling;
use App\Models\Pesanan;
use App\Models\TransaksiPembayaran;
use App\Models\TiketWahana;
use App\Models\ReservasiOuting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PesananController extends Controller
{
    public function keranjang()
    {
        $cart = $this->bersihkanPaketOutingDariKeranjang();

        return view('public.pesanan.keranjang', [
            'cart' => $cart,
            'total' => $this->hitungTotal($cart),
        ]);
    }

    public function tambah(Request $request)
    {
        $type = $request->input('type') ?? $request->input('jenis');

        // Paket Outing wajib melalui formulir reservasi khusus.
        if ($type === 'bundling') {
            return redirect()
                ->route('public.paketbundling.index')
                ->with(
                    'error',
                    'Paket Outing hanya dapat dipesan melalui formulir reservasi.'
                );
        }

        if (!$type || !in_array($type, ['menu', 'wahana', 'oleh_oleh'], true)) {
            return back()->withInput()->with('error', 'Jenis produk tidak valid.');
        }

        $id = $request->input('id');

        if ($id === null || !is_numeric($id) || (int) $id < 1) {
            return back()->withInput()->with('error', 'Produk tidak ditemukan.');
        }

        $id = (int) $id;
        $qty = $request->input('qty', 1);

        if (!is_numeric($qty) || (int) $qty < 1) {
            return back()->withInput()->with('error', 'Jumlah produk minimal 1.');
        }

        $qty = min((int) $qty, 99);
        $product = $this->ambilProduk($type, $id);

        if (!$product) {
            return back()->with('error', 'Produk yang dipilih tidak ditemukan.');
        }

        $harga = $this->ambilHarga($type, $product);

        if ($harga === null || $harga < 0) {
            return back()->with('error', 'Harga produk tidak ditemukan.');
        }

        $key = $type . '_' . $id;
        $cart = session()->get('keranjang', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = min(
                (int) ($cart[$key]['qty'] ?? 0) + $qty,
                99
            );

            $cart[$key]['harga'] = (int) $harga;
            $cart[$key]['nama'] = $this->ambilNama($type, $product);
            $cart[$key]['subtotal'] = $harga * $cart[$key]['qty'];
        } else {
            $cart[$key] = [
                'key' => $key,
                'type' => $type,
                'id' => $id,
                'nama' => $this->ambilNama($type, $product),
                'harga' => (int) $harga,
                'qty' => $qty,
                'gambar' => $this->ambilGambar($product),
                'subtotal' => (int) $harga * $qty,
            ];
        }

        $cart[$key]['gambar'] = $this->ambilGambar($product);

        session()->put('keranjang', $cart);
        session()->save();

        $cartCount = collect($cart)
            ->filter(function ($item) {
                return is_array($item)
                    && in_array(
                        $item['type'] ?? '',
                        ['wahana', 'menu', 'oleh_oleh'],
                        true
                    );
            })
            ->sum(function ($item) {
                return max(0, (int) ($item['qty'] ?? 0));
            });

        $message = $cart[$key]['nama']
            . ' berhasil ditambahkan ke keranjang.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_count' => (int) $cartCount,
            ]);
        }

        return redirect()->route('pesanan.keranjang')
            ->with('success', $message);
    }

    public function update(Request $request)
    {
        $request->validate([
            'key' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'key.required' => 'Item tidak ditemukan.',
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka.',
            'qty.min' => 'Jumlah minimal 1.',
            'qty.max' => 'Jumlah maksimal 99.',
        ]);

        $key = $request->input('key');
        $qty = (int) $request->input('qty');
        $cart = $this->bersihkanPaketOutingDariKeranjang();

        if (!is_array($cart)) {
            $cart = [];
        }

        if (!isset($cart[$key])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $cart[$key]['qty'] = $qty;
        $cart[$key]['subtotal'] = (int) ($cart[$key]['harga'] ?? 0) * $qty;

        session()->put('keranjang', $cart);
        session()->save();

        return back()->with('success', 'Jumlah pesanan berhasil diperbarui.');
    }

    public function hapus($key)
    {
        $cart = session()->get('keranjang', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        if (!isset($cart[$key])) {
            return back()->with('error', 'Item tidak ditemukan di keranjang.');
        }

        $nama = $cart[$key]['nama'] ?? 'Produk';
        unset($cart[$key]);

        session()->put('keranjang', $cart);
        session()->save();

        return back()->with('success', $nama . ' berhasil dihapus dari keranjang.');
    }

    public function kosongkan()
    {
        session()->forget('keranjang');
        session()->save();

        return redirect()->route('pesanan.keranjang')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    public function checkout()
    {
        $cart = $this->bersihkanPaketOutingDariKeranjang();

        if (!is_array($cart)) {
            $cart = [];
        }

        if (empty($cart)) {
            return redirect()->route('pesanan.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        return view('public.pesanan.pembayaran', [
            'cart' => $cart,
            'total' => $this->hitungTotal($cart),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_wa' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+628[0-9]{8,11}$/',
            ],
            'metode_pembayaran' => ['required', 'in:Cash,QRIS'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 255 karakter.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_wa.regex' => 'Nomor WhatsApp harus diawali +628 dan memiliki jumlah digit yang valid.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in' => 'Metode pembayaran tidak valid.',
        ]);

        $cart = $this->bersihkanPaketOutingDariKeranjang();

        if (!is_array($cart) || empty($cart)) {
            return redirect()->route('pesanan.keranjang')
                ->with('error', 'Keranjang masih kosong.');
        }

        // Validasi persetujuan ketentuan jika keranjang berisi tiket wahana.
        $containsWahana = collect($cart)->contains(
            fn ($item) => is_array($item)
                && ($item['type'] ?? null) === 'wahana'
        );


        // Tiket wahana yang dibeli online wajib dibayar via QRIS.
        // Berlaku juga jika keranjang berisi tiket wahana
        // bersama jenis produk lainnya.
        if (
            $containsWahana &&
            $validated['metode_pembayaran'] !== 'QRIS'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'metode_pembayaran' =>
                        'Pembelian tiket wahana secara online hanya menerima pembayaran QRIS Midtrans.',
                ]);
        }


        if ($containsWahana) {
            $request->validate([
                'persetujuan_ketentuan' => ['required', 'accepted'],
            ], [
                'persetujuan_ketentuan.required' =>
                    'Kamu wajib menyetujui ketentuan pembelian tiket wahana.',

                'persetujuan_ketentuan.accepted' =>
                    'Kamu wajib menyetujui ketentuan pembelian tiket wahana.',
            ]);
        }


        if ($containsWahana) {
            $tanggalValidated = $request->validate([
                'tanggal_kunjungan' => [
                    'required',
                    'date',
                    'after_or_equal:' . now('Asia/Jakarta')->toDateString(),
                ],
            ], [
                'tanggal_kunjungan.required' =>
                    'Tanggal kunjungan wajib dipilih.',

                'tanggal_kunjungan.date' =>
                    'Format tanggal kunjungan tidak valid.',

                'tanggal_kunjungan.after_or_equal' =>
                    'Tanggal kunjungan tidak boleh sebelum hari ini.',
            ]);

            $validated['tanggal_kunjungan'] =
                $tanggalValidated['tanggal_kunjungan'];
        }


        if (!$this->keranjangValid($cart)) {
            return redirect()->route('pesanan.keranjang')
                ->with('error', 'Isi keranjang tidak valid. Silakan hapus produk lalu tambahkan kembali.');
        }

        $total = $this->hitungTotal($cart);

        if ($total < 1) {
            return back()->withInput()->with('error', 'Total pembayaran tidak valid.');
        }

        $isQris = $validated['metode_pembayaran'] === 'QRIS';

        if ($isQris) {
            if (!config('services.midtrans.server_key') || !config('services.midtrans.client_key')) {
                return back()->withInput()->with('error', 'Konfigurasi Midtrans belum lengkap. Periksa file .env dan config/services.php.');
            }

            if ($this->midtransIsProduction()) {
                return back()->withInput()->with('error', 'Mode Production belum diaktifkan untuk alur pengujian ini. Gunakan Midtrans Sandbox terlebih dahulu.');
            }
        }

        $pesanan = null;

        try {
            $pesanan = DB::transaction(function () use ($validated, $cart, $total) {
                $pesanan = Pesanan::create([
                    'id_user' => null,
                    'kode_pesanan' => $this->buatKodePesanan(),
                    'nama_pelanggan' => trim($validated['nama_pelanggan']),
                    'no_wa' => $this->normalisasiNomorWa($validated['no_wa']),
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'total_harga' => $total,
                    'status' => 'Menunggu Pembayaran',
                ]);

                foreach ($cart as $item) {
                    $detail = [
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => null,
                    'id_tiket_wahana' => null,
                    'id_oleh_oleh' => null,
                    'id_paket_bundling' => null,

                    'tanggal_kunjungan' =>
                        ($item['type'] ?? null) === 'wahana'
                            ? ($validated['tanggal_kunjungan'] ?? null)
                            : null,

                    'qty' => (int) $item['qty'],
                    'harga' => (int) $item['harga'],
                    'subtotal' => (int) $item['harga'] * (int) $item['qty'],
                    'status_item' => 'Menunggu',
                ];

                    switch ($item['type']) {
                        case 'menu':
                            $detail['id_menu'] = (int) $item['id'];
                            break;
                        case 'wahana':
                            $detail['id_tiket_wahana'] = (int) $item['id'];
                            break;
                        case 'oleh_oleh':
                            $detail['id_oleh_oleh'] = (int) $item['id'];
                            break;
                        case 'bundling':
                            $detail['id_paket_bundling'] = (int) $item['id'];
                            break;
                        default:
                            throw new \RuntimeException('Jenis produk dalam keranjang tidak valid.');
                    }

                    DetailPesanan::create($detail);
                }

                return $pesanan;
            });

            if ($isQris) {
                $this->aturMidtrans();

                $itemDetails = [];

                foreach ($cart as $item) {
                    $itemDetails[] = [
                        'id' => substr($item['type'] . '_' . $item['id'], 0, 50),
                        'price' => (int) $item['harga'],
                        'quantity' => (int) $item['qty'],
                        'name' => mb_substr((string) ($item['nama'] ?? 'Produk'), 0, 50),
                    ];
                }

                $params = [
                    'transaction_details' => [
                        'order_id' => $pesanan->kode_pesanan,
                        'gross_amount' => (int) $pesanan->total_harga,
                    ],
                    'item_details' => $itemDetails,
                    'customer_details' => [
                        'first_name' => trim($pesanan->nama_pelanggan),
                        'phone' => $pesanan->no_wa,
                    ],
                    'enabled_payments' => ['other_qris'],
                    'callbacks' => [
                        'finish' => route('pesanan.berhasil', ['kode' => $pesanan->kode_pesanan]),
                    ],
                ];

                $snap = Snap::createTransaction($params);

                if (empty($snap->redirect_url) || empty($snap->token)) {
                    throw new \RuntimeException('Midtrans tidak mengembalikan URL atau token pembayaran.');
                }

                session()->forget('keranjang');
                session()->put('pesanan_terakhir', $pesanan->id_pesanan);
                session()->save();

                return redirect()->away($snap->redirect_url);
            }

            session()->forget('keranjang');
            session()->put('pesanan_terakhir', $pesanan->id_pesanan);
            session()->save();

            return redirect()->route('pesanan.berhasil', ['kode' => $pesanan->kode_pesanan])
                ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran Cash kepada petugas.');
        } catch (\Throwable $e) {
            Log::error('Gagal membuat pesanan atau transaksi Midtrans.', [
                'message' => $e->getMessage(),
                'order_id' => $pesanan instanceof Pesanan ? $pesanan->kode_pesanan : null,
                'metode_pembayaran' => $validated['metode_pembayaran'],
            ]);

            if ($pesanan instanceof Pesanan && $pesanan->exists && $isQris) {
                try {
                    DB::transaction(function () use ($pesanan) {
                        $lockedPesanan = Pesanan::where('id_pesanan', $pesanan->id_pesanan)
                            ->lockForUpdate()
                            ->first();

                        if ($lockedPesanan && $lockedPesanan->status === 'Menunggu Pembayaran') {
                            $lockedPesanan->status = 'Pembayaran Gagal';
                            $lockedPesanan->save();
                        }
                    });
                } catch (\Throwable $statusError) {
                    Log::error('Gagal memperbarui status pesanan setelah transaksi Midtrans gagal.', [
                        'order_id' => $pesanan->kode_pesanan,
                        'message' => $statusError->getMessage(),
                    ]);
                }
            }

            return back()->withInput()
                ->with('error', 'Pesanan atau transaksi pembayaran gagal dibuat. Silakan coba lagi. Jika masalah berlanjut, periksa log Laravel di storage/logs/laravel.log.');
        }
    }

    public function midtransNotification(Request $request)
    {
        $payload = $request->all();
        $serverKey = config('services.midtrans.server_key');

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (
            !is_string($orderId) || $orderId === '' ||
            $statusCode === null ||
            !is_numeric($grossAmount) ||
            !is_string($signatureKey) || $signatureKey === '' ||
            !is_string($serverKey) || $serverKey === ''
        ) {
            return response()->json(['message' => 'Invalid notification payload.'], 400);
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Signature notifikasi Midtrans tidak valid.', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        // Verifikasi status pembayaran langsung ke API Midtrans.
        try {
            $this->aturMidtrans();

            $verifiedPayload = (array) Transaction::status($orderId);

            if (
                ($verifiedPayload['order_id'] ?? null) !== $orderId ||
                !is_numeric($verifiedPayload['gross_amount'] ?? null) ||
                !is_string($verifiedPayload['transaction_status'] ?? null)
            ) {
                return response()->json([
                    'message' => 'Invalid transaction data.',
                ], 422);
            }

            // Gunakan data resmi dari API Midtrans.
            $payload = $verifiedPayload;
            $grossAmount = $payload['gross_amount'];

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Unable to verify transaction status.',
            ], 503);
        }

        if (isset($payload['currency']) && strtoupper((string) $payload['currency']) !== 'IDR') {
            return response()->json(['message' => 'Unsupported currency.'], 422);
        }

        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? ''));
        $result = DB::transaction(function () use (
            $orderId,
            $grossAmount,
            $transactionStatus,
            $fraudStatus,
            $payload
        ) {
            $pesanan = Pesanan::where('kode_pesanan', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$pesanan || $pesanan->metode_pembayaran !== 'QRIS') {
                return ['status' => 404, 'message' => 'Order not found.'];
            }

            // Proses pembayaran khusus Paket Outing.
            $reservasiOuting = $pesanan->reservasiOuting()
                ->lockForUpdate()
                ->first();

            if ($reservasiOuting) {
                return $this->prosesPembayaranOuting(
                    $pesanan,
                    $reservasiOuting,
                    $grossAmount,
                    $transactionStatus,
                    $fraudStatus,
                    $payload
                );
            }

            $notifiedAmount = (int) round((float) $grossAmount * 100);
            $orderAmount = (int) round((float) $pesanan->total_harga * 100);

            if ($notifiedAmount !== $orderAmount) {
                Log::warning('Nominal notifikasi Midtrans tidak sesuai dengan pesanan.', [
                    'kode_pesanan' => $orderId,
                    'gross_amount' => $grossAmount,
                    'total_pesanan' => $pesanan->total_harga,
                ]);

                return ['status' => 422, 'message' => 'Amount mismatch.'];
            }

            if (!in_array($transactionStatus, ['settlement', 'capture', 'pending', 'deny', 'cancel', 'expire'], true)) {
                Log::info('Status notifikasi Midtrans tidak memerlukan perubahan status pesanan.', [
                    'kode_pesanan' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);

                return ['status' => 200, 'message' => 'Notification acknowledged.'];
            }

            // Lindungi pesanan yang sedang atau sudah di-refund.
            if ($pesanan->isTerkunciRefund()) {
                Log::info('Notifikasi pembayaran diterima pada pesanan refund.', [
                    'kode_pesanan' => $orderId,
                    'status_refund' => $pesanan->status_refund,
                    'transaction_status' => $transactionStatus,
                ]);

                return [
                    'status' => 200,
                    'message' => 'Refund order acknowledged.',
                ];
            }

            $statusSebelumnya = $pesanan->status;
            $statusPembayaranBerhasil = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');
            
            if ($statusPembayaranBerhasil) {

                // Pesanan batal tidak dipulihkan otomatis.
                // Jika Midtrans menyatakan pembayaran berhasil,
                // perlu rekonsiliasi dan kemungkinan refund.
                if ($statusSebelumnya === 'Batal') {
                    Log::warning(
                        'Pembayaran berhasil diterima untuk pesanan berstatus Batal. Perlu rekonsiliasi manual.',
                        [
                            'kode_pesanan' => $pesanan->kode_pesanan,
                            'transaction_id' =>
                                $payload['transaction_id'] ?? null,
                        ]
                    );

                    return [
                        'status' => 200,
                        'message' => 'Notification acknowledged; reconciliation required.',
                    ];
                }

                // Pertahankan status operasional yang sudah selesai
                // atau dibatalkan. Jangan menimpa status tersebut.
                if (!in_array(
                    $statusSebelumnya,
                    ['Selesai', 'Batal'],
                    true
                )) {
                    $pesanan->status = 'Menunggu Pengambilan';
                }

                // Tentukan kanal asal transaksi.
                if (str_starts_with($pesanan->kode_pesanan, 'POSM-')) {
                    $kanal = 'POS_MENU';
                } elseif (str_starts_with($pesanan->kode_pesanan, 'POSO-')) {
                    $kanal = 'POS_OLEHOLEH';
                } elseif (str_starts_with($pesanan->kode_pesanan, 'POSH-')) {
                    $kanal = 'POS_HTM';
                } elseif (
                    $pesanan->details()
                        ->whereNotNull('id_tiket_wahana')
                        ->exists()
                ) {
                    $kanal = 'WEB_WAHANA';
                } else {
                    // Transaksi lama/jenis lain tidak dipaksakan
                    // masuk ke kategori tiket wahana.
                    $kanal = 'WEB_LAIN';
                }

                // Gunakan waktu settlement jika diberikan Midtrans.
                // Jika tidak tersedia, gunakan waktu notifikasi
                // diterima sebagai waktu pencatatan sementara.
                $waktuPembayaran = now('Asia/Jakarta');
                $keteranganWaktu = '';

                if (!empty($payload['settlement_time'])) {
                    try {
                        $waktuPembayaran = \Carbon\Carbon::parse(
                            $payload['settlement_time'],
                            'Asia/Jakarta'
                        );
                    } catch (\Throwable $e) {
                        $keteranganWaktu =
                            'Waktu settlement tidak valid; menggunakan waktu notifikasi. ';
                    }
                } else {
                    $keteranganWaktu =
                        'Waktu settlement tidak tersedia; menggunakan waktu notifikasi. ';
                }

                // Satu kode pesanan QRIS = satu penerimaan.
                // Kunci unik referensi mencegah duplikasi.
                TransaksiPembayaran::firstOrCreate(
                    [
                        'referensi' => 'QRIS-' . $pesanan->kode_pesanan,
                    ],
                    [
                        'id_pesanan' => $pesanan->id_pesanan,
                        'kanal' => $kanal,
                        'metode_pembayaran' => 'QRIS',
                        'jenis' => 'Penerimaan',
                        'jumlah' => (int) $pesanan->total_harga,
                        'dibayar_pada' => $waktuPembayaran,
                        'keterangan' =>
                            $keteranganWaktu .
                            'Pembayaran QRIS terkonfirmasi oleh Midtrans.',
                    ]
                );

                // Khusus POS HTM: tiket langsung digunakan
                // setelah pembayaran berhasil.
                if ($kanal === 'POS_HTM') {
                    $pesanan->status = 'Selesai';

                    foreach ($pesanan->details as $detail) {
                        $detail->update([
                            'qty_terpakai' => $detail->qty,
                            'status_item' => 'Selesai',
                        ]);
                    }
                }


                // Khusus QRIS POS Oleh-Oleh:
                // setelah pembayaran berhasil, proses stok otomatis.
                if (
                    $kanal === 'POS_OLEHOLEH' &&
                    $pesanan->status !== 'Batal'
                ) {
                    $stokBerhasil = $this->prosesStokQrisOlehOleh(
                        $pesanan
                    );

                    if (!$stokBerhasil) {
                        Log::warning(
                            'Pembayaran POS Oleh-Oleh sudah berhasil, tetapi stok perlu diperiksa Admin.',
                            [
                                'kode_pesanan' => $pesanan->kode_pesanan,
                                'id_pesanan' => $pesanan->id_pesanan,
                            ]
                        );
                    }
                }

                Log::info(
                    'Pembayaran QRIS berhasil dan penerimaan dicatat.',
                    [
                        'kode_pesanan' => $pesanan->kode_pesanan,
                        'kanal' => $kanal,
                        'transaction_id' =>
                            $payload['transaction_id'] ?? null,
                        'status_sebelumnya' => $statusSebelumnya,
                        'status_sekarang' => $pesanan->status,
                    ]
                );
            } elseif ($transactionStatus === 'pending') {
                if ($statusSebelumnya === 'Menunggu Pembayaran') {
                    $pesanan->status = 'Menunggu Pembayaran';
                }
            } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
                if ($statusSebelumnya === 'Menunggu Pembayaran') {
                    $pesanan->status = 'Pembayaran Gagal';
                }
            }

            if ($pesanan->isDirty('status')) {
                $pesanan->save();
            }

            return ['status' => 200, 'message' => 'Notification processed.'];
        });

        return response()->json(['message' => $result['message']], $result['status']);
    }

    private function prosesPembayaranOuting(
        Pesanan $pesanan,
        ReservasiOuting $reservasi,
        $grossAmount,
        string $transactionStatus,
        string $fraudStatus,
        array $payload
    ): array {

        $skema = $reservasi->skema_pembayaran;

        if (!in_array($skema, ['DP', 'Lunas'], true)) {
            return [
                'status' => 422,
                'message' => 'Invalid Outing payment scheme.',
            ];
        }

        $nominalBayar = $skema === 'DP'
            ? (int) $reservasi->dp_ditetapkan
            : (int) $reservasi->total_estimasi;

        $nominalMidtrans = (int) round(
            (float) $grossAmount * 100
        );

        if (
            $nominalBayar <= 0 ||
            $nominalMidtrans !== $nominalBayar * 100
        ) {
            return [
                'status' => 422,
                'message' => 'Outing payment amount mismatch.',
            ];
        }

        $berhasil = $transactionStatus === 'settlement'
            || (
                $transactionStatus === 'capture'
                && $fraudStatus === 'accept'
            );

        if ($pesanan->isTerkunciRefund()) {
        Log::info(
            'Notifikasi Midtrans diterima pada reservasi Outing refund.',
            [
                'kode_pesanan' => $pesanan->kode_pesanan,
                'status_refund' => $pesanan->status_refund,
                'transaction_status' => $transactionStatus,
            ]
        );

        return [
            'status' => 200,
            'message' => 'Outing refund order acknowledged.',
        ];
    }

    if ($berhasil) {

        $waktuPembayaran = now('Asia/Jakarta');

            if (!empty($payload['settlement_time'])) {
                try {
                    $waktuPembayaran = \Carbon\Carbon::parse(
                        $payload['settlement_time'],
                        'Asia/Jakarta'
                    );
                } catch (\Throwable $e) {
                    // Gunakan waktu pencatatan server.
                }
            }

            TransaksiPembayaran::firstOrCreate(
                [
                    'referensi' =>
                        'QRIS-' . $pesanan->kode_pesanan,
                ],
                [
                    'id_pesanan' => $pesanan->id_pesanan,

                    'kanal' => 'OUTING_CLASS',

                    'metode_pembayaran' => 'QRIS',

                    'jenis' => 'Penerimaan',

                    'jumlah' => $nominalBayar,

                    'dibayar_pada' => $waktuPembayaran,

                    'keterangan' =>
                        'Pembayaran ' . $skema
                        . ' Paket Outing melalui Midtrans.',
                ]
            );

            // Pembayaran terlambat pada reservasi batal
            // tetap dicatat untuk rekonsiliasi/refund.
            if (
                $reservasi->isReservasiDibatalkan()
                || $pesanan->status === 'Batal'
            ) {
                Log::warning(
                    'Pembayaran diterima pada reservasi Outing batal.',
                    [
                        'id_reservasi' =>
                            $reservasi->id_reservasi,
                    ]
                );

                return [
                    'status' => 200,
                    'message' => 'Reconciliation required.',
                ];
            }

            if ($reservasi->isBelumTerjadwal()) {

            $reservasi->update([
                'status_reservasi' =>
                    ReservasiOuting::STATUS_BELUM_TERJADWAL,

                'dikonfirmasi_pada' => null,
            ]);
        }

            if ($pesanan->status !== 'Selesai') {

                $pesanan->status =
                    $reservasi->sisa_pembayaran === 0
                        ? 'Lunas'
                        : 'Menunggu Pembayaran';

                $pesanan->save();
            }

        } elseif (in_array(
            $transactionStatus,
            ['deny', 'cancel', 'expire', 'failure'],
            true
        )) {

            if (
                $reservasi->isBelumTerjadwal()
                && !$reservasi->isTerkunciRefund()
                && $pesanan->status !== 'Batal'
                && $reservasi->total_dibayar === 0
            ) {
                $reservasi->update([
                    'status_reservasi' =>
                        ReservasiOuting::STATUS_BELUM_TERJADWAL,
                ]);

                $pesanan->update([
                    'status' => 'Pembayaran Gagal',
                ]);
            }
        }

        return [
            'status' => 200,
            'message' => 'Outing notification processed.',
        ];
    }


    public function sinkronisasiPembayaranQris(Pesanan $pesanan): void
    {
        if ($pesanan->metode_pembayaran !== 'QRIS') {
            return;
        }

        $reservasi = $pesanan->reservasiOuting;
        if ($reservasi) {
            // Sinkronisasi hanya untuk skema pembayaran online.
            if (!in_array(
                $reservasi->skema_pembayaran,
                ['DP', 'Lunas'],
                true
            )) {
                return;
            }

            // Reservasi batal dan refund tidak dipulihkan otomatis.
            if (
                $reservasi->isReservasiDibatalkan()
                || $reservasi->isTerkunciRefund()
                || $pesanan->status === 'Batal'
            ) {
                return;
            }

            // Nominal pembayaran awal yang seharusnya diterima.
            $nominalAwal =
                $reservasi->skema_pembayaran === 'DP'
                    ? (int) $reservasi->dp_ditetapkan
                    : (int) $reservasi->total_estimasi;

            // Periksa apakah pembayaran awal sudah tercatat.
            $pembayaranAwalTercatat =
                TransaksiPembayaran::query()
                    ->where(
                        'id_pesanan',
                        $pesanan->id_pesanan
                    )
                    ->where('kanal', 'OUTING_CLASS')
                    ->where('jenis', 'Penerimaan')
                    ->where(
                        'referensi',
                        'QRIS-' . $pesanan->kode_pesanan
                    )
                    ->where('jumlah', $nominalAwal)
                    ->exists();

            if ($pembayaranAwalTercatat) {
                return;
            }

        } elseif (
            $pesanan->status !== 'Menunggu Pembayaran'
        ) {
            return;
        }
        try {
            $this->aturMidtrans();

            $response = Transaction::status(
                $pesanan->kode_pesanan
            );

            $payload = (array) $response;

            if (
                ($payload['order_id'] ?? null) !== $pesanan->kode_pesanan ||
                !isset($payload['gross_amount'], $payload['status_code']) ||
                !is_numeric($payload['gross_amount'])
            ) {
                return;
            }

            $serverKey = config('services.midtrans.server_key');

            if (!$serverKey) {
                return;
            }

            // Data diperoleh langsung dari API Midtrans
            // melalui server Laravel, bukan dari browser.
            $payload['signature_key'] = hash(
                'sha512',
                $payload['order_id'] .
                $payload['status_code'] .
                $payload['gross_amount'] .
                $serverKey
            );

            // Gunakan proses pembayaran yang sudah tersedia
            // agar pencatatan penerimaan tidak dibuat ulang.
            $this->midtransNotification(
                Request::create(
                    '/',
                    'POST',
                    $payload
                )
            );

        } catch (\Throwable $e) {
            Log::warning(
                'Sinkronisasi pembayaran QRIS belum berhasil.',
                [
                    'kode_pesanan' => $pesanan->kode_pesanan,
                    'message' => $e->getMessage(),
                ]
            );
        }
    }

    public function berhasil($kode)
    {
        $pesanan = Pesanan::with([
            'details.menu',
            'details.tiketWahana',
            'details.olehOleh',
            'details.paketBundling',
        ])
            ->whereDoesntHave('reservasiOuting')
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        // Sinkronisasi pembayaran QRIS ke Midtrans.
        $this->sinkronisasiPembayaranQris($pesanan);

        // Ambil kembali data terbaru dari database.
        $pesanan->refresh();

        return view(
            'public.pesanan.berhasil',
            compact('pesanan')
        );
    }

    /**
     * Memproses stok POS Oleh-Oleh setelah pembayaran QRIS berhasil.
     *
     * Method ini harus dipanggil dari dalam DB::transaction()
     * ketika baris pesanan sudah dikunci dengan lockForUpdate().
     */
    private function prosesStokQrisOlehOleh(Pesanan $pesanan): bool
    {
        // Hanya untuk transaksi QRIS Kasir Oleh-Oleh.
        if (
            !str_starts_with($pesanan->kode_pesanan, 'POSO-') ||
            $pesanan->metode_pembayaran !== 'QRIS'
        ) {
            return false;
        }

        // Sudah selesai berarti stok tidak boleh dipotong ulang.
        if ($pesanan->status === 'Selesai') {
            return true;
        }

        $details = DetailPesanan::query()
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->whereNotNull('id_oleh_oleh')
            ->orderBy('id_oleh_oleh')
            ->lockForUpdate()
            ->get();

        if ($details->isEmpty()) {
            Log::warning('QRIS POS Oleh-Oleh tidak memiliki detail produk.', [
                'kode_pesanan' => $pesanan->kode_pesanan,
            ]);

            return false;
        }

        // Pastikan detail belum pernah diproses.
        // Hindari pemotongan stok sebagian atau berulang.
        if ($details->contains(
            fn ($detail) => $detail->status_item === 'Selesai'
        )) {
            Log::warning('Status detail POS Oleh-Oleh tidak konsisten.', [
                'kode_pesanan' => $pesanan->kode_pesanan,
            ]);

            return false;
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

        // Periksa semua stok sebelum melakukan pengurangan.
        foreach ($jumlahPerProduk as $id => $qty) {
            $produk = $produks->get($id);

            if (
                !$produk ||
                $qty < 1 ||
                (int) $produk->stok < $qty
            ) {
                Log::warning(
                    'Pembayaran POS Oleh-Oleh berhasil tetapi stok tidak mencukupi.',
                    [
                        'kode_pesanan' => $pesanan->kode_pesanan,
                        'id_oleh_oleh' => $id,
                        'jumlah_dibeli' => $qty,
                        'stok_tersedia' => $produk?->stok,
                    ]
                );

                return false;
            }
        }

        // Kurangi stok masing-masing produk.
        foreach ($jumlahPerProduk as $id => $qty) {
            $produk = $produks->get($id);

            $stokBaru = (int) $produk->stok - $qty;

            $produk->stok = $stokBaru;
            $produk->status = $stokBaru > 0
                ? 'Tersedia'
                : 'Tidak Tersedia';

            $produk->save();
        }

        // Semua detail ditandai selesai.
        foreach ($details as $detail) {
            $detail->status_item = 'Selesai';
            $detail->save();
        }

        // Status pesanan baru selesai setelah stok diproses.
        $pesanan->status = 'Selesai';

        return true;
    }


    private function aturMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = $this->midtransIsProduction();
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    private function midtransIsProduction(): bool
    {
        return filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
    }
    
    private function bersihkanPaketOutingDariKeranjang(): array
    {
        $cart = session()->get('keranjang', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        foreach ($cart as $key => $item) {
            if (!is_array($item)) {
                unset($cart[$key]);
                continue;
            }

            // Paket Outing tetap melalui formulir reservasi khusus.
            if (($item['type'] ?? null) === 'bundling') {
                unset($cart[$key]);
                continue;
            }

            $type = $item['type'] ?? null;
            $id = (int) ($item['id'] ?? 0);

            if (
                !in_array($type, ['menu', 'wahana', 'oleh_oleh'], true) ||
                $id < 1
            ) {
                continue;
            }

            // Ambil harga terbaru dari database.
            $product = $this->ambilProduk($type, $id);

            // Produk yang tidak tersedia tidak diubah.
            // Validasi checkout tetap akan menolaknya.
            if (!$product) {
                continue;
            }

            $hargaTerbaru = $this->ambilHarga($type, $product);

            if ($hargaTerbaru === null || $hargaTerbaru < 0) {
                continue;
            }

            $qty = max(1, min(99, (int) ($item['qty'] ?? 1)));

            $cart[$key]['harga'] = $hargaTerbaru;
            $cart[$key]['qty'] = $qty;
            $cart[$key]['nama'] = $this->ambilNama($type, $product);
            $cart[$key]['gambar'] = $this->ambilGambar($product);
            $cart[$key]['subtotal'] = $hargaTerbaru * $qty;
        }

        session()->put('keranjang', $cart);
        session()->save();

        return $cart;
    }   

    private function keranjangValid(array $cart): bool
    {
        foreach ($cart as $item) {
            if (
                !is_array($item) ||
                !isset($item['type'], $item['id'], $item['harga'], $item['qty']) ||
                !in_array($item['type'], ['menu', 'wahana', 'oleh_oleh'], true) ||
                !is_numeric($item['id']) ||
                (int) $item['id'] < 1 ||
                !is_numeric($item['harga']) ||
                (int) $item['harga'] < 0 ||
                !is_numeric($item['qty']) ||
                (int) $item['qty'] < 1 ||
                (int) $item['qty'] > 99
            ) {
                return false;
            }

            $product = $this->ambilProduk(
                $item['type'],
                (int) $item['id']
            );

            if (!$product) {
                return false;
            }

            $hargaTerbaru = $this->ambilHarga(
                $item['type'],
                $product
            );

            if (
                $hargaTerbaru === null ||
                $hargaTerbaru !== (int) $item['harga']
            ) {
                return false;
            }
        }

        return true;
    }

    private function ambilProduk($type, $id)
    {
        switch ($type) {
            case 'menu':
                return Menu::where('status', 'Tersedia')
                    ->find($id);

            case 'wahana':
                return TiketWahana::where('status', 'Tersedia')
                    ->find($id);

            case 'oleh_oleh':
                return OlehOleh::where('status', 'Tersedia')
                    ->find($id);

            case 'bundling':
                return PaketBundling::where('status', 'Tersedia')
                    ->find($id);

            default:
                return null;
        }
    }

    private function ambilNama($type, $product): string
    {
        $kolomNama = match ($type) {
            'menu' => ['nama_menu', 'nama'],
            'wahana' => ['nama_wahana', 'nama_tiket', 'nama'],
            'oleh_oleh' => ['nama', 'nama_oleh_oleh', 'nama_produk'],
            'bundling' => ['nama_paket', 'nama_paket_bundling', 'nama'],
            default => [],
        };

        foreach ($kolomNama as $kolom) {
            $nama = $product->getAttribute($kolom);

            if (is_string($nama) && trim($nama) !== '') {
                return trim($nama);
            }
        }

        return match ($type) {
            'menu' => 'Menu',
            'wahana' => 'Tiket Wahana',
            'oleh_oleh' => 'Oleh-Oleh',
            'bundling' => 'Paket Outing',
            default => 'Produk',
        };
    }

    private function ambilHarga($type, $product): ?int
    {
        $kolomHarga = match ($type) {
            'menu' => ['harga', 'harga_menu'],
            'wahana' => ['harga', 'harga_tiket', 'harga_wahana'],
            'oleh_oleh' => ['harga', 'harga_produk', 'harga_oleh_oleh'],
            'bundling' => ['harga', 'harga_paket', 'harga_bundling'],
            default => ['harga'],
        };

        foreach ($kolomHarga as $kolom) {
            $harga = $product->getAttribute($kolom);

            if ($harga !== null && is_numeric($harga)) {
                $harga = (int) $harga;

                if ($harga >= 0) {
                    return $harga;
                }
            }
        }

        return null;
    }

    private function ambilGambar($product)
    {
        $kolomGambar = [
            'gambar',
            'foto',
            'foto_wahana',
            'gambar_wahana',
            'gambar_url',
        ];

        foreach ($kolomGambar as $kolom) {

            $gambar = $product->getAttribute($kolom);

            if (!is_string($gambar) || trim($gambar) === '') {
                continue;
            }

            $path = trim(str_replace('\\', '/', $gambar));

            if (filter_var($path, FILTER_VALIDATE_URL)) {

                $urlPath = parse_url($path, PHP_URL_PATH);

                if (is_string($urlPath) && str_contains($urlPath, '/storage/')) {

                    $path = substr(
                        $urlPath,
                        strpos($urlPath, '/storage/') + strlen('/storage/')
                    );

                } else {

                    return $path;

                }
            }

            $path = ltrim($path, '/');

            while (
                str_starts_with($path, 'public/') ||
                str_starts_with($path, 'storage/')
            ) {
                if (str_starts_with($path, 'public/')) {
                    $path = substr($path, 7);
                } else {
                    $path = substr($path, 8);
                }
            }

            if ($path === '') {
                continue;
            }

            if (file_exists(public_path('storage/' . $path))) {
                return asset('storage/' . $path);
            }

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                return asset('storage/' . $path);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }

    private function hitungTotal(array $cart): int
    {
        $total = 0;

        foreach ($cart as $item) {
            $harga = (int) ($item['harga'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);
            $total += $harga * $qty;
        }

        return $total;
    }

    private function buatKodePesanan(): string
    {
        do {
            $kode = 'NG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    private function normalisasiNomorWa($nomor): string
    {
        $nomor = preg_replace('/[^0-9+]/', '', (string) $nomor);

        if (str_starts_with($nomor, '08')) {
            $nomor = '62' . substr($nomor, 1);
        }

        if (str_starts_with($nomor, '+62')) {
            $nomor = '62' . substr($nomor, 3);
        }

        return $nomor;
    }
}
