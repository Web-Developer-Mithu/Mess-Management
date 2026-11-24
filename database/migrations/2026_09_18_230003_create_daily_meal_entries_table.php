<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_meal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mess_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('meal_schedule_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->enum('status', ['on', 'off'])->default('on');
            $table->decimal('meal_count', 4, 2)->default(1.00);
            $table->decimal('guest_meal_count', 4, 2)->default(0.00);
            $table->string('note')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();

            $table->unique(['member_id', 'meal_schedule_id', 'date'], 'daily_meal_unique_entry');
            $table->index(['mess_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_meal_entries');
    }
};
