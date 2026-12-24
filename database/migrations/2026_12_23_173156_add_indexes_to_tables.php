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
        // Indexes for vessels table
        Schema::table('vessels', function (Blueprint $table) {
            $table->index('name', 'idx_vessels_name');
            $table->index('home_port', 'idx_vessels_home_port');
            $table->index('imo_number', 'idx_vessels_imo_number');
        });

        // Indexes for assets table
        Schema::table('assets', function (Blueprint $table) {
            $table->index('vessel_id', 'idx_assets_vessel_id');
            $table->index('asset_code', 'idx_assets_asset_code');
            $table->index('criticality', 'idx_assets_criticality');
            $table->index('service_status', 'idx_assets_service_status');
        });

        // Indexes for maintenance_plans table
        Schema::table('maintenance_plans', function (Blueprint $table) {
            $table->index('asset_id', 'idx_maintenance_plans_asset_id');
            $table->index('plan_code', 'idx_maintenance_plans_plan_code');
            $table->index('trigger_type', 'idx_maintenance_plans_trigger_type');
            $table->index('is_active', 'idx_maintenance_plans_is_active');
        });

        // Indexes for work_orders table
        Schema::table('work_orders', function (Blueprint $table) {
            $table->index('plan_id', 'idx_work_orders_plan_id');
            $table->index('asset_id', 'idx_work_orders_asset_id');
            $table->index('assigned_technician', 'idx_work_orders_assigned_technician');
            $table->index('state', 'idx_work_orders_state');
        });

        // Indexes for spare_items table
        Schema::table('spare_items', function (Blueprint $table) {
            $table->index('spare_code', 'idx_spare_items_spare_code');
            $table->index('current_stock', 'idx_spare_items_current_stock');
        });

        // Indexes for meter_readings table
        Schema::table('meter_readings', function (Blueprint $table) {
            $table->index('asset_id', 'idx_meter_readings_asset_id');
            $table->index('reading_date', 'idx_meter_readings_reading_date');
        });

        // Indexes for spare_movements table
        Schema::table('spare_movements', function (Blueprint $table) {
            $table->index('spare_id', 'idx_spare_movements_spare_id');
            $table->index('work_order_id', 'idx_spare_movements_work_order_id');
            $table->index('movement_type', 'idx_spare_movements_movement_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessels', function (Blueprint $table) {
            $table->dropIndex('idx_vessels_name');
            $table->dropIndex('idx_vessels_home_port');
            $table->dropIndex('idx_vessels_imo_number');
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex('idx_assets_vessel_id');
            $table->dropIndex('idx_assets_asset_code');
            $table->dropIndex('idx_assets_criticality');
            $table->dropIndex('idx_assets_service_status');
        });

        Schema::table('maintenance_plans', function (Blueprint $table) {
            $table->dropIndex('idx_maintenance_plans_asset_id');
            $table->dropIndex('idx_maintenance_plans_plan_code');
            $table->dropIndex('idx_maintenance_plans_trigger_type');
            $table->dropIndex('idx_maintenance_plans_is_active');
        });

        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropIndex('idx_work_orders_plan_id');
            $table->dropIndex('idx_work_orders_asset_id');
            $table->dropIndex('idx_work_orders_assigned_technician');
            $table->dropIndex('idx_work_orders_state');
        });

        Schema::table('spare_items', function (Blueprint $table) {
            $table->dropIndex('idx_spare_items_spare_code');
            $table->dropIndex('idx_spare_items_current_stock');
        });

        Schema::table('meter_readings', function (Blueprint $table) {
            $table->dropIndex('idx_meter_readings_asset_id');
            $table->dropIndex('idx_meter_readings_reading_date');
        });

        Schema::table('spare_movements', function (Blueprint $table) {
            $table->dropIndex('idx_spare_movements_spare_id');
            $table->dropIndex('idx_spare_movements_work_order_id');
            $table->dropIndex('idx_spare_movements_movement_type');
        });
    }
};
