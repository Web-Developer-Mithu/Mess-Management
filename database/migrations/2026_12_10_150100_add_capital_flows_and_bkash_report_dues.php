<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bkash_daily_reports', function (Blueprint $table) {
            $table->decimal('capital_withdrawal', 15, 2)->default(0)->after('capital_deposit');
            $table->decimal('hand_cash_capital_added', 15, 2)->default(0)->after('hand_cash');
            $table->decimal('hand_cash_capital_withdrawn', 15, 2)->default(0)->after('hand_cash_capital_added');
        });

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->decimal('capital_added', 15, 2)->default(0)->after('amount');
            $table->decimal('capital_withdrawn', 15, 2)->default(0)->after('capital_added');
        });

        Schema::create('bkash_daily_report_dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_report_id')->constrained('bkash_daily_reports')->cascadeOnDelete();
            $table->string('party_name');
            $table->string('direction', 20);
            $table->decimal('amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_daily_report_dues');

        Schema::table('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->dropColumn(['capital_added', 'capital_withdrawn']);
        });

        Schema::table('bkash_daily_reports', function (Blueprint $table) {
            $table->dropColumn([
                'capital_withdrawal',
                'hand_cash_capital_added',
                'hand_cash_capital_withdrawn',
            ]);
        });
    }
};
