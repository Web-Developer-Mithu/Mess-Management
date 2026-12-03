<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('other_party_report_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('other_party_account_id')->constrained('other_party_accounts')->cascadeOnDelete();
            $table->string('token', 64)->unique();
            $table->json('filters')->nullable();
            $table->unsignedBigInteger('snapshot_max_transaction_id')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('other_party_report_shares');
    }
};

