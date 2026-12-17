<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Public\EventController as PublicEventController;
use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\MenuController as PublicMenuController;
use App\Http\Controllers\Public\OlehOlehController as PublicOlehOlehController;
use App\Http\Controllers\Public\PaketBundlingController as PublicPaketBundlingController;
use App\Http\Controllers\Public\TiketWahanaController as PublicTiketWahanaController;
use App\Http\Controllers\Public\PesananController as PublicPesananController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OlehOlehController;
use App\Http\Controllers\Admin\PaketBundlingController;
use App\Http\Controllers\Admin\TiketWahanaController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\KasirOutletController;
use App\Http\Controllers\Admin\ReservasiOutingController;
use App\Http\Controllers\Admin\RefundRescheduleController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\MenuOrderController;
use App\Http\Controllers\Kasir\OlehOlehOrderController;
use App\Http\Controllers\Kasir\TiketWahanaController as KasirTiketWahanaController;
use App\Http\Controllers\Kasir\PosMenuController;
use App\Http\Controllers\Kasir\PosOlehOlehController;
use App\Http\Controllers\Kasir\PesananWahanaController;
use App\Http\Controllers\Kasir\PosHtmController;
use App\Http\Controllers\Kasir\PesananOutboundController;
use App\Http\Controllers\Kasir\RiwayatVerifikasiController;
use App\Http\Middleware\EnsureOutletAktif;

Route::name('public.')
    ->group(function () {

        Route::get(
            '/',
            [PublicHomeController::class, 'index']
        )->name('home');

        Route::get(
            '/menu',
            [PublicMenuController::class, 'index']
        )->name('menu.index');

        Route::get(
            '/menu/{id}',
            [PublicMenuController::class, 'show']
        )->whereNumber('id')->name('menu.show');

        Route::get(
            '/wahana',
            [PublicTiketWahanaController::class, 'index']
        )->name('tiket-wahana.index');

        Route::get(
            '/wahana/{id}',
            [PublicTiketWahanaController::class, 'show']
        )->whereNumber('id')->name('tiket-wahana.show');

        Route::get('/tiket-masuk/{id}', [\App\Http\Controllers\Public\TiketWahanaController::class, 'showHtm'])
            ->whereNumber('id')
            ->name('tiket-masuk.show');

        Route::get(
            '/oleh-oleh',
            [PublicOlehOlehController::class, 'index']
        )->name('oleholeh.index');

        Route::get(
            '/oleh-oleh/{id}',
            [PublicOlehOlehController::class, 'show']
        )->whereNumber('id')->name('oleholeh.show');

        Route::get(
            '/paket-bundling',
            [PublicPaketBundlingController::class, 'index']
        )->name('paketbundling.index');

        Route::get(
            '/paket-bundling/{id}',
            [PublicPaketBundlingController::class, 'show']
        )->whereNumber('id')->name('paketbundling.show');

        Route::get(
            '/paket-bundling/{id}/reservasi',
            [PublicPaketBundlingController::class, 'reservasi']
        )->whereNumber('id')->name('paketbundling.reservasi');

        Route::post(
            '/paket-bundling/{id}/reservasi',
            [PublicPaketBundlingController::class, 'storeReservasi']
        )->whereNumber('id')->name('paketbundling.reservasi.store');

        Route::get(
            '/paket-bundling/reservasi/berhasil',
            [PublicPaketBundlingController::class, 'reservasiBerhasil']
        )->name('paketbundling.reservasi.berhasil');

        Route::get(
            '/event',
            [PublicEventController::class, 'index']
        )->name('event.index');

        Route::get(
            '/event/{id}',
            [PublicEventController::class, 'show']
        )->whereNumber('id')->name('event.show');

    });

