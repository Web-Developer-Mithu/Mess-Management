<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkash_agent_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->string('account_name');
            $table->string('account_number', 32);
            $table->string('account_type', 20);
            $table->timestamps();
            $table->unique(['agent_id', 'account_number']);
        });

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->index('daily_report_id');
        });

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->dropUnique('bkash_daily_report_accounts_daily_report_id_account_name_unique');
            $table->foreignId('agent_account_id')->nullable()
                ->after('daily_report_id')
                ->constrained('bkash_agent_accounts')
                ->nullOnDelete();
            $table->string('account_number', 32)->nullable()->after('account_name');
            $table->string('account_type', 20)->nullable()->after('account_number');
            $table->unique(['daily_report_id', 'agent_account_id'], 'bkash_report_account_unique');
        });
    }

    public function down(): void
    {
        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->dropUnique('bkash_report_account_unique');
            $table->dropForeign(['agent_account_id']);
            $table->dropColumn(['agent_account_id', 'account_number', 'account_type']);
        });

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->unique(['daily_report_id', 'account_name']);
        });

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->dropIndex('bkash_daily_report_accounts_daily_report_id_index');
        });

        Schema::dropIfExists('bkash_agent_accounts');
    }
};
