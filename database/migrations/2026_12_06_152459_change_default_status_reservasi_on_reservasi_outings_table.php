<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->string('status_reservasi', 40)
                ->default('Belum Terjadwal')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->string('status_reservasi', 40)
                ->default('Menunggu Persetujuan')
                ->change();
        });
    }
};