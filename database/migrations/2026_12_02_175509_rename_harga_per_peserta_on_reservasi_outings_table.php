<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->renameColumn(
                'harga_per_peserta',
                'harga_per_rombongan'
            );
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->renameColumn(
                'harga_per_rombongan',
                'harga_per_peserta'
            );
        });
    }
};