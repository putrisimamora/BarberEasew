<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pembayarans')) {
            Schema::create('pembayarans', function (Blueprint $table) {
                $table->id();
                $table->string('payer_name');
                $table->decimal('amount', 10, 2);
                $table->enum('method', ['cash','transfer','ewallet'])->default('cash');
                $table->enum('status', ['unpaid','paid','refunded'])->default('unpaid');
                $table->date('payment_date')->nullable();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
