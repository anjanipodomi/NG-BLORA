<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_penggunaan_tiket', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_detail_pesanan');
            $table->unsignedBigInteger('id_kasir')->nullable();
            $table->string('nama_kasir')->nullable();

            $table->unsignedInteger('qty_digunakan');

            $table->timestamps();

            $table->foreign('id_detail_pesanan')
                ->references('id_detail_pesanan')
                ->on('detail_pesanans')
                ->restrictOnDelete();

            $table->index('id_kasir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_penggunaan_tiket');
    }
};
