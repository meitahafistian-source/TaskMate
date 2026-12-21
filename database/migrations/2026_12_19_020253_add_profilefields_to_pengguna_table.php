<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (!Schema::hasColumn('pengguna', 'foto')) {
                $table->json('foto')->nullable()->after('email');
            }
            if (!Schema::hasColumn('pengguna', 'bio')) {
                $table->text('bio')->nullable()->after('foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            if (Schema::hasColumn('pengguna', 'foto')) {
                $table->dropColumn('foto');
            }
            if (Schema::hasColumn('pengguna', 'bio')) {
                $table->dropColumn('bio');
            }
        });
    }
};
