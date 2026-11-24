<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messes', function (Blueprint $table) {
            $table->text('login_popup_message')->nullable()->after('impersonation_popup_message');
            $table->unsignedSmallInteger('login_popup_duration')->default(6)->after('login_popup_message');
            $table->string('login_popup_animation', 20)->default('zoom')->after('login_popup_duration');
        });
    }

    public function down(): void
    {
        Schema::table('messes', function (Blueprint $table) {
            $table->dropColumn(['login_popup_message', 'login_popup_duration', 'login_popup_animation']);
        });
    }
};