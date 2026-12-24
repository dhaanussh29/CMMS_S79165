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
        Schema::create('spare_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_id')
                ->constrained('spare_items')
                ->cascadeOnDelete();
            $table->foreignId('work_order_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('movement_type', ['issue', 'return', 'adjustment']);
            $table->integer('quantity');
            $table->timestamp('timestamp')->useCurrent();
            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_movements');
    }
};
