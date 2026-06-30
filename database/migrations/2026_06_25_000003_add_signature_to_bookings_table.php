<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Tanda tangan digital tamu (disimpan sebagai data URL base64 PNG)
            // direkam saat check-in agar tidak perlu meminta ulang saat check-out.
            $table->longText('signature')->nullable()->after('notes');
            $table->timestamp('signed_at')->nullable()->after('signature');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['signature', 'signed_at']);
        });
    }
};
