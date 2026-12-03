<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('other_party_report_shares', function (Blueprint $table) {
            $table->unsignedInteger('max_views')->nullable()->after('snapshot_max_transaction_id');
            $table->unsignedInteger('view_count')->default(0)->after('max_views');
            $table->boolean('allow_download')->default(true)->after('view_count');
            $table->boolean('allow_screenshot')->default(true)->after('allow_download');
        });
    }

    public function down(): void
    {
        Schema::table('other_party_report_shares', function (Blueprint $table) {
            $table->dropColumn(['max_views', 'view_count', 'allow_download', 'allow_screenshot']);
        });
    }
};

