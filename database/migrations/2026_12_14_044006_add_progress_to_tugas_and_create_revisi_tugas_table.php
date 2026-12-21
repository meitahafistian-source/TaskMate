<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan satu progress untuk setiap tugas
        if (!Schema::hasColumn('tugas', 'progress')) {
            Schema::table('tugas', function (Blueprint $table) {
                $table->unsignedTinyInteger('progress')->default(0);
            });
        }

        // Membuat tabel revisi tugas
        if (!Schema::hasTable('revisi_tugas')) {
            Schema::create('revisi_tugas', function (Blueprint $table) {
                $table->id();

                $table->foreignId('tugas_id')
                    ->constrained('tugas')
                    ->cascadeOnDelete();

                $table->unsignedInteger('nomor_revisi');
                $table->text('catatan');
                $table->date('deadline')->nullable();
                $table->string('status')->default('belum');

                $table->timestamps();

                $table->unique(['tugas_id', 'nomor_revisi']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('revisi_tugas');

        Schema::table('tugas', function (Blueprint $table) {
            $table->dropColumn('progress');
        });
    }
};
