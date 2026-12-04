<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('writer_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('writer_profiles', 'avatar_path')) {
                $table->string('avatar_path')->nullable()->after('location');
            }
        });
    }

    public function down(): void
    {
        Schema::table('writer_profiles', function (Blueprint $table) {
            if (Schema::hasColumn('writer_profiles', 'avatar_path')) {
                $table->dropColumn('avatar_path');
            }
        });
    }
};

