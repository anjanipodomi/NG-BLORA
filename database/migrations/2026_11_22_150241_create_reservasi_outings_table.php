<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi_outings', function (Blueprint $table) {
            $table->id('id_reservasi');

            // Hubungan ke pesanan utama.
            $table->unsignedBigInteger('id_pesanan')->unique();

            // Informasi kunjungan.
            $table->date('tanggal_kunjungan');
            $table->unsignedInteger('jumlah_peserta_rencana');
            $table->unsignedInteger('jumlah_peserta_aktual')
                ->nullable();

            // Harga disimpan sebagai snapshot reservasi.
            $table->unsignedBigInteger('harga_per_peserta');
            $table->unsignedBigInteger('total_estimasi');
            $table->unsignedBigInteger('total_final')
                ->nullable();

            // DP ditetapkan setelah persetujuan Admin.
            $table->unsignedBigInteger('dp_ditetapkan')
                ->default(0);

            // Status khusus proses reservasi.
            $table->string('status_reservasi', 40)
                ->default('Menunggu Persetujuan');

            // Keterangan operasional.
            $table->text('catatan_pelanggan')->nullable();
            $table->text('catatan_admin')->nullable();

            // Waktu setiap proses.
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamp('ditolak_pada')->nullable();
            $table->timestamp('dikonfirmasi_pada')->nullable();
            $table->timestamp('kedatangan_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();

            $table->timestamps();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanans')
                ->restrictOnDelete();

            $table->index([
                'tanggal_kunjungan',
                'status_reservasi'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_outings');
    }
};
