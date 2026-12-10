<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const UNIQUE_INDEX = 'bkash_agent_accounts_agent_id_account_number_unique';

    public function up(): void
    {
        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->index('agent_id');
        });

        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->dropUnique(self::UNIQUE_INDEX);
        });
    }

    public function down(): void
    {
        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->unique(['agent_id', 'account_number'], self::UNIQUE_INDEX);
        });

        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->dropIndex(['agent_id']);
        });
    }
};
