<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mess_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('meal_type')->default('lunch');
            $table->time('start_time');
            $table->time('end_time');
            $table->dateTime('decision_deadline');
            $table->enum('default_status', ['on', 'off'])->default('on');
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('meal_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mess_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_schedule_id')->constrained()->cascadeOnDelete();
            $table->enum('decision', ['yes', 'no'])->default('no');
            $table->dateTime('responded_at')->nullable();
            $table->boolean('is_auto_default')->default(false);
            $table->timestamps();

            $table->unique(['member_id', 'meal_schedule_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_decisions');
        Schema::dropIfExists('meal_schedules');
    }
};
