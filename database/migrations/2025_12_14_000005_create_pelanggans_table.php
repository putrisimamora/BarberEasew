<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pelanggans')) {
            Schema::create('pelanggans', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('email')->nullable();
                $table->string('hp', 20)->nullable();
                $table->enum('gender', ['laki-laki','perempuan'])->nullable();
                $table->string('alamat')->nullable();
                $table->text('catatan')->nullable();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggans');
    }
};

