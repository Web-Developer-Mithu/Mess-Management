<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('avatar_path')->nullable()->after('name');
            $table->string('avatar_url')->nullable()->after('avatar_path');
            $table->string('designation')->nullable()->after('avatar_url'); // পেশা / পদবী
            $table->string('mess_role')->default('সদস্য')->after('designation'); // মেস ভূমিকা (যেমন: ম্যানেজার, সদস্য)
            $table->string('email')->nullable()->after('phone');
            $table->string('blood_group', 10)->nullable()->after('email');
            $table->string('nid_or_id')->nullable()->after('blood_group');
            $table->string('guardian_name')->nullable()->after('emergency_contact');
            $table->string('home_district')->nullable()->after('guardian_name');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'avatar_path',
                'avatar_url',
                'designation',
                'mess_role',
                'email',
                'blood_group',
                'nid_or_id',
                'guardian_name',
                'home_district',
            ]);
        });
    }
};
