<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('description');           // mis. "3 kemeja, 2 celana"
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('cost', 12, 2)->default(0); // biaya masuk tagihan tamu
            $table->string('status')->default('requested'); // requested | processing | done
            $table->text('notes')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete(); // FO
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete(); // HK
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_requests');
    }
};
