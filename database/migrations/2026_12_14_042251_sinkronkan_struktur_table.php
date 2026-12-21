<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah nama kolom pengguna jika masih menggunakan nama lama.
        if (
            Schema::hasColumn('pengguna', 'nama') &&
            !Schema::hasColumn('pengguna', 'nama_pengguna')
        ) {
            Schema::table('pengguna', function (Blueprint $table) {
                $table->renameColumn('nama', 'nama_pengguna');
            });
        }

        // Ubah nama kolom mata kuliah jika masih menggunakan nama lama.
        if (
            Schema::hasColumn('mata_kuliah', 'nama_mata_kuliah') &&
            !Schema::hasColumn('mata_kuliah', 'nama_matkul')
        ) {
            Schema::table('mata_kuliah', function (Blueprint $table) {
                $table->renameColumn('nama_mata_kuliah', 'nama_matkul');
            });
        }

        // Jangan menghapus nama_tugas atau menambahkan relasi lagi.
        // Kedua kolom relasi sudah dibuat oleh migration sebelumnya.
    }

    public function down(): void
    {
        // Tidak ada perubahan otomatis saat rollback.
    }
};
