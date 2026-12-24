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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vessel_id')->constrained()->onDelete('cascade');
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->string('subsystem');
            $table->string('location');
            $table->enum('criticality', ['Low', 'Medium', 'High', 'Critical']);
            $table->enum('service_status', ['Operational', 'Out of Service', 'Under Maintenance']);
            $table->boolean('has_meter')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
