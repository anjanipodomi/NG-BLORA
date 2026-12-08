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
                'nama_instansi',
                'nama_sekolah'
            );
        });

        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->enum('jenjang_sekolah', [
                'TK',
                'SD',
                'SMP',
            ])->nullable()->after('nama_sekolah');
        });
    }

    public function down(): void
    {
        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->dropColumn('jenjang_sekolah');
        });

        Schema::table('reservasi_outings', function (Blueprint $table) {
            $table->renameColumn(
                'nama_sekolah',
                'nama_instansi'
            );
        });
    }
};