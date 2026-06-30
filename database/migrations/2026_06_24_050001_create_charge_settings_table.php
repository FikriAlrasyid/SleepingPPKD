<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charge_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();          // late_checkout_percent, smoking_fine, dll.
            $table->string('label');                  // nama yang tampil di UI
            $table->string('category')->default('fine'); // fine | policy
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('unit')->default('fixed'); // fixed | percent_per_night_per_hour | fixed_per_hour | hour | minutes
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charge_settings');
    }
};
