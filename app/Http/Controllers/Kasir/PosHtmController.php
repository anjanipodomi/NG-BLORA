<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\TiketWahana;
use App\Models\Pesanan;
use App\Models\TransaksiPembayaran;
use App\Services\PendapatanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PosHtmController extends Controller
{
    private function outlet()
    {
        $kasir = auth('admin')->user();
        abort_unless($kasir && $kasir->role === 'kasir_wahana', 403);
        $outlet = $kasir->outlet()->where('status', 'Aktif')->first();
        abort_unless($outlet && TiketWahana::where('id_outlet', $outlet->id_outlet)->where('kategori', 'HTM')->exists(), 403);
        return $outlet;
    }

    private function tiket()
    {
        return TiketWahana::query()->where('id_outlet', $this->outlet()->id_outlet)->where('kategori', 'HTM')->tersedia();
    }

    private function cartKey(): string
    {
        return 'kasir_htm_cart.' . auth('admin')->id() . '.' . $this->outlet()->id_outlet;
    }

    private function getCart(): array
    {
        return session()->get($this->cartKey(), []);
    }

    private function pesanan()
    {
        $this->outlet();
        return Pesanan::query()->where('kode_pesanan', 'like', 'POSH-%')->where('id_user', auth('admin')->id());
    }

    
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $tikets = $this->tiket()
            ->when(
                $search !== '',
                fn ($q) => $q->where(
                    'nama_wahana',
                    'like',
                    "%{$search}%"
                )
            )
            ->orderBy('nama_wahana')
            ->get();

        $cart = $this->getCart();

        // Sinkronisasi harga dan nama tiket dari database.
        foreach ($cart as $id => &$item) {
            $tiket = $this->tiket()->find($id);

            if ($tiket) {
                $item['harga'] = (int) $tiket->harga;
                $item['nama'] = $tiket->nama_wahana;
            }
        }

        unset($item);

        // Simpan harga terbaru ke session.
        session()->put($this->cartKey(), $cart);
        session()->save();

        $total = collect($cart)->sum(
            fn ($item) => (int) $item['harga'] * (int) $item['qty']
        );

        return view(
            'kasir.pos-htm.index',
            compact('tikets', 'cart', 'total', 'search') + [
                'kasir' => auth('admin')->user(),
                'outlet' => $this->outlet(),
            ]
        );
    }


    public function tambah(Request $request)
    {
        $data = $request->validate(['id_tiket_wahana' => 'required|integer', 'qty' => 'required|integer|min:1|max:99']);
        $tiket = $this->tiket()->findOrFail($data['id_tiket_wahana']);
        $cart = $this->getCart();
        $id = $tiket->id_tiket_wahana;
        $qty = ($cart[$id]['qty'] ?? 0) + $data['qty'];
        if ($qty > 99) return back()->with('error', 'Maksimal 99 tiket per jenis.');
        $cart[$id] = ['id_tiket_wahana' => $id, 'nama' => $tiket->nama_wahana, 'harga' => (int) $tiket->harga, 'qty' => $qty];
        session()->put($this->cartKey(), $cart);
        return redirect()->route('kasir.htm.pos');
    }

    public function update(Request $request)
    {
        $data = $request->validate(['id_tiket_wahana' => 'required|integer', 'qty' => 'required|integer|min:1|max:99']);
        $cart = $this->getCart();
        $id = $data['id_tiket_wahana'];
        abort_unless(isset($cart[$id]), 404);
        $tiket = $this->tiket()->findOrFail($id);
        $cart[$id]['qty'] = (int) $data['qty'];
        $cart[$id]['harga'] = (int) $tiket->harga;
        session()->put($this->cartKey(), $cart);
        return redirect()->route('kasir.htm.pos');
    }

    public function hapus(Request $request)
    {
        $data = $request->validate(['id_tiket_wahana' => 'required|integer']);
        $cart = $this->getCart();
        unset($cart[$data['id_tiket_wahana']]);
        session()->put($this->cartKey(), $cart);
        return redirect()->route('kasir.htm.pos');
    }

    public function kosongkan()
    {
        session()->forget($this->cartKey());
        return redirect()->route('kasir.htm.pos');
    }

    private function midtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function bayar(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'nullable|string|max:255',
            'jumlah_tiket' => 'required|array',
            'jumlah_tiket.*' => 'required|integer|min:1|max:99',
            'metode_pembayaran' => 'required|in:Cash,QRIS',
            'uang_diterima' => ['nullable', 'required_if:metode_pembayaran,Cash', 'regex:/^\d+(?:\.\d{3})*$/', 'max:15'],
        ]);
        $cart = $this->getCart();
        if (!$cart) return back()->with('error', 'Keranjang masih kosong.');
        if (array_diff_key($cart, $data['jumlah_tiket']) || array_diff_key($data['jumlah_tiket'], $cart)) {
            return back()->with('error', 'Isi keranjang berubah. Silakan periksa kembali.');
        }
        foreach ($cart as $id => &$item) {
            $item['qty'] = (int) $data['jumlah_tiket'][$id];
        }
        unset($item);
        $cash = $data['metode_pembayaran'] === 'Cash';
        $uang = (int) str_replace('.', '', $data['uang_diterima'] ?? '0');
        if (!$cash && (!config('services.midtrans.server_key') || !config('services.midtrans.client_key'))) return back()->with('error', 'Konfigurasi Midtrans belum lengkap.');
        $nama = trim($data['nama_pelanggan'] ?? '') ?: 'Pengunjung Langsung';
        $pesanan = null;
        try {
            $pesanan = DB::transaction(function () use ($cart, $cash, $uang, $nama) {
                $items = [];
                $total = 0;
                foreach ($cart as $item) {
                    $tiket = $this->tiket()->lockForUpdate()->find($item['id_tiket_wahana']);
                    $qty = (int) $item['qty'];
                    if (!$tiket || $qty < 1 || $qty > 99 || $tiket->harga <= 0) throw new \DomainException('Tiket atau jumlah tidak valid.');
                    $subtotal = $qty * $tiket->harga;
                    $items[] = ['id_tiket_wahana' => $tiket->id_tiket_wahana, 'qty' => $qty, 'harga' => $tiket->harga, 'subtotal' => $subtotal, 'tanggal_kunjungan' => now('Asia/Jakarta')->toDateString(), 'qty_terpakai' => 0, 'qty_refund' => 0, 'status_item' => 'Menunggu'];
                    $total += $subtotal;
                }
                if ($cash && $uang < $total) throw new \DomainException('Uang diterima kurang dari total.');
                $p = Pesanan::create(['id_user' => auth('admin')->id(), 'kode_pesanan' => 'POSH-' . now('Asia/Jakarta')->format('YmdHis') . '-' . strtoupper(Str::random(8)), 'nama_pelanggan' => $nama, 'no_wa' => '-', 'metode_pembayaran' => $cash ? 'Cash' : 'QRIS', 'total_harga' => $total, 'status' => 'Menunggu Pembayaran']);
                $p->details()->createMany($items);
                if ($cash) $this->lunaskan($p, now('Asia/Jakarta'));
                return $p;
            });
            session()->forget($this->cartKey());
            if ($cash) return redirect()->route('kasir.htm.pos.hasil', ['kode' => $pesanan->kode_pesanan])->with('cash_receipt', ['kode_pesanan' => $pesanan->kode_pesanan, 'uang_diterima' => $uang, 'kembalian' => $uang - $pesanan->total_harga]);
            $this->midtrans();
            $snap = Snap::createTransaction([
                'transaction_details' => ['order_id' => $pesanan->kode_pesanan, 'gross_amount' => (int) $pesanan->total_harga],
                'item_details' => $pesanan->details()->with('tiketWahana')->get()->map(fn ($d) => ['id' => (string) $d->id_tiket_wahana, 'price' => (int) $d->harga, 'quantity' => (int) $d->qty, 'name' => mb_substr($d->tiketWahana?->nama_wahana ?? 'HTM', 0, 50)])->all(),
                'customer_details' => ['first_name' => $nama],
                'enabled_payments' => ['other_qris'],
                'callbacks' => ['finish' => route('kasir.htm.pos.hasil', ['kode' => $pesanan->kode_pesanan])],
            ]);
            if (empty($snap->redirect_url)) throw new \RuntimeException('URL pembayaran tidak tersedia.');
            return redirect()->away($snap->redirect_url);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            if ($pesanan) return redirect()->route('kasir.htm.pos.hasil', ['kode' => $pesanan->kode_pesanan])->with('error', 'Periksa status transaksi sebelum membuat pembayaran baru.');
            return back()->withInput()->with('error', 'Transaksi gagal dibuat.');
        }
    }

    // Dipanggil dalam transaksi database dengan pesanan terkunci atau baru dibuat.
    private function lunaskan(Pesanan $p, $waktu): void
    {
        if (!in_array($p->status, ['Menunggu Pembayaran', 'Pembayaran Gagal'], true)) return;
        $p->update(['status' => 'Selesai']);
        foreach ($p->details as $detail) $detail->update(['qty_terpakai' => $detail->qty, 'status_item' => 'Selesai']);
        TransaksiPembayaran::firstOrCreate(['referensi' => ($p->metode_pembayaran === 'Cash' ? 'CASH-' : 'QRIS-') . $p->kode_pesanan], ['id_pesanan' => $p->id_pesanan, 'kanal' => 'POS_HTM', 'metode_pembayaran' => $p->metode_pembayaran, 'jenis' => 'Penerimaan', 'jumlah' => $p->total_harga, 'dibayar_pada' => $waktu, 'keterangan' => 'Penjualan langsung POS HTM']);
    }

    private function sinkron(Pesanan $p): void
    {
        if ($p->metode_pembayaran !== 'QRIS' || !in_array($p->status, ['Menunggu Pembayaran', 'Pembayaran Gagal'], true)) return;
        $this->midtrans();
        $r = Transaction::status($p->kode_pesanan);
        if (($r->order_id ?? '') !== $p->kode_pesanan || !is_numeric($r->gross_amount ?? null) || (int) round((float) $r->gross_amount * 100) !== $p->total_harga * 100 || strtoupper($r->currency ?? 'IDR') !== 'IDR') throw new \RuntimeException('Data Midtrans tidak sesuai.');
        $status = strtolower($r->transaction_status ?? '');
        DB::transaction(function () use ($p, $r, $status) {
            $locked = $this->pesanan()->whereKey($p->getKey())->lockForUpdate()->firstOrFail();
            if ($status === 'settlement' || ($status === 'capture' && strtolower($r->fraud_status ?? '') === 'accept')) {
                $waktu = !empty($r->settlement_time) ? \Carbon\Carbon::parse($r->settlement_time, 'Asia/Jakarta')->setTimezone('Asia/Jakarta') : now('Asia/Jakarta');
                $this->lunaskan($locked, $waktu);
            } elseif (in_array($status, ['deny', 'cancel', 'expire', 'failure'], true) && $locked->status === 'Menunggu Pembayaran') {
                $locked->update(['status' => 'Pembayaran Gagal']);
            }
        });
    }

    public function cekPembayaran(string $kode)
    {
        $p = $this->pesanan()->where('kode_pesanan', $kode)->firstOrFail();
        try { $this->sinkron($p); } catch (\Throwable $e) { report($e); return back()->with('error', 'Status pembayaran belum dapat dikonfirmasi.'); }
        return back()->with('success', 'Status pembayaran: ' . $p->fresh()->status);
    }

    public function hasil(string $kode)
    {
        $pesanan = $this->pesanan()->where('kode_pesanan', $kode)->firstOrFail();
        try { $this->sinkron($pesanan); } catch (\Throwable $e) { report($e); }
        $pesanan->refresh()->load('details.tiketWahana');
        return view('kasir.pos-htm.hasil', compact('pesanan'));
    }

    public function riwayat(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');
        $allowedStatuses = ['Berhasil', 'Gagal'];
        $pesanans = $this->pesanan()->with('details.tiketWahana')->when($search !== '', fn ($q) => $q->where(fn ($s) => $s->where('kode_pesanan', 'like', "%{$search}%")->orWhere('nama_pelanggan', 'like', "%{$search}%")))
        ->when($status === 'Berhasil', function ($q) {
            $q->where('status', 'Selesai');
        })
        ->when($status === 'Gagal', function ($q) {
            $q->whereIn('status', ['Pembayaran Gagal', 'Batal']);
        })
        ->latest('created_at')
        ->paginate(10)
        ->withQueryString();
        $ledger = PendapatanService::query('hari_ini', 'POS_HTM')->whereIn('id_pesanan', $this->pesanan()->select('id_pesanan'));
        $totalCashHariIni = (int) (clone $ledger)->where('jenis', 'Penerimaan')->where('metode_pembayaran', 'Cash')->sum('jumlah');
        $totalQrisHariIni = (int) (clone $ledger)->where('jenis', 'Penerimaan')->where('metode_pembayaran', 'QRIS')->sum('jumlah');
        $totalPendapatanHariIni = $totalCashHariIni + $totalQrisHariIni - (int) (clone $ledger)->where('jenis', 'Refund')->sum('jumlah');
        return view('kasir.pos-htm.riwayat', compact('pesanans', 'search', 'status', 'allowedStatuses', 'totalCashHariIni', 'totalQrisHariIni', 'totalPendapatanHariIni') + ['kasir' => auth('admin')->user(), 'tanggalPendapatan' => now('Asia/Jakarta')->format('d/m/Y')]);
    }

    public function karcis(string $kode)
    {
        $pesanan = $this->pesanan()->with('details.tiketWahana')->where('kode_pesanan', $kode)->firstOrFail();
        abort_unless($pesanan->status === 'Selesai' && $pesanan->transaksiPembayarans()->where('kanal', 'POS_HTM')->where('jenis', 'Penerimaan')->where('jumlah', $pesanan->total_harga)->exists() && !$pesanan->transaksiPembayarans()->where('jenis', 'Refund')->exists(), 403);
        return view('kasir.pos-htm.karcis', compact('pesanan'));
    }
}
