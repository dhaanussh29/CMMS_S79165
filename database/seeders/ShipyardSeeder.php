<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AuditEvent;
use App\Models\MaintenancePlan;
use App\Models\MeterReading;
use App\Models\SpareItem;
use App\Models\User;
use App\Models\Vessel;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class ShipyardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed vessel
        $vessel = $this->seedVessel();

        // Seed 10 assets across 3 subsystems
        $assets = $this->seedAssets($vessel);

        // Seed 8 maintenance plans: 3 calendar, 3 running-hour, 2 dual-trigger
        $maintenancePlans = $this->seedMaintenancePlans($assets);

        // Seed 3 users with different roles (must be after assets for recorded_by references)
        $users = $this->seedUsers();

        // Seed 6 seed work orders distributed across lifecycle states
        $this->seedWorkOrders($assets, $maintenancePlans);

        // Seed 6 spare part items
        $this->seedSpareItems();

        // Seed meter readings for assets with meters (after users are created)
        $this->seedMeterReadings($assets, $users);

        // Seed initial audit events
        $this->seedAuditEvents($users);
    }

    /**
     * Seed the fictional vessel.
     */
    protected function seedVessel()
    {
        $vessel = Vessel::create([
            'name' => 'Training Vessel Seri Ilmu',
            'description' => 'Training vessel for marine engineering cadets, used for instructional purposes in port and coastal waters.',
            'home_port' => 'Port Seri',
            'imo_number' => '999-999999',
            'classification_society' => 'Training Vessel Authority',
        ]);

        return $vessel;
    }

    /**
     * Seed 10 assets across 3 subsystems.
     */
    protected function seedAssets($vessel)
    {
        $assetData = [
            [
                'asset_code' => 'A01', 'name' => 'Port main engine', 'subsystem' => 'Propulsion',
                'location' => 'Engine room', 'criticality' => 'High', 'service_status' => 'Operational',
                'has_meter' => true,
            ],
            [
                'asset_code' => 'A02', 'name' => 'Starboard main engine', 'subsystem' => 'Propulsion',
                'location' => 'Engine room', 'criticality' => 'High', 'service_status' => 'Operational',
                'has_meter' => true,
            ],
            [
                'asset_code' => 'A03', 'name' => 'Port gearbox', 'subsystem' => 'Transmission',
                'location' => 'Engine room', 'criticality' => 'High', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
            [
                'asset_code' => 'A04', 'name' => 'Starboard gearbox', 'subsystem' => 'Transmission',
                'location' => 'Engine room', 'criticality' => 'High', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
            [
                'asset_code' => 'A05', 'name' => 'Generator set', 'subsystem' => 'Electrical power',
                'location' => 'Engine room', 'criticality' => 'Medium', 'service_status' => 'Operational',
                'has_meter' => true,
            ],
            [
                'asset_code' => 'A06', 'name' => 'Bilge pump', 'subsystem' => 'Bilge system',
                'location' => 'Lower hold', 'criticality' => 'Medium', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
            [
                'asset_code' => 'A07', 'name' => 'Fire pump', 'subsystem' => 'Fire main',
                'location' => 'Deck', 'criticality' => 'Critical', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
            [
                'asset_code' => 'A08', 'name' => 'Steering hydraulic unit', 'subsystem' => 'Steering',
                'location' => 'Bridge', 'criticality' => 'Critical', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
            [
                'asset_code' => 'A09', 'name' => 'Sea-water cooling pump', 'subsystem' => 'Cooling',
                'location' => 'Engine room', 'criticality' => 'Medium', 'service_status' => 'Operational',
                'has_meter' => true,
            ],
            [
                'asset_code' => 'A10', 'name' => 'Air compressor', 'subsystem' => 'Compressed air',
                'location' => 'Engine room', 'criticality' => 'Low', 'service_status' => 'Operational',
                'has_meter' => false,
            ],
        ];

        $assets = [];
        foreach ($assetData as $data) {
            $assets[] = Asset::create(array_merge(
                ['vessel_id' => $vessel->id], $data
            ));
        }

        return $assets;
    }

    /**
     * Seed 8 maintenance plans: 3 calendar, 3 running-hour, 2 dual-trigger.
     */
    protected function seedMaintenancePlans($assets)
    {
        $planData = [
            // Calendar-based plans (3)
            [
                'asset_id' => $assets[0]->id, // A01 Port main engine
                'plan_code' => 'P01',
                'trigger_type' => 'calendar',
                'interval_days' => 30,
                'interval_hours' => null,
                'last_completion_date' => '2026-11-01',
                'last_completion_hours' => 1200.00,
                'is_active' => true,
            ],
            [
                'asset_id' => $assets[4]->id, // A05 Generator set
                'plan_code' => 'P02',
                'trigger_type' => 'calendar',
                'interval_days' => 60,
                'interval_hours' => null,
                'last_completion_date' => '2026-10-15',
                'last_completion_hours' => 850.00,
                'is_active' => true,
            ],
            [
                'asset_id' => $assets[5]->id, // A06 Bilge pump
                'plan_code' => 'P03',
                'trigger_type' => 'calendar',
                'interval_days' => 45,
                'interval_hours' => null,
                'last_completion_date' => '2026-11-10',
                'last_completion_hours' => 350.00,
                'is_active' => true,
            ],
            // Running-hour-based plans (3)
            [
                'asset_id' => $assets[0]->id, // A01 Port main engine
                'plan_code' => 'P04',
                'trigger_type' => 'running_hour',
                'interval_days' => null,
                'interval_hours' => 500,
                'last_completion_date' => '2026-11-01',
                'last_completion_hours' => 1200.00,
                'is_active' => true,
            ],
            [
                'asset_id' => $assets[2]->id, // A03 Port gearbox
                'plan_code' => 'P05',
                'trigger_type' => 'running_hour',
                'interval_days' => null,
                'interval_hours' => 1000,
                'last_completion_date' => '2026-11-01',
                'last_completion_hours' => 0.00,
                'is_active' => true,
            ],
            [
                'asset_id' => $assets[4]->id, // A05 Generator set
                'plan_code' => 'P06',
                'trigger_type' => 'running_hour',
                'interval_days' => null,
                'interval_hours' => 300,
                'last_completion_date' => '2026-10-15',
                'last_completion_hours' => 850.00,
                'is_active' => true,
            ],
            // Dual-trigger plans (2)
            [
                'asset_id' => $assets[0]->id, // A01 Port main engine
                'plan_code' => 'P07',
                'trigger_type' => 'dual',
                'interval_days' => 60,
                'interval_hours' => 400,
                'last_completion_date' => '2026-11-01',
                'last_completion_hours' => 1200.00,
                'is_active' => true,
            ],
            [
                'asset_id' => $assets[6]->id, // A07 Fire pump
                'plan_code' => 'P08',
                'trigger_type' => 'dual',
                'interval_days' => 90,
                'interval_hours' => 200,
                'last_completion_date' => '2026-10-20',
                'last_completion_hours' => 50.00,
                'is_active' => true,
            ],
        ];

        $maintenancePlans = [];
        foreach ($planData as $data) {
            $maintenancePlans[] = MaintenancePlan::create($data);
        }

        return $maintenancePlans;
    }

    /**
     * Seed 6 seed work orders distributed across lifecycle states.
     * States: 1 OPEN, 1 IN_PROGRESS, 1 SUBMITTED, 1 CLOSED, 2 historical (open)
     */
    protected function seedWorkOrders($assets, $maintenancePlans)
    {
        $p01 = MaintenancePlan::where('plan_code', 'P01')->first();
        $p04 = MaintenancePlan::where('plan_code', 'P04')->first();
        $p05 = MaintenancePlan::where('plan_code', 'P05')->first();
        $p02 = MaintenancePlan::where('plan_code', 'P02')->first();
        $p07 = MaintenancePlan::where('plan_code', 'P07')->first();
        $p08 = MaintenancePlan::where('plan_code', 'P08')->first();
        $technicianId = User::where('role', 'technician')->value('id');

        // WO#1: OPEN - P01 (calendar plan)
        WorkOrder::create([
            'plan_id' => $p01->id,
            'asset_id' => $assets[0]->id,
            'assigned_technician' => $technicianId,
            'state' => 'open',
            'actual_completion_date' => null,
            'actual_completion_hours' => null,
            'submission_date' => null,
            'submitted_by' => null,
            'approval_date' => null,
            'approved_by' => null,
            'return_reason' => null,
            'evidence_notes' => null,
        ]);

        // WO#2: IN_PROGRESS - P04 (running-hour plan)
        WorkOrder::create([
            'plan_id' => $p04->id,
            'asset_id' => $assets[0]->id,
            'assigned_technician' => $technicianId,
            'state' => 'in_progress',
            'actual_completion_date' => null,
            'actual_completion_hours' => null,
            'submission_date' => null,
            'submitted_by' => null,
            'approval_date' => null,
            'approved_by' => null,
            'return_reason' => null,
            'evidence_notes' => null,
        ]);

        // WO#3: SUBMITTED - P05 (running-hour plan)
        WorkOrder::create([
            'plan_id' => $p05->id,
            'asset_id' => $assets[2]->id,
            'assigned_technician' => $technicianId,
            'state' => 'submitted',
            'actual_completion_date' => '2026-11-20',
            'actual_completion_hours' => 950.50,
            'submission_date' => '2026-11-20',
            'submitted_by' => null,
            'approval_date' => null,
            'approved_by' => null,
            'return_reason' => null,
            'evidence_notes' => 'Engine inspection completed, all checks normal',
        ]);

        // WO#4: CLOSED - P02 (calendar plan, Chief Engineer approved)
        WorkOrder::create([
            'plan_id' => $p02->id,
            'asset_id' => $assets[4]->id,
            'assigned_technician' => $technicianId,
            'state' => 'closed',
            'actual_completion_date' => '2026-10-15',
            'actual_completion_hours' => 850.00,
            'submission_date' => '2026-10-15',
            'submitted_by' => null,
            'approval_date' => '2026-10-16',
            'approved_by' => null,
            'return_reason' => null,
            'evidence_notes' => 'Generator service completed, oil and filter replaced',
        ]);

        // WO#5: OPEN - P07 (dual-trigger plan)
        WorkOrder::create([
            'plan_id' => $p07->id,
            'asset_id' => $assets[0]->id,
            'assigned_technician' => $technicianId,
            'state' => 'open',
            'actual_completion_date' => null,
            'actual_completion_hours' => null,
            'submission_date' => null,
            'submitted_by' => null,
            'approval_date' => null,
            'return_reason' => null,
            'evidence_notes' => null,
        ]);

        // WO#6: OPEN - P08 (dual-trigger plan)
        WorkOrder::create([
            'plan_id' => $p08->id,
            'asset_id' => $assets[6]->id,
            'assigned_technician' => $technicianId,
            'state' => 'open',
            'actual_completion_date' => null,
            'actual_completion_hours' => null,
            'submission_date' => null,
            'submitted_by' => null,
            'approval_date' => null,
            'return_reason' => null,
            'evidence_notes' => null,
        ]);
    }

    /**
     * Seed 6 spare part items.
     */
    protected function seedSpareItems()
    {
        $spareData = [
            ['spare_code' => 'S01', 'description' => 'Engine oil filter', 'unit' => 'Each', 'current_stock' => 12, 'reorder_level' => 5, 'minimum_stock' => 2],
            ['spare_code' => 'S02', 'description' => 'Generator fuel filter', 'unit' => 'Each', 'current_stock' => 8, 'reorder_level' => 3, 'minimum_stock' => 2],
            ['spare_code' => 'S03', 'description' => 'Bilge pump impeller', 'unit' => 'Each', 'current_stock' => 3, 'reorder_level' => 2, 'minimum_stock' => 1],
            ['spare_code' => 'S04', 'description' => 'Fire hose nozzle', 'unit' => 'Each', 'current_stock' => 5, 'reorder_level' => 3, 'minimum_stock' => 2],
            ['spare_code' => 'S05', 'description' => 'Steering hydraulic fluid', 'unit' => 'Liter', 'current_stock' => 20, 'reorder_level' => 10, 'minimum_stock' => 5],
            ['spare_code' => 'S06', 'description' => 'Electrical fuse assorted', 'unit' => 'Kit', 'current_stock' => 50, 'reorder_level' => 15, 'minimum_stock' => 10],
        ];

        foreach ($spareData as $data) {
            SpareItem::create($data);
        }
    }

    /**
     * Seed 3 users with different roles.
     * Order matters: must be after assets for recorded_by references.
     */
    protected function seedUsers()
    {
        $users = [];

        $users[] = User::create([
            'name' => 'Chief Engineer',
            'email' => 'chief.engineer@training.silmu',
            'password' => bcrypt('password123'),
            'role' => 'chief_engineer',
        ]);

        $users[] = User::create([
            'name' => 'Senior Technician',
            'email' => 'technician@training.silmu',
            'password' => bcrypt('password123'),
            'role' => 'technician',
        ]);

        $users[] = User::create([
            'name' => 'Vessel Viewer',
            'email' => 'viewer@training.silmu',
            'password' => bcrypt('password123'),
            'role' => 'viewer',
        ]);

        return $users;
    }

    /**
     * Seed meter readings for assets with meters.
     * Must be after users are created (for recorded_by foreign key).
     */
    protected function seedMeterReadings($assets, $users)
    {
        // A01: Port main engine - cumulative hours 1200, aligned with P01/P04 baseline
        MeterReading::create([
            'asset_id' => $assets[0]->id,
            'cumulative_hours' => 1200.00,
            'reading_date' => '2026-11-26',
            'recorded_by' => $users[0]->id, // Chief Engineer
        ]);

        // A05: Generator set - cumulative hours 850, aligned with P02/P06 baseline
        MeterReading::create([
            'asset_id' => $assets[4]->id,
            'cumulative_hours' => 850.00,
            'reading_date' => '2026-11-26',
            'recorded_by' => $users[0]->id, // Chief Engineer
        ]);

        // A09: Sea-water cooling pump - cumulative hours 500
        MeterReading::create([
            'asset_id' => $assets[8]->id,
            'cumulative_hours' => 500.00,
            'reading_date' => '2026-11-26',
            'recorded_by' => $users[0]->id, // Chief Engineer
        ]);
    }

    /**
     * Seed initial audit events.
     */
    protected function seedAuditEvents($users)
    {
        AuditEvent::create([
            'user_id' => $users[0]->id,
            'target_type' => 'system',
            'target_id' => null,
            'action' => 'seed',
            'change_details' => 'Initial database seed data populated',
        ]);
    }
}
