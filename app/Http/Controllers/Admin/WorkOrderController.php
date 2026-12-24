<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenancePlan;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with('plan', 'asset', 'technician')->get();

        return view('admin.work_order.index', compact('workOrders'));
    }

    public function create()
    {
        $plans = MaintenancePlan::with('asset.vessel')->get();

        return view('admin.work_order.create', compact('plans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:maintenance_plans,id',
            'state' => 'required|in:open,in_progress,submitted,closed',
        ]);

        $plan = MaintenancePlan::findOrFail($validated['plan_id']);

        $duplicateExists = WorkOrder::where('plan_id', $plan->id)
            ->whereIn('state', ['open', 'in_progress', 'submitted'])
            ->exists();

        if ($duplicateExists) {
            return back()->withInput()->withErrors([
                'plan_id' => 'An active work order already exists for this maintenance plan.',
            ]);
        }

        $user = auth()->user();
        $data = $validated;
        $data['asset_id'] = $plan->asset_id;

        if ($user->isTechnician()) {
            $data['assigned_technician'] = $user->id;
        }

        WorkOrder::create($data);

        return redirect()->route('work-orders.index')->with('success', 'Work order created.');
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:maintenance_plans,id',
            'state' => 'required|in:open,in_progress,submitted,closed',
        ]);

        $plan = MaintenancePlan::findOrFail($validated['plan_id']);
        $validated['asset_id'] = $plan->asset_id;

        $workOrder->update($validated);

        return redirect()->route('work-orders.index')->with('success', 'Work order updated.');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $workOrder->delete();

        return redirect()->route('work-orders.index')->with('success', 'Work order deleted.');
    }

    public function show(WorkOrder $workOrder)
    {
        return view('admin.work_order.show', compact('workOrder'));
    }

    public function edit(WorkOrder $workOrder)
    {
        $plans = MaintenancePlan::all();

        return view('admin.work_order.edit', compact('workOrder', 'plans'));
    }

    /**
     * Update the work order state.
     */
    public function updateState(Request $request, WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'state' => 'required|in:open,in_progress,submitted,closed',
            'return_reason' => 'nullable|string',
        ]);

        $user = auth()->user();

        // Validate the state transition
        $result = $workOrder->transitionState($validated['state'], $user);

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        // Handle return reason if returning to in_progress
        if ($validated['state'] === 'in_progress' && $fromState = $workOrder->state !== 'in_progress') {
            $workOrder->return_reason = $validated['return_reason'] ?? 'No reason provided';
            $workOrder->save();
        }

        return back()->with('success', $result['message']);
    }

    /**
     * Start an assigned work order (technician).
     */
    public function start(WorkOrder $workOrder)
    {
        $user = auth()->user();

        if (! $user->isTechnician() || $workOrder->assigned_technician !== $user->id) {
            abort(403, 'You are not assigned to this work order.');
        }

        if ($workOrder->state !== 'open') {
            return back()->with('error', 'Only open work orders can be started.');
        }

        $result = $workOrder->transitionState('in_progress', $user);

        if ($result['success']) {
            return back()->with('success', 'Work order started. Status is now In Progress.');
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Submit a work order (technician).
     */
    public function submit(Request $request, WorkOrder $workOrder)
    {
        $user = auth()->user();

        if (! $user->isChiefEngineer() && $workOrder->assigned_technician !== $user->id) {
            abort(403, 'You are not assigned to this work order.');
        }

        if (! $workOrder->canBeSubmittedBy($user->id)) {
            return back()->with('error', 'You do not have permission to submit this work order.');
        }

        $validated = $request->validate([
            'actual_completion_date' => 'required|date',
            'actual_completion_hours' => 'required|numeric|min:0',
            'evidence_notes' => 'nullable|string',
        ]);

        $result = $workOrder->transitionState('submitted', $user);

        if ($result['success']) {
            $workOrder->actual_completion_date = $validated['actual_completion_date'];
            $workOrder->actual_completion_hours = $validated['actual_completion_hours'];
            if (array_key_exists('evidence_notes', $validated)) {
                $workOrder->evidence_notes = $validated['evidence_notes'];
            }
            $workOrder->save();

            return back()->with('success', 'Work order submitted successfully. Awaiting Chief Engineer approval.');
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Approve/close a work order (Chief Engineer).
     */
    public function close(WorkOrder $workOrder)
    {
        $user = auth()->user();

        if (! $workOrder->canBeClosedBy($user->id)) {
            return back()->with('error', 'Only Chief Engineer can close work orders.');
        }

        $result = $workOrder->transitionState('closed', $user);

        if ($result['success']) {
            return back()->with('success', 'Work order closed. Maintenance baseline updated.');
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Return a submitted work order to In Progress (Chief Engineer).
     */
    public function returnWo(WorkOrder $workOrder, Request $request)
    {
        $user = auth()->user();

        if (! $workOrder->canBeReturnedBy($user->id)) {
            return back()->with('error', 'Only Chief Engineer can return work orders.');
        }

        $validated = $request->validate([
            'return_reason' => 'required|string',
        ]);

        // Set the return reason and transition back to in_progress
        $workOrder->return_reason = $validated['return_reason'];
        $result = $workOrder->transitionState('in_progress', $user);

        if ($result['success']) {
            return back()->with('success', 'Work order returned to In Progress. Submission details preserved.');
        }

        return back()->with('error', $result['message']);
    }
}
