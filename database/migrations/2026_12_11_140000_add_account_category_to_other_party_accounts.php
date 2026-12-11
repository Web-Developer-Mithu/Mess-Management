<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('other_party_accounts', function (Blueprint $table) {
            $table->string('category', 20)->default('regular')->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('other_party_accounts', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
