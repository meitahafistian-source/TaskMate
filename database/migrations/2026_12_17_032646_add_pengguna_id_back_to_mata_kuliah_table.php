<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('mata_kuliah', 'pengguna_id')) {
            Schema::table('mata_kuliah', function (Blueprint $table) {
                $table->foreignId('pengguna_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('pengguna')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('mata_kuliah', 'pengguna_id')) {
            Schema::table('mata_kuliah', function (Blueprint $table) {
                $table->dropForeign(['pengguna_id']);
                $table->dropColumn('pengguna_id');
            });
        }
    }
};
