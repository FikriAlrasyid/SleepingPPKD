<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Waktu FO memulai proses check-out (langkah 1 dari alur dua langkah).
            $table->timestamp('checkout_initiated_at')->nullable()->after('check_out_at');
            // Akumulasi denda dari booking_charges (telat, merokok, kerusakan, dll.).
            $table->decimal('total_charges', 12, 2)->default(0)->after('total_price');
            // Status pembayaran akhir saat check-out difinalisasi oleh FO.
            $table->string('payment_status')->default('unpaid')->after('status'); // unpaid | paid
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['checkout_initiated_at', 'total_charges', 'payment_status']);
        });
    }
};
