<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan role kasir reservasi.
        // Role lama dipertahankan sementara agar login tetap aman.
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM(
                'admin',
                'kasir_menu',
                'kasir_wahana',
                'kasir_oleholeh',
                'kasir_reservasi'
            ) NOT NULL
        ");

        // 2. Tambahkan metode Virtual Account.
        DB::statement("
            ALTER TABLE pesanans
            MODIFY COLUMN metode_pembayaran ENUM(
                'Cash',
                'QRIS',
                'VA'
            ) NOT NULL
        ");

        // 3. Lengkapi status pesanan yang digunakan controller.
        DB::statement("
            ALTER TABLE pesanans
            MODIFY COLUMN status ENUM(
                'Menunggu Pembayaran',
                'Lunas',
                'Menunggu Pengambilan',
                'Selesai',
                'Batal',
                'Pembayaran Gagal'
            ) NOT NULL DEFAULT 'Menunggu Pembayaran'
        ");

        // 4. Lengkapi kolom status paket bundling.
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->string('status_menu_bundling')
                ->nullable();

            $table->string('status_wahana_bundling')
                ->nullable();

            $table->string('status_pembayaran_menu_bundling')
                ->nullable();

            $table->string('status_pembayaran_wahana_bundling')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanans', function (Blueprint $table) {
            $table->dropColumn([
                'status_menu_bundling',
                'status_wahana_bundling',
                'status_pembayaran_menu_bundling',
                'status_pembayaran_wahana_bundling',
            ]);
        });

        // ENUM tidak dipersempit otomatis saat rollback
        // untuk menghindari rusaknya data dengan nilai baru.
    }
};
