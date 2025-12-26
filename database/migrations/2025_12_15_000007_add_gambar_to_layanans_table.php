<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('layanans') && !Schema::hasColumn('layanans', 'gambar')) {
            Schema::table('layanans', function (Blueprint $table) {
                $table->string('gambar')->nullable()->after('deskripsi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('layanans') && Schema::hasColumn('layanans', 'gambar')) {
            Schema::table('layanans', function (Blueprint $table) {
                $table->dropColumn('gambar');
            });
        }
    }
};
