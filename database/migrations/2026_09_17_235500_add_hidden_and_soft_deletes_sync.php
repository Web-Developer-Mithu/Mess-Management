<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('activity_logs', 'is_hidden')) {
                $table->boolean('is_hidden')->default(false)->after('deleted_at');
            }
            if (! Schema::hasColumn('activity_logs', 'hidden_at')) {
                $table->timestamp('hidden_at')->nullable()->after('is_hidden');
            }
        });

        if (Schema::hasTable('expenses')) {
            Schema::table('expenses', function (Blueprint $table) {
                if (! Schema::hasColumn('expenses', 'deleted_at')) {
                    $table->softDeletes()->after('amount');
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (! Schema::hasColumn('payments', 'deleted_at')) {
                    $table->softDeletes()->after('mess_id');
                }
            });
        }

        if (Schema::hasTable('meals')) {
            Schema::table('meals', function (Blueprint $table) {
                if (! Schema::hasColumn('meals', 'deleted_at')) {
                    $table->softDeletes()->after('mess_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'is_hidden')) {
                $table->dropColumn(['is_hidden', 'hidden_at']);
            }
        });

        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'deleted_at')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasTable('meals') && Schema::hasColumn('meals', 'deleted_at')) {
            Schema::table('meals', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
