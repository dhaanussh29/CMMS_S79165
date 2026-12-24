@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $vessels->count() }}</h3>
                    <p>Total Vessels</p>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa fa-ship"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $activeMaintenancePlans->count() }}</h3>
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
                    <h3>{{ $openWorkOrders + $inProgressWorkOrders }}</h3>
                    <p>Open / In Progress</p>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa fa-clipboard-list"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $submittedWorkOrders }}</h3>
                    <p>Submitted for Approval</p>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fa fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-clipboard-list me-2"></i>Work Order Summary
            </div>
            <div class="card-body">
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Open</span>
                    <span class="badge bg-secondary">{{ $openWorkOrders }}</span>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">In Progress</span>
                    <span class="badge bg-primary">{{ $inProgressWorkOrders }}</span>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Submitted</span>
                    <span class="badge bg-warning text-dark">{{ $submittedWorkOrders }}</span>
                </div>
                <div class="d-flex justify-between">
                    <span class="text-muted small">Closed</span>
                    <span class="badge bg-success">{{ $closedWorkOrders }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-box me-2"></i>Asset Status
            </div>
            <div class="card-body">
                @php
                    $allAssets = App\Models\Asset::all();
                @endphp
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Total Assets</span>
                    <span class="badge bg-primary">{{ $allAssets->count() }}</span>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Operational</span>
                    <span class="badge bg-success">{{ $allAssets->where('service_status', 'Operational')->count() }}</span>
                </div>
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Under Maintenance</span>
                    <span class="badge bg-warning text-dark">{{ $allAssets->where('service_status', 'Under Maintenance')->count() }}</span>
                </div>
                <div class="d-flex justify-between">
                    <span class="text-muted small">Out of Service</span>
                    <span class="badge bg-danger">{{ $allAssets->where('service_status', 'Out of Service')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-exclamation-triangle me-2"></i>Spare Part Alerts
            </div>
            <div class="card-body">
                <div class="d-flex justify-between mb-2">
                    <span class="text-muted small">Low Stock Items</span>
                    <span class="badge bg-warning text-dark">{{ $lowStockItems->count() }}</span>
                </div>
                <div class="d-flex justify-between">
                    <span class="text-muted small">Out of Stock Items</span>
                    <span class="badge bg-danger">{{ $outOfStockItems->count() }}</span>
                </div>
                @if($lowStockItems->isNotEmpty())
                    <div class="mt-3">
                        <small class="text-muted d-block mb-2">Items needing attention:</small>
                        <ul class="list-unstyled mb-0">
                            @foreach($lowStockItems->take(5) as $item)
                                <li class="d-flex justify-between small">
                                    <span>{{ $item->spare_code }}</span>
                                    <span class="badge bg-warning text-dark">{{ $item->current_stock }} / {{ $item->reorder_level }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <p class="text-muted small mb-0">All items adequately stocked.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa fa-clipboard me-2"></i>Recent Work Orders</span>
                <a href="{{ route('work-orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>Asset</th>
                                <th>State</th>
                                <th>Technician</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentWorkOrders as $wo)
                                <tr>
                                    <td>{{ $wo->plan->plan_code ?? '—' }}</td>
                                    <td>{{ $wo->asset ? $wo->asset->asset_code : '—' }}</td>
                                    <td>
                                        <span class="badge
                                            @if($wo->state === 'open') bg-secondary
                                            @elseif($wo->state === 'in_progress') bg-primary
                                            @elseif($wo->state === 'submitted') bg-warning text-dark
                                            @elseif($wo->state === 'closed') bg-success
                                            @endif
                                       ">{{ ucfirst(str_replace('_', ' ', $wo->state)) }}</span>
                                    </td>
                                    <td>{{ $wo->technician->name ?? 'Unassigned' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No work orders</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-calendar me-2"></i>Active Maintenance Plans
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>Asset</th>
                                <th>Trigger</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeMaintenancePlans as $plan)
                                <tr>
                                    <td>{{ $plan->plan_code }}</td>
                                    <td>{{ $plan->asset->asset_code ?? '—' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $plan->trigger_type)) }}</td>
                                    <td>
                                        @php
                                            $status = strtoupper($plan->getDueStatus());
                                        @endphp
                                        <span class="badge
                                            @if($status === 'OVERDUE') bg-danger
                                            @elseif($status === 'DUE') bg-warning text-dark
                                            @elseif($status === 'NOT_DUE') bg-success
                                            @elseif($status === 'NO_BASELINE') bg-secondary
                                            @else bg-info
                                            @endif
                                       ">{{ $status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No active plans</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
