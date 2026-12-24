@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ App\Models\Asset::count() }}</h3>
                    <p>Total Assets</p>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa fa-box"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ App\Models\MaintenancePlan::where('is_active', true)->count() }}</h3>
                    <p>Active Plans</p>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ App\Models\WorkOrder::where('state', 'open')->count() }}</h3>
                    <p>Open Work Orders</p>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="fa fa-clock"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ App\Models\WorkOrder::where('state', 'submitted')->count() }}</h3>
                    <p>Submitted WO</p>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-ship me-2"></i>Vessels
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    @php
                        $vessels = App\Models\Vessel::with('assets')->get();
                    @endphp
                    @foreach($vessels as $vessel)
                        <li class="d-flex justify-between py-2 border-bottom">
                            <span>{{ $vessel->name }}</span>
                            <span class="badge bg-primary">{{ $vessel->assets->count() }} assets</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-calendar me-2"></i>Maintenance Plans
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    @php
                        $plans = App\Models\MaintenancePlan::with('asset.vessel')->get();
                    @endphp
                    @foreach($plans as $plan)
                        <li class="d-flex justify-between py-2 border-bottom">
                            <span>{{ $plan->plan_code }} - {{ $plan->asset->asset_code }}</span>
                            <span class="badge
                                @php $status = strtoupper($plan->getDueStatus()); @endphp
                                @if($status === 'OVERDUE') bg-danger
                                @elseif($status === 'DUE') bg-warning text-dark
                                @elseif($status === 'NOT_DUE') bg-success
                                @elseif($status === 'NO_BASELINE') bg-secondary
                                @else bg-info
                                @endif
                            ">{{ $status }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-chart-bar me-2"></i>Work Orders State Summary
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-2">
                        <p class="text-muted small mb-1">Open</p>
                        <span class="badge bg-secondary">{{ App\Models\WorkOrder::where('state', 'open')->count() }}</span>
                    </div>
                    <div class="col-6 mb-2">
                        <p class="text-muted small mb-1">In Progress</p>
                        <span class="badge bg-primary">{{ App\Models\WorkOrder::where('state', 'in_progress')->count() }}</span>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">Submitted</p>
                        <span class="badge bg-warning text-dark">{{ App\Models\WorkOrder::where('state', 'submitted')->count() }}</span>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">Closed</p>
                        <span class="badge bg-success">{{ App\Models\WorkOrder::where('state', 'closed')->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-box me-2"></i>Spare Inventory
            </div>
            <div class="card-body">
                @php
                    $lowStockItems = App\Models\SpareItem::whereColumn('current_stock', '<=', 'reorder_level')->get();
                @endphp
                @if($lowStockItems->isNotEmpty())
                    <p class="text-muted small mb-2">Low Stock: {{ count($lowStockItems) }}</p>
                    <ul class="list-unstyled mb-3">
                        @foreach($lowStockItems as $item)
                            <li class="small">{{ $item->spare_code . ': ' . $item->description }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small mb-0">All items adequately stocked</p>
                @endif

                @php
                    $outOfStockItems = App\Models\SpareItem::where('current_stock', '=', 0)->get();
                @endphp
                @if($outOfStockItems->isNotEmpty())
                    <p class="text-muted small mb-2">Out of Stock: {{ count($outOfStockItems) }}</p>
                    <ul class="list-unstyled mb-0">
                        @foreach($outOfStockItems as $item)
                            <li class="small">{{ $item->spare_code . ': ' . $item->description }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small mb-0">All items adequately stocked</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
