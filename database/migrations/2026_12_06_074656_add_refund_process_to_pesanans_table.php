<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {

            $table->string('status_refund', 30)
                ->nullable()
                ->after('status');

            $table->uuid('kode_refund')
                ->nullable()
                ->unique();

            $table->text('alasan_refund')
                ->nullable();

            $table->unsignedBigInteger('id_admin_refund')
                ->nullable();

            $table->dateTime('refund_diajukan_pada')
                ->nullable();

            $table->dateTime('refund_selesai_pada')
                ->nullable();

            $table->index('status_refund');

        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {

            $table->dropUnique(['kode_refund']);
            $table->dropIndex(['status_refund']);

            $table->dropColumn([
                'status_refund',
                'kode_refund',
                'alasan_refund',
                'id_admin_refund',
                'refund_diajukan_pada',
                'refund_selesai_pada',
            ]);

        });
    }
};