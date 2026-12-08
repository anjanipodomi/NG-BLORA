<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_perubahan_pesanans', function (Blueprint $table) {

            $table->id('id_riwayat_perubahan');

            $table->unsignedBigInteger('id_pesanan');

            $table->unsignedBigInteger('id_detail_pesanan');

            $table->unsignedBigInteger('id_admin')->nullable();

            $table->unsignedBigInteger('id_outlet')->nullable();

            $table->unsignedBigInteger('id_transaksi_pembayaran')->nullable();

            $table->string('nama_admin', 255);

            $table->string('nama_outlet', 255)->nullable();

            $table->string('nama_tiket', 255);

            $table->string('kategori_tiket', 20);

            $table->uuid('kode_perubahan');

            $table->enum('jenis_perubahan', [
                'Refund',
                'Reschedule',
            ]);

            $table->date('tanggal_lama')->nullable();

            $table->date('tanggal_baru')->nullable();

            $table->unsignedInteger('qty_refund')->default(0);

            $table->unsignedBigInteger('nominal_refund')->default(0);

            $table->text('alasan');

            $table->dateTime('diproses_pada');

            $table->timestamps();

            // Relasi pesanan
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanans')
                ->restrictOnDelete();

            // Relasi detail tiket
            $table->foreign('id_detail_pesanan')
                ->references('id_detail_pesanan')
                ->on('detail_pesanans')
                ->restrictOnDelete();

            // Relasi admin
            $table->foreign('id_admin')
                ->references('id_user')
                ->on('users')
                ->nullOnDelete();

            // Relasi outlet
            $table->foreign('id_outlet')
                ->references('id_outlet')
                ->on('outlets')
                ->nullOnDelete();

            // Relasi transaksi refund
            $table->foreign('id_transaksi_pembayaran')
                ->references('id')
                ->on('transaksi_pembayarans')
                ->restrictOnDelete();

            // Index untuk pencarian dan laporan
            $table->index(
                ['jenis_perubahan', 'diproses_pada'],
                'rpp_jenis_waktu_index'
            );

            $table->index(
                ['id_outlet', 'diproses_pada'],
                'rpp_outlet_waktu_index'
            );

            $table->unique(
                ['kode_perubahan', 'id_detail_pesanan'],
                'rpp_kode_detail_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perubahan_pesanans');
    }
};