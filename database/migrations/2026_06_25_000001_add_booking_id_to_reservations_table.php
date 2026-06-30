<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Saat reservasi yang sudah dikonfirmasi di-check-in oleh FO,
            // sistem membuat satu Booking (tamu menginap). Kolom ini menautkan
            // reservasi tersebut ke Booking yang dihasilkan.
            $table->foreignId('booking_id')->nullable()->after('room_id')
                ->constrained('bookings')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('booking_id');
        });
    }
};
