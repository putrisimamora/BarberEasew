<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bookings')) {
            if (!Schema::hasColumn('bookings', 'customer_name')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->string('customer_name')->after('id')->nullable();
                });
            }
            if (!Schema::hasColumn('bookings', 'service_name')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->string('service_name')->nullable();
                });
            }
            if (!Schema::hasColumn('bookings', 'booking_date')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->date('booking_date')->nullable();
                });
            }
            if (!Schema::hasColumn('bookings', 'status')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->enum('status', ['pending','confirmed','completed','cancelled'])->default('pending');
                });
            }
            if (!Schema::hasColumn('bookings', 'notes')) {
                Schema::table('bookings', function (Blueprint $table) {
                    $table->text('notes')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (Schema::hasColumn('bookings', 'customer_name')) {
                    $table->dropColumn('customer_name');
                }
                if (Schema::hasColumn('bookings', 'service_name')) {
                    $table->dropColumn('service_name');
                }
                if (Schema::hasColumn('bookings', 'booking_date')) {
                    $table->dropColumn('booking_date');
                }
                if (Schema::hasColumn('bookings', 'status')) {
                    $table->dropColumn('status');
                }
                if (Schema::hasColumn('bookings', 'notes')) {
                    $table->dropColumn('notes');
                }
            });
        }
    }
};

