<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('room_no')->nullable()->after('phone');
            $table->string('seat_no')->nullable()->after('room_no');
            $table->string('emergency_contact')->nullable()->after('seat_no');
            $table->decimal('opening_balance', 10, 2)->default(0)->after('emergency_contact');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['room_no', 'seat_no', 'emergency_contact', 'opening_balance']);
        });
    }
};
