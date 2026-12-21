<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tugas', 'nama_tugas')) {
            Schema::table('tugas', function (Blueprint $table) {
                $table->string('nama_tugas')->nullable()->after('id');
            });
        }

        // Salin judul tugas lama dari deskripsi agar data lama tetap terbaca.
        if (Schema::hasColumn('tugas', 'nama_tugas') && Schema::hasColumn('tugas', 'deskripsi')) {
            DB::table('tugas')->whereNull('nama_tugas')->update([
                'nama_tugas' => DB::raw('deskripsi')
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn('nama_tugas');
        });
    }
};
