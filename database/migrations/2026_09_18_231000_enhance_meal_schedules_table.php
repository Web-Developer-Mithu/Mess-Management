<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meal_schedules', function (Blueprint $table) {
            if (! Schema::hasColumn('meal_schedules', 'name')) {
                $table->string('name')->nullable()->after('mess_id');
            }
            if (! Schema::hasColumn('meal_schedules', 'meal_time')) {
                $table->time('meal_time')->nullable()->after('meal_type');
            }
            if (! Schema::hasColumn('meal_schedules', 'cutoff_time')) {
                $table->time('cutoff_time')->nullable()->after('end_time');
            }
            if (! Schema::hasColumn('meal_schedules', 'cutoff_day')) {
                $table->string('cutoff_day')->default('same_day')->after('cutoff_time');
            }
            if (! Schema::hasColumn('meal_schedules', 'default_meal_count')) {
                $table->decimal('default_meal_count', 4, 2)->default(1.00)->after('cutoff_day');
            }
            if (! Schema::hasColumn('meal_schedules', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('meal_schedules', function (Blueprint $table) {
            //
        });
    }
};