Route::controller(PublicPesananController::class)->group(function () {

    Route::get('/keranjang', 'keranjang')
        ->name('pesanan.keranjang');

    Route::post('/keranjang/tambah', 'tambah')
        ->name('pesanan.keranjang.tambah');

    Route::patch('/keranjang/update', 'update')
        ->name('pesanan.keranjang.update');

    Route::delete('/keranjang/{key}', 'hapus')
        ->name('pesanan.keranjang.hapus');

    Route::delete('/keranjang', 'kosongkan')
        ->name('pesanan.keranjang.kosongkan');

    Route::get('/pembayaran', 'checkout')
        ->name('pesanan.pembayaran');

    Route::get('/checkout', 'checkout')
        ->name('pesanan.checkout');

    Route::post('/checkout', 'store')
        ->name('pesanan.store');

    Route::post('/midtrans/notification', 'midtransNotification')
        ->withoutMiddleware([
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
        ])
        ->name('midtrans.notification');

    Route::get('/pesanan/{kode}/berhasil', 'berhasil')
        ->where('kode', '[A-Za-z0-9_-]+')
        ->name('pesanan.berhasil');
});

Route::controller(AuthController::class)->group(function () {

    Route::get(
        '/login',
        'login'
    )->name('login');

    Route::get(
        '/admin/login',
        'login'
    )->name('admin.login');

    Route::post(
        '/login',
        'authenticate'
    )
        ->middleware('throttle:30,1')
        ->name('login.process');

});

