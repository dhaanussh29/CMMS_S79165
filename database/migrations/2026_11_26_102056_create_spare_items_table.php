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
        Schema::create('spare_items', function (Blueprint $table) {
            $table->id();
            $table->string('spare_code')->unique();
            $table->string('description');
            $table->string('unit'); // e.g., "Each", "Liter", "Kit"
            $table->integer('current_stock')->default(0);
            $table->integer('reorder_level')->default(5);
            $table->integer('minimum_stock')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_items');
    }
};
