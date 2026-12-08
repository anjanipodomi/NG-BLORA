<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket_wahanas', function (Blueprint $table) {

            $table->unsignedBigInteger('id_outlet')
                ->nullable()
                ->after('id_user');

            $table->foreign('id_outlet')
                ->references('id_outlet')
                ->on('outlets')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tiket_wahanas', function (Blueprint $table) {

            $table->dropForeign(['id_outlet']);

            $table->dropColumn('id_outlet');
        });
    }
};