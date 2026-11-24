<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mess_id')->constrained('messes')->onDelete('cascade');
            $table->string('item_name');
            $table->string('unit')->default('কেজি'); // কেজি, লিটার, বস্তা, প্যাকেট, পিস
            $table->decimal('current_stock', 10, 2)->default(0);
            $table->decimal('min_alert_stock', 10, 2)->default(2);
            $table->date('last_restocked_date')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
