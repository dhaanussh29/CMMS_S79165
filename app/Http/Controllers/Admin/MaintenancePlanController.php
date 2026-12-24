<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\MaintenancePlan;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MaintenancePlanController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenancePlan::query();

        if ($request->filled('search')) {
            $query->whereHas('asset', function ($q) {
                $q->where('asset_code', 'like', '%'.$request->search.'%')
                    ->orWhere('name', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('trigger')) {
            $query->where('trigger_type', $request->trigger);
        }

        if ($request->filled('asset_id')) {
            $query->where('asset_id', $request->asset_id);
        }

        $plans = $query->paginate(10);

        $vessels = Vessel::all();

        return view('admin.maintenance_plan.index', compact('plans', 'vessels'));
    }

    public function create()
    {
        $assets = Asset::with('vessel')->get();

        return view('admin.maintenance_plan.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePlanRequest($request);

        MaintenancePlan::create($validated);

        return redirect()->route('maintenance-plans.index')->with('success', 'Maintenance plan created successfully.');
    }

    public function show(MaintenancePlan $maintenancePlan)
    {
        return view('admin.maintenance_plan.show', compact('maintenancePlan'));
    }

    public function edit(MaintenancePlan $maintenancePlan)
    {
        $assets = Asset::with('vessel')->get();

        return view('admin.maintenance_plan.edit', compact('maintenancePlan', 'assets'));
    }

    public function update(Request $request, MaintenancePlan $maintenancePlan)
    {
        $validated = $this->validatePlanRequest($request, $maintenancePlan);

        $maintenancePlan->update($validated);

        return redirect()->route('maintenance-plans.index')->with('success', 'Maintenance plan updated successfully.');
    }

    /**
     * Validate maintenance plan payload, including trigger/baseline rules.
     */
    private function validatePlanRequest(Request $request, ?MaintenancePlan $plan = null): array
    {
        $request->merge(['is_active' => $request->boolean('is_active')]);

        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'plan_code' => 'required|string|max:20|unique:maintenance_plans,plan_code'.($plan ? ','.$plan->id : ''),
            'trigger_type' => 'required|in:calendar,running_hour,dual',
            'interval_days' => 'nullable|integer|min:1',
            'interval_hours' => 'nullable|integer|min:1',
            'last_completion_date' => 'nullable|date',
            'last_completion_hours' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $errors = [];

        if (in_array($validated['trigger_type'], ['calendar', 'dual'], true) && empty($validated['interval_days'])) {
            $errors['interval_days'] = 'Interval days is required for this trigger type.';
        }

        if (in_array($validated['trigger_type'], ['running_hour', 'dual'], true) && empty($validated['interval_hours'])) {
            $errors['interval_hours'] = 'Interval hours is required for this trigger type.';
        }

        if (! empty($validated['is_active'])) {
            if (in_array($validated['trigger_type'], ['calendar', 'dual'], true) && ! $request->filled('last_completion_date')) {
                $errors['last_completion_date'] = 'Last completion date is required to activate this plan.';
            }

            if (in_array($validated['trigger_type'], ['running_hour', 'dual'], true) && ! $request->filled('last_completion_hours')) {
                $errors['last_completion_hours'] = 'Last completion hours is required to activate this plan.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $validated;
    }

    public function destroy(MaintenancePlan $maintenancePlan)
    {
        $maintenancePlan->delete();

        return redirect()->route('maintenance-plans.index')->with('success', 'Maintenance plan deleted.');
    }
}
