<?php

namespace App\Http\Controllers;

use App\Models\MaintenancePlan;
use App\Models\SpareItem;
use App\Models\Vessel;
use App\Models\WorkOrder;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Chief Engineer dashboard.
     *
     * @return Response
     */
    public function index()
    {
        $vessels = Vessel::all();
        $workOrders = WorkOrder::with('plan', 'asset')->get();
        $spareItems = SpareItem::all();
        $recentWorkOrders = WorkOrder::with(['plan', 'asset', 'technician'])
            ->latest('id')
            ->take(5)
            ->get();
        $activeMaintenancePlans = MaintenancePlan::where('is_active', true)->get();
        $openWorkOrders = $workOrders->where('state', 'open')->count();
        $inProgressWorkOrders = $workOrders->where('state', 'in_progress')->count();
        $submittedWorkOrders = $workOrders->where('state', 'submitted')->count();
        $closedWorkOrders = $workOrders->where('state', 'closed')->count();
        $lowStockItems = $spareItems->filter(fn ($item) => $item->current_stock <= $item->reorder_level);
        $outOfStockItems = $spareItems->filter(fn ($item) => $item->current_stock <= 0);

        return view('admin.dashboard', compact(
            'vessels', 'workOrders', 'spareItems', 'recentWorkOrders', 'activeMaintenancePlans',
            'openWorkOrders', 'inProgressWorkOrders', 'submittedWorkOrders', 'closedWorkOrders',
            'lowStockItems', 'outOfStockItems'
        ));
    }

    /**
     * Technician dashboard.
     *
     * @return Response
     */
    public function technicianDashboard()
    {
        $user = auth()->user();
        $workOrders = WorkOrder::where('assigned_technician', $user->id)->get();

        $spareItems = SpareItem::all();

        return view('technician.dashboard', compact('workOrders', 'spareItems'));
    }

    /**
     * Viewer dashboard.
     *
     * @return Response
     */
    public function viewerDashboard()
    {
        $vessels = Vessel::all();
        $plans = MaintenancePlan::with('asset')->get();
        $workOrders = WorkOrder::with('plan', 'asset')->get();
        $spareItems = SpareItem::all();

        return view('viewer.dashboard', compact('vessels', 'plans', 'workOrders', 'spareItems'));
    }
}
