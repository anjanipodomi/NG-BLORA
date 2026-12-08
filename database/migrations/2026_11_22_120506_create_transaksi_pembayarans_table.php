<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_pembayarans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_pesanan');

            // POS Menu, POS Oleh-Oleh, Wahana, Outing Class
            $table->string('kanal', 30);

            // Cash atau QRIS
            $table->string('metode_pembayaran', 20);

            // Penerimaan atau Refund
            $table->string('jenis', 20)->default('Penerimaan');

            $table->unsignedBigInteger('jumlah');

            // Waktu uang benar-benar diterima / dikembalikan
            $table->dateTime('dibayar_pada');

            // Kunci unik agar transaksi tidak tercatat dua kali
            $table->string('referensi')->unique();

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanans')
                ->restrictOnDelete();

            $table->index(['kanal', 'dibayar_pada']);
            $table->index(['jenis', 'dibayar_pada']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pembayarans');
    }
};
