<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_pengerjaan')) {
            Schema::create('riwayat_pengerjaan', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pengguna_id')
                    ->constrained('pengguna')
                    ->cascadeOnDelete();

                $table->foreignId('tugas_id')
                    ->constrained('tugas')
                    ->cascadeOnDelete();

                $table->string('nama_tugas');
                $table->string('status');
                $table->timestamp('tanggal_pengerjaan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pengerjaan');
    }
};
