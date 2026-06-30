<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('floor')->nullable()->after('room_number');
            $table->boolean('has_breakfast')->default(false)->after('status');
            $table->text('facilities')->nullable()->after('has_breakfast');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['floor', 'has_breakfast', 'facilities']);
        });
    }
};
