<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'member'");
        }

        Schema::create('bkash_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->date('report_date');
            $table->decimal('capital_deposit', 15, 2)->default(0);
            $table->decimal('hand_cash', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['agent_id', 'report_date']);
        });

        Schema::create('bkash_daily_report_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_report_id')->constrained('bkash_daily_reports')->cascadeOnDelete();
            $table->string('account_name');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['daily_report_id', 'account_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_daily_report_accounts');
        Schema::dropIfExists('bkash_daily_reports');
    }
};
