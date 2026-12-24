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
        Schema::create('maintenance_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained()->onDelete('cascade');
            $table->string('plan_code')->unique();
            $table->enum('trigger_type', ['calendar', 'running_hour', 'dual']);
            $table->integer('interval_days')->nullable()->unsigned();
            $table->integer('interval_hours')->nullable()->unsigned();
            $table->date('last_completion_date')->nullable();
            $table->decimal('last_completion_hours', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_plans');
    }
};