Route::middleware('auth:admin')->group(function () {

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    )->name('logout');

    Route::middleware('role:admin')->group(function () {

        Route::get(
            '/admin/dashboard',
            [AdminDashboardController::class, 'index']
        )->name('admin.dashboard');

        Route::prefix('admin/menu')
            ->name('admin.menu.')
            ->controller(MenuController::class)
            ->group(function () {

                Route::get(
                    '/',
                    'index'
                )->name('index');

                Route::get(
                    '/create',
                    'create'
                )->name('create');

                Route::post(
                    '/',
                    'store'
                )->name('store');

                Route::get(
                    '/{menu}',
                    'show'
                )->name('show');

                Route::get(
                    '/{menu}/edit',
                    'edit'
                )->name('edit');

                Route::put(
                    '/{menu}',
                    'update'
                )->name('update');

                Route::delete(
                    '/{menu}',
                    'destroy'
                )->name('destroy');

            });

        /*
    |--------------------------------------------------------------------------
    | CRUD OUTLET WAHANA
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin/outlet')
        ->name('admin.outlet.')
        ->controller(OutletController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->name('index');

            Route::get('/create', 'create')
                ->name('create');

            Route::post('/', 'store')
                ->name('store');

            Route::get('/{id}', 'show')
                ->whereNumber('id')
                ->name('show');

            Route::get('/{id}/edit', 'edit')
                ->whereNumber('id')
                ->name('edit');

            Route::put('/{id}', 'update')
                ->whereNumber('id')
                ->name('update');

            Route::delete('/{id}', 'destroy')
                ->whereNumber('id')
                ->name('destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | CRUD AKUN KASIR OUTLET
        |--------------------------------------------------------------------------
        */

        Route::prefix('admin/kasir-outlet')
            ->name('admin.kasir-outlet.')
            ->controller(KasirOutletController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('/create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('/{id}/edit', 'edit')
                    ->whereNumber('id')
                    ->name('edit');

                Route::put('/{id}', 'update')
                    ->whereNumber('id')
                    ->name('update');
            });

        Route::prefix('admin/tiket-wahana')
            ->name('admin.tiket-wahana.')
            ->controller(TiketWahanaController::class)
            ->group(function () {

                Route::get(
                    '/',
                    'index'
                )->name('index');

                Route::get(
                    '/create',
                    'create'
                )->name('create');

                Route::post(
                    '/',
                    'store'
                )->name('store');

                Route::get(
                    '/{id}/edit',
                    'edit'
                )->whereNumber('id')
                 ->name('edit');

                Route::put(
                    '/{id}',
                    'update'
                )->whereNumber('id')
                 ->name('update');

                Route::delete(
                    '/{id}',
                    'destroy'
                )->whereNumber('id')
                 ->name('destroy');

            });

        /*
        |--------------------------------------------------------------------------
        | REFUND / RESCHEDULE HTM DAN WAHANA
        |--------------------------------------------------------------------------
        */
        Route::prefix('admin/refund-reschedule')
        ->name('admin.refund-reschedule.')
        ->controller(RefundRescheduleController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->name('index');

            Route::get('/{id}', 'show')
                ->whereNumber('id')
                ->name('show');

            Route::post('/{id}/reschedule', 'reschedule')
                ->whereNumber('id')
                ->name('reschedule');

            Route::post('/{id}/refund/ajukan', 'ajukanRefund')
                ->whereNumber('id')
                ->name('refund.ajukan');

            Route::post('/{id}/refund/konfirmasi', 'konfirmasiRefund')
                ->whereNumber('id')
                ->name('refund.konfirmasi');

            Route::post('/{id}/refund/batalkan', 'batalkanRefund')
                ->whereNumber('id')
                ->name('refund.batalkan');

        });

        Route::prefix('admin/reservasi-outing')
        ->name('admin.reservasi-outing.')
        ->controller(ReservasiOutingController::class)
        ->group(function () {

            Route::get('/', 'index')
                ->name('index');

            Route::get('/{id}', 'show')
                ->whereNumber('id')
                ->name('show');

            Route::post('/{id}/konfirmasi-jadwal', 'konfirmasiJadwal')
                ->whereNumber('id')
                ->name('konfirmasi-jadwal');

            Route::post('/{id}/catatan', 'simpanCatatan')
                ->whereNumber('id')
                ->name('catatan');

            Route::post('/{id}/ubah-tanggal', 'ubahTanggal')
                ->whereNumber('id')
                ->name('ubah-tanggal');

            Route::post('/{id}/kedatangan', 'kedatangan')
                ->whereNumber('id')
                ->name('kedatangan');

            Route::post('/{id}/pelunasan', 'pelunasan')
                ->whereNumber('id')
                ->name('pelunasan');

            Route::post('/{id}/selesai', 'selesai')
                ->whereNumber('id')
                ->name('selesai');

            Route::post('/{id}/batal', 'batal')
                ->whereNumber('id')
                ->name('batal');

            Route::post('/{id}/refund/ajukan', 'ajukanRefund')
                ->whereNumber('id')
                ->name('refund.ajukan');

            Route::post('/{id}/refund/konfirmasi', 'konfirmasiRefund')
                ->whereNumber('id')
                ->name('refund.konfirmasi');

            Route::post('/{id}/refund/batalkan', 'batalkanRefund')
                ->whereNumber('id')
                ->name('refund.batalkan');

        });

        Route::prefix('admin/paketbundling')
            ->name('admin.paketbundling.')
            ->controller(PaketBundlingController::class)
            ->group(function () {

                Route::get(
                    '/',
                    'index'
                )->name('index');

                Route::get(
                    '/create',
                    'create'
                )->name('create');

                Route::post(
                    '/',
                    'store'
                )->name('store');

                Route::get(
                    '/{id}/edit',
                    'edit'
                )->whereNumber('id')
                 ->name('edit');

                Route::put(
                    '/{id}',
                    'update'
                )->whereNumber('id')
                 ->name('update');

                Route::delete(
                    '/{id}',
                    'destroy'
                )->whereNumber('id')
                 ->name('destroy');

            });

        Route::prefix('admin/event')
            ->name('admin.event.')
            ->controller(EventController::class)
            ->group(function () {

                Route::get(
                    '/',
                    'index'
                )->name('index');

                Route::get(
                    '/create',
                    'create'
                )->name('create');

                Route::post(
                    '/',
                    'store'
                )->name('store');

                Route::get(
                    '/{id}/edit',
                    'edit'
                )->whereNumber('id')
                 ->name('edit');

                Route::put(
                    '/{id}',
                    'update'
                )->whereNumber('id')
                 ->name('update');

                Route::delete(
                    '/{id}',
                    'destroy'
                )->whereNumber('id')
                 ->name('destroy');

            });

        Route::prefix('admin/oleholeh')
            ->name('admin.oleholeh.')
            ->controller(OlehOlehController::class)
            ->group(function () {

                Route::get(
                    '/',
                    'index'
                )->name('index');

                Route::get(
                    '/create',
                    'create'
                )->name('create');

                Route::post(
                    '/',
                    'store'
                )->name('store');

                Route::get(
                    '/{id}/edit',
                    'edit'
                )->whereNumber('id')
                 ->name('edit');

                Route::put(
                    '/{id}',
                    'update'
                )->whereNumber('id')
                 ->name('update');

                Route::delete(
                    '/{id}',
                    'destroy'
                )->whereNumber('id')
                 ->name('destroy');

            });

    });

    Route::middleware(
        'role:kasir_menu,kasir_wahana,kasir_oleholeh'
    )->group(function () {

        Route::get(
            '/kasir/dashboard',
            [KasirDashboardController::class, 'index']
        )->name('kasir.dashboard');

    });

    Route::middleware('role:kasir_menu')
        ->prefix('kasir-menu')
        ->name('kasir.menu.')
        ->group(function () {

        Route::get(
            '/home',
            [KasirDashboardController::class, 'index']
        )->name('dashboard');

        Route::get(
            '/pesanan-bundling',
            [MenuOrderController::class, 'bundling']
        )->name('bundling');

    

        // POS KASIR MENU
        Route::get('/pos', [PosMenuController::class, 'index'])
            ->name('pos');

        Route::post('/pos/tambah', [PosMenuController::class, 'tambah'])
            ->name('pos.tambah');
        
        Route::post('/pos/bayar', [PosMenuController::class, 'bayar'])
            ->name('pos.bayar');

        Route::patch('/pos/update', [PosMenuController::class, 'update'])
            ->name('pos.update');

        Route::delete('/pos/hapus', [PosMenuController::class, 'hapus'])
            ->name('pos.hapus');

        Route::delete('/pos/kosongkan', [PosMenuController::class, 'kosongkan'])
            ->name('pos.kosongkan');

        Route::get('/pos/riwayat', [PosMenuController::class, 'riwayat'])
            ->name('pos.riwayat');
        
        Route::post(
            '/pos/cek-pembayaran/{kode}',
            [PosMenuController::class, 'cekPembayaran']
        )->name('pos.cek-pembayaran');

        Route::get(
            '/pos/cash/{kode}',
            [PosMenuController::class, 'cash']
        )->name('pos.cash');

        Route::post(
            '/pos/cash/{kode}/konfirmasi',
            [PosMenuController::class, 'konfirmasiCash']
        )->name('pos.cash.konfirmasi');

        Route::get(
            '/pos/hasil/{kode}',
            [PosMenuController::class, 'hasil']
        )->name('pos.hasil');
    });

    // ==========================================
    // POS HTM - KHUSUS KASIR OUTLET HTM
    // ==========================================

    Route::middleware([
        'role:kasir_wahana',
        EnsureOutletAktif::class,
    ])
    ->prefix('kasir-wahana/pos-htm')
    ->name('kasir.htm.')
    ->group(function () {

        Route::get('/', [PosHtmController::class, 'index'])
            ->name('pos');

        Route::post('/tambah', [PosHtmController::class, 'tambah'])
            ->name('pos.tambah');

        Route::patch('/update', [PosHtmController::class, 'update'])
            ->name('pos.update');

        Route::delete('/hapus', [PosHtmController::class, 'hapus'])
            ->name('pos.hapus');

        Route::delete('/kosongkan', [PosHtmController::class, 'kosongkan'])
            ->name('pos.kosongkan');

        Route::post('/bayar', [PosHtmController::class, 'bayar'])
            ->name('pos.bayar');

        Route::get('/riwayat', [PosHtmController::class, 'riwayat'])
            ->name('pos.riwayat');

        Route::get('/hasil/{kode}', [PosHtmController::class, 'hasil'])
            ->name('pos.hasil');

        Route::post('/cek-pembayaran/{kode}', [
            PosHtmController::class,
            'cekPembayaran'
        ])->name('pos.cek-pembayaran');

        Route::get('/karcis/{kode}', [PosHtmController::class, 'karcis'])
            ->name('pos.karcis');

    });

    Route::middleware([
        'role:kasir_wahana',
        EnsureOutletAktif::class,
    ])
    ->prefix('kasir-wahana')
    ->name('kasir.wahana.')
    ->group(function () {

        Route::get(
            '/wahana',
            [PesananWahanaController::class, 'index']
        )->name('satuan.index');


        Route::post(
            '/wahana/{id}/cek-pembayaran',
            [PesananWahanaController::class, 'cekPembayaran']
        )->name('satuan.cek-pembayaran');

        Route::post(
            '/wahana/detail/{idDetail}/gunakan',
            [PesananWahanaController::class, 'gunakanTiket']
        )->name('satuan.gunakan');

        
        // ROUTE OUTBOUND LAMA DINONAKTIFKAN.
        // Pengelolaan Outbound akan dipindahkan ke Admin.

        Route::get('/outbound', function () {
            return redirect()
                ->route('kasir.wahana.satuan.index')
                ->with(
                    'error',
                    'Pengelolaan Paket Outbound telah dipindahkan dari kasir.'
                );
        })->name('outbound.index');

        Route::post('/outbound/detail/{idDetail}/gunakan', function () {
            return redirect()
                ->route('kasir.wahana.satuan.index')
                ->with(
                    'error',
                    'Konfirmasi Paket Outbound tidak dapat dilakukan melalui kasir.'
                );
        })->name('outbound.gunakan');

        Route::post('/outbound/{id}/cek-pembayaran', function () {
            return redirect()
                ->route('kasir.wahana.satuan.index')
                ->with(
                    'error',
                    'Pemeriksaan pembayaran Paket Outbound tidak tersedia di kasir.'
                );
        })->name('outbound.cek-pembayaran');

        Route::get(
            '/riwayat',
            [PesananWahanaController::class, 'riwayat']
        )->name('riwayat.index');

        Route::get(
            '/home',
            [KasirDashboardController::class, 'index']
        )->name('dashboard');

        Route::get('/pesanan', function () {
            return redirect()->route('kasir.wahana.satuan.index');
        })->name('orders');        

        Route::get('/pesanan/{id_pesanan}', function () {
            return redirect()->route('kasir.wahana.satuan.index');
        })->whereNumber('id_pesanan')
        ->name('orders.show');

        Route::post(
        '/pesanan/{id_pesanan}/verify',
        function () {
            return redirect()
                ->route('kasir.wahana.satuan.index')
                ->with(
                    'error',
                    'Verifikasi melalui halaman lama sudah dinonaktifkan. Gunakan halaman Pesanan Wahana Satuan.'
                );
        }
    )->whereNumber('id_pesanan')
    ->name('orders.verify');

    Route::get('/pesanan-bundling', function () {
        return redirect()
            ->route('kasir.wahana.satuan.index')
            ->with(
                'error',
                'Pengelolaan Paket Bundling/Outbound sekarang menjadi tanggung jawab Admin.'
            );
    })->name('bundling');

    });

    Route::middleware('role:kasir_oleholeh')
        ->prefix('kasir-oleholeh')
        ->name('kasir.oleholeh.')
        ->group(function () {

    Route::get('/pos', [PosOlehOlehController::class, 'index'])
    ->name('pos');

    Route::get(
        '/pos/riwayat',
        [PosOlehOlehController::class, 'riwayat']
    )->name('pos.riwayat');

    Route::get(
        '/pos/hasil/{kode}',
        [PosOlehOlehController::class, 'hasil']
    )->name('pos.hasil');

    Route::post(
        '/pos/cek-pembayaran/{kode}',
        [PosOlehOlehController::class, 'cekPembayaranQris']
    )->name('pos.cek-pembayaran');

    Route::post('/pos/tambah', [PosOlehOlehController::class, 'tambah'])
        ->name('pos.tambah');

    Route::patch('/pos/update', [PosOlehOlehController::class, 'update'])
        ->name('pos.update');

    Route::delete('/pos/hapus', [PosOlehOlehController::class, 'hapus'])
        ->name('pos.hapus');

    Route::delete('/pos/kosongkan', [PosOlehOlehController::class, 'kosongkan'])
        ->name('pos.kosongkan');

        
    Route::post(
        '/pos/bayar',
        [PosOlehOlehController::class, 'bayar']
    )->name('pos.bayar');

    Route::get(
        '/pos/cash/{kode}',
        [PosOlehOlehController::class, 'cash']
    )->name('pos.cash');

    Route::post(
        '/pos/cash/{kode}/konfirmasi',
        [PosOlehOlehController::class, 'konfirmasiCash']
    )->name('pos.cash.konfirmasi');


        Route::get(
            '/home',
            [KasirDashboardController::class, 'index']
        )->name('dashboard');

        Route::get(
            '/stok',
            [PosOlehOlehController::class, 'stock']
        )->name('stock');

        Route::put(
            '/stok/{id_oleh_oleh}',
            [PosOlehOlehController::class, 'updateStock']
        )->name('stock.update');

    });

});
