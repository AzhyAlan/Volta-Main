<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->integer('hours')->default(1)->after('pc_id');
            $table->string('reservation_name')->nullable()->after('user_id');
            $table->string('reservation_phone')->nullable()->after('reservation_name');
            $table->enum('status', ['pending', 'approved', 'denied', 'active', 'completed', 'cancelled'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['hours', 'reservation_name', 'reservation_phone']);
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending')->change();
        });
    }
};
