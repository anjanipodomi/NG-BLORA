<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\DetailPesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
class PesananOutboundController extends Controller
{
    public function index(Request $request): View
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

        // Ambil pesanan yang memiliki Paket Bundling/Outbound.
        // Data langsung berasal dari checkout website public.
        $query = Pesanan::query()
            ->whereHas('details', function (Builder $q) {
                $q->whereNotNull('id_paket_bundling');
            })
            ->with([
                'details' => function ($q) {
                    $q->whereNotNull('id_paket_bundling')
                      ->with([
                          'paketBundling.menus',
                          'paketBundling.wahanas',
                      ]);
                },
            ]);

        // Hanya cari berdasarkan nama atau nomor WhatsApp.
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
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

        if ($status !== '') {
            $query->where('status', $status);
        }

        $pesanans = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id_pesanan')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.pos-outbound.index', [
            'pesanans' => $pesanans,
            'search' => $search,
            'status' => $status,
            'kasir' => Auth::guard('admin')->user(),
        ]);
    }

    public function gunakanPaket(int $idDetail): RedirectResponse
    {
        try {
            DB::transaction(function () use ($idDetail) {

                // Ambil referensi pesanan dari detail outbound.
                $referensi = DetailPesanan::query()
                    ->where('id_detail_pesanan', $idDetail)
                    ->whereNotNull('id_paket_bundling')
                    ->firstOrFail();

                // Kunci pesanan untuk mencegah proses bersamaan.
                $pesanan = Pesanan::query()
                    ->where('id_pesanan', $referensi->id_pesanan)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Harus sudah lunas sebelum dapat digunakan.
                if (!in_array(
                    $pesanan->status,
                    ['Menunggu Pengambilan', 'Lunas'],
                    true
                )) {
                    throw new \RuntimeException(
                        'Paket belum bisa digunakan. Pastikan pembayaran QRIS sudah berhasil.'
                    );
                }

                // Kunci detail paket.
                $detail = DetailPesanan::query()
                    ->where('id_detail_pesanan', $idDetail)
                    ->where('id_pesanan', $pesanan->id_pesanan)
                    ->whereNotNull('id_paket_bundling')
                    ->with('paketBundling.menus')
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $detail->status_wahana_bundling === 'Selesai'
                    || $detail->status_item === 'Selesai'
                ) {
                    throw new \RuntimeException(
                        'Paket ini sudah pernah dikonfirmasi digunakan.'
                    );
                }

                // Konfirmasi penggunaan bagian wahana/outbound.
                $detail->status_wahana_bundling = 'Selesai';

                // Jika paket mengandung menu, status menu
                // tetap dijaga agar tidak diselesaikan otomatis.
                $punyaMenu = $detail->paketBundling
                    && $detail->paketBundling->menus->isNotEmpty();

                if (
                    !$punyaMenu
                    || $detail->status_menu_bundling === 'Selesai'
                ) {
                    $detail->status_item = 'Selesai';
                }

                $detail->save();

                // Pesanan keseluruhan menjadi Selesai hanya
                // jika SEMUA item checkout telah selesai.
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
            });

            return redirect()
                ->route('kasir.wahana.outbound.index')
                ->with(
                    'success',
                    'Penggunaan Paket Outbound berhasil dikonfirmasi.'
                );

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Konfirmasi penggunaan gagal. Periksa log Laravel.'
            );
        }
    }


public function cekPembayaran(int $id): RedirectResponse
{
    $pesanan = Pesanan::query()
        ->where('id_pesanan', $id)
        ->where('metode_pembayaran', 'QRIS')
        ->whereHas('details', function (Builder $q) {
            $q->whereNotNull('id_paket_bundling');
        })
        ->firstOrFail();

    if ($pesanan->status !== 'Menunggu Pembayaran') {
        return back()->with(
            'success',
            'Status pesanan: ' . $pesanan->status
        );
    }

    try {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');

        Config::$isProduction = filter_var(
            config('services.midtrans.is_production', false),
            FILTER_VALIDATE_BOOLEAN
        );

        $response = Transaction::status(
            $pesanan->kode_pesanan
        );

        $orderCocok =
            (string) ($response->order_id ?? '')
            === (string) $pesanan->kode_pesanan;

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
            DB::transaction(function () use ($pesanan) {
                $locked = Pesanan::query()
                    ->where('id_pesanan', $pesanan->id_pesanan)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status === 'Menunggu Pembayaran') {
                    $locked->status = 'Menunggu Pengambilan';
                    $locked->save();
                }
            });

            return redirect()
                ->route('kasir.wahana.outbound.index')
                ->with(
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

                if ($locked->status === 'Menunggu Pembayaran') {
                    $locked->status = 'Pembayaran Gagal';
                    $locked->save();
                }
            });

            return back()->with(
                'error',
                'Pembayaran QRIS gagal atau kedaluwarsa.'
            );
        }

        return back()->with(
            'error',
            'Midtrans masih mencatat pembayaran sebagai ' .
            ($status ?: 'belum diketahui') . '.'
        );

    } catch (\Throwable $e) {
        Log::warning('Pemeriksaan QRIS Outbound gagal', [
            'id_pesanan' => $id,
            'message' => $e->getMessage(),
        ]);

        return back()->with(
            'error',
            'Gagal memeriksa pembayaran. Periksa log Laravel.'
        );
    }
}


}
