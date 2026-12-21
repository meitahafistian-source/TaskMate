<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('mata_kuliah', 'pengguna_id')) {
            Schema::table('mata_kuliah', function (Blueprint $table) {
                $table->dropForeign(['pengguna_id']);
                $table->dropColumn('pengguna_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('mata_kuliah', function (Blueprint $table) {
            $table->unsignedBigInteger('pengguna_id')->nullable();

            $table->foreign('pengguna_id')
                ->references('id')
                ->on('pengguna')
                ->nullOnDelete();
        });
    }
};