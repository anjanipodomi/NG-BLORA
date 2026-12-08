<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_peserta_rencana')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        DB::table('reservasi_outings')
            ->whereNull('jumlah_peserta_rencana')
            ->update(['jumlah_peserta_rencana' => 1]);

        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->unsignedInteger('jumlah_peserta_rencana')
                ->nullable(false)
                ->change();
        });
    }
};