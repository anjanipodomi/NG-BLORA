<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {

            $table->string('nama_instansi', 255)
                ->nullable()
                ->after('id_pesanan');

            $table->string('skema_pembayaran', 30)
                ->nullable()
                ->after('dp_ditetapkan');

        });
    }

    public function down(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {

            $table->dropColumn([
                'nama_instansi',
                'skema_pembayaran',
            ]);

        });
    }
};