<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cleaning_tasks', function (Blueprint $table) {
            // Hasil inspeksi kamar oleh Housekeeping sebelum kamar dibersihkan.
            $table->boolean('inspection_done')->default(false)->after('status');
            $table->boolean('smoking_detected')->default(false)->after('inspection_done');
            $table->boolean('damage_found')->default(false)->after('smoking_detected');
            $table->decimal('damage_amount', 12, 2)->default(0)->after('damage_found');
            $table->text('inspection_notes')->nullable()->after('damage_amount');
            $table->timestamp('inspected_at')->nullable()->after('inspection_notes');
            $table->foreignId('inspected_by')->nullable()->after('inspected_at')
                ->constrained('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('cleaning_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('inspected_by');
            $table->dropColumn([
                'inspection_done',
                'smoking_detected',
                'damage_found',
                'damage_amount',
                'inspection_notes',
                'inspected_at',
            ]);
        });
    }
};
