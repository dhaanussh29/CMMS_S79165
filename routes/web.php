<?php

use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\MaintenancePlanController;
use App\Http\Controllers\Admin\SparePartController;
use App\Http\Controllers\Admin\VesselController;
use App\Http\Controllers\Admin\WorkOrderController as AdminWorkOrderController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MeterReadingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public authentication routes, role-aware dashboard and role protected
| administrative, technician and viewer routes for SHIPYARD CMMS.
|
*/

// Public authentication routes
Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware(['auth'])->group(function () {

    // Role-aware dashboard
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        if ($role === 'chief_engineer') {
            return app(HomeController::class)->index();
        }

        if ($role === 'technician') {
            return app(HomeController::class)->technicianDashboard();
        }

        if ($role === 'viewer') {
            return app(HomeController::class)->viewerDashboard();
        }

        abort(403, 'Unauthorized role.');
    })->name('dashboard');

    // Chief Engineer administrative routes
    Route::middleware('role:chief_engineer')->group(function () {
        // Spare part reports/actions must be declared before the resource
        // show route so "low-stock"/"out-of-stock" are not captured as IDs.
        Route::get('/spare-parts/low-stock', [SparePartController::class, 'lowStock'])->name('spare-parts.low-stock');
        Route::get('/spare-parts/out-of-stock', [SparePartController::class, 'outOfStock'])->name('spare-parts.out-of-stock');
        Route::post('/spare-parts/{spareItem}/issue', [SparePartController::class, 'issueStock'])->name('spare-parts.issue-stock');
        Route::post('/spare-parts/{spareItem}/return', [SparePartController::class, 'returnStock'])->name('spare-parts.return-stock');
        Route::post('/spare-parts/{spareItem}/adjust', [SparePartController::class, 'adjustStock'])->name('spare-parts.adjust-stock');

        Route::resources([
            'vessels' => VesselController::class,
            'assets' => AssetController::class,
            'maintenance-plans' => MaintenancePlanController::class,
            'work-orders' => AdminWorkOrderController::class,
            'spare-parts' => SparePartController::class,
        ], [
            'parameters' => [
                'maintenance-plans' => 'maintenancePlan',
                'work-orders' => 'workOrder',
                'spare-parts' => 'spareItem',
            ],
        ]);

        // Work order lifecycle actions (Chief Engineer)
        Route::post('/work-orders/{workOrder}/return', [AdminWorkOrderController::class, 'returnWo'])->name('work-orders.return');
        Route::post('/work-orders/{workOrder}/close', [AdminWorkOrderController::class, 'close'])->name('work-orders.close');
        Route::post('/work-orders/{workOrder}/state', [AdminWorkOrderController::class, 'updateState'])->name('work-orders.update-state');

        // Meter readings
        Route::get('/meter-readings', [MeterReadingController::class, 'index'])->name('meter-readings.index');
        Route::get('/meter-readings/create', [MeterReadingController::class, 'create'])->name('meter-readings.create');
        Route::post('/meter-readings', [MeterReadingController::class, 'store'])->name('meter-readings.store');
        Route::get('/meter-readings/{meterReading}', [MeterReadingController::class, 'show'])->name('meter-readings.show');
    });

    // Technician routes
    Route::middleware('role:technician')->group(function () {
        Route::match(['get', 'post'], '/work-orders/{workOrder}/start', [AdminWorkOrderController::class, 'start'])->name('work-orders.start');
        Route::match(['get', 'post'], '/work-orders/{workOrder}/submit', [AdminWorkOrderController::class, 'submit'])->name('work-orders.submit');
    });

    // Viewer routes (read-only dashboard is served by the role-aware dashboard)
    Route::middleware('role:viewer')->group(function () {
        Route::get('/viewer/dashboard', [HomeController::class, 'viewerDashboard'])->name('viewer.dashboard');
    });

    // System Administrator routes
    Route::middleware('role:system_administrator')->group(function () {
        // Administrator dashboard
        Route::get('/admin/dashboard', [HomeController::class, 'adminDashboard'])->name('admin.dashboard');

        // User management routes
        Route::get('/admin/users', [HomeController::class, 'adminUsers'])->name('admin.users');
        Route::get('/admin/users/create', [HomeController::class, 'adminUserCreate'])->name('admin.user-create');
        Route::post('/admin/users', [HomeController::class, 'adminUserStore'])->name('admin.user-store');
        Route::get('/admin/users/{user}/edit', [HomeController::class, 'adminUserEdit'])->name('admin.user-edit');
        Route::put('/admin/users/{user}', [HomeController::class, 'adminUserUpdate'])->name('admin.user-update');
        Route::post('/admin/users/{user}/toggle', [HomeController::class, 'adminUserToggle'])->name('admin.user-toggle');
        Route::post('/admin/users/{user}/reset-password', [HomeController::class, 'adminUserResetPassword'])->name('admin.user-reset-password');

        // Activity monitoring
        Route::get('/admin/activity', [HomeController::class, 'adminActivity'])->name('admin.activity');
    });
});

// Home route
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');
