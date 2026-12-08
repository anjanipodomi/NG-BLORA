<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan kategori baru tanpa merusak data lama.
        DB::statement("
            ALTER TABLE paket_bundlings
            MODIFY COLUMN untuk ENUM(
                'Anak-anak',
                'Dewasa',
                'TK/SD/SMP'
            ) NOT NULL
        ");

        // Seluruh paket berlaku untuk TK, SD, dan SMP.
        DB::table('paket_bundlings')->update([
            'untuk' => 'TK/SD/SMP',
        ]);

        // Gunakan kategori sekolah sebagai satu-satunya pilihan.
        DB::statement("
            ALTER TABLE paket_bundlings
            MODIFY COLUMN untuk ENUM(
                'TK/SD/SMP'
            ) NOT NULL DEFAULT 'TK/SD/SMP'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE paket_bundlings
            MODIFY COLUMN untuk ENUM(
                'Anak-anak',
                'Dewasa',
                'TK/SD/SMP'
            ) NOT NULL
        ");

        DB::table('paket_bundlings')
            ->where('untuk', 'TK/SD/SMP')
            ->update([
                'untuk' => 'Anak-anak',
            ]);

        DB::statement("
            ALTER TABLE paket_bundlings
            MODIFY COLUMN untuk ENUM(
                'Anak-anak',
                'Dewasa'
            ) NOT NULL
        ");
    }
};