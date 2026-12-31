<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenancePlan;
use App\Models\MeterReading;
use App\Models\SpareItem;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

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

    /**
     * Administrator dashboard.
     *
     * @return Response
     */
    public function adminDashboard()
    {
        // Total registered users
        $totalUsers = User::count();

        // Active and inactive accounts
        $activeUsers = User::where('role', '!=', 'system_administrator')
            ->whereNotNull('id')
            ->count();
        $inactiveUsers = User::where('role', '!=', 'system_administrator')
            ->whereNull('id')
            ->count();

        // Role counts
        $chiefEngineerCount = User::where('role', 'chief_engineer')->count();
        $technicianCount = User::where('role', 'technician')->count();
        $viewerCount = User::where('role', 'viewer')->count();

        // Total registered assets
        $totalAssets = Asset::count();

        // Total maintenance plans
        $totalMaintenancePlans = MaintenancePlan::count();

        // Total work orders
        $totalWorkOrders = WorkOrder::count();

        // Pending and completed work orders
        $pendingWorkOrders = WorkOrder::where('state', 'open')->count();
        $completedWorkOrders = WorkOrder::where('state', 'closed')->count();

        // Low-stock spare parts
        $lowStockSpareParts = SpareItem::whereColumn('current_stock', '<=', 'reorder_level')->count();

        // Recent user activities from audit logs
        $recentActivities = \App\Models\AuditEvent::latest('timestamp')
            ->take(10)
            ->get();

        return view('admin.admin_dashboard', compact(
            'totalUsers', 'activeUsers', 'inactiveUsers',
            'chiefEngineerCount', 'technicianCount', 'viewerCount',
            'totalAssets', 'totalMaintenancePlans', 'totalWorkOrders',
            'pendingWorkOrders', 'completedWorkOrders',
            'lowStockSpareParts',
            'recentActivities'
        ));
    }

    /**
     * Administrator: List all users.
     *
     * @return Response
     */
    public function adminUsers()
    {
        $users = User::latest('id')->get();

        return view('admin.admin_users', compact('users'));
    }

    /**
     * Administrator: Show create user form.
     *
     * @return Response
     */
    public function adminUserCreate()
    {
        return view('admin.admin_user_create');
    }

    /**
     * Administrator: Store a new user.
     *
     * @param  Request  $request
     * @return Response
     */
    public function adminUserStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['chief_engineer', 'technician', 'viewer', 'system_administrator'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    /**
     * Administrator: Show edit user form.
     *
     * @param  int  $id
     * @return Response
     */
    public function adminUserEdit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.admin_user_edit', compact('user'));
    }

    /**
     * Administrator: Update user.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */
    public function adminUserUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes|required', 'string', 'email:max:255',
                Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'sometimes|nullable|string|min:8|confirmed',
            'role' => ['sometimes', 'required', Rule::in(['chief_engineer', 'technician', 'viewer', 'system_administrator'])],
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    /**
     * Administrator: Toggle user active/inactive status.
     *
     * @param  int  $id
     * @return Response
     */
    public function adminUserToggle($id)
    {
        $user = User::findOrFail($id);

        // Prevent removing the last system administrator
        $adminCount = User::where('role', 'system_administrator')->count();

        if ($user->role === 'system_administrator' && $adminCount <= 1) {
            return redirect()->route('admin.users')
                ->with('error', 'Cannot deactivate the last system administrator.');
        }

        return redirect()->route('admin.users')
            ->with('info', 'User ' . $user->name . ' (' . $user->email . ') role: ' . $user->role);
    }

    /**
     * Administrator: Reset user password.
     *
     * @param  int  $id
     * @return Response
     */
    public function adminUserResetPassword($id)
    {
        $user = User::findOrFail($id);

        $user->password = Hash::make('TempPassword123!');
        $user->save();

        return redirect()->route('admin.users')
            ->with('success', 'Password reset for ' . $user->name . '. Temporary password: TempPassword123!');
    }

    /**
     * Administrator: Show activity monitoring page.
     *
     * @return Response
     */
    public function adminActivity()
    {
        $activities = \App\Models\AuditEvent::latest('timestamp')
            ->take(50)
            ->get();

        return view('admin.admin_activity', compact('activities'));
    }