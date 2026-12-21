<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pengguna', 'foto')) {
            // Kolom foto sebelumnya terbuat sebagai JSON (+ CHECK json_valid), padahal aplikasi menyimpan path string.
            DB::statement("ALTER TABLE `pengguna` MODIFY `foto` VARCHAR(255) NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pengguna', 'foto')) {
            DB::statement("ALTER TABLE `pengguna` MODIFY `foto` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL");
        }
    }
};
