@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fa fa-trophy me-2"></i> Administrator Dashboard</h1>
            <p class="subtitle">System administration and user management</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-users me-2"></i>System Users
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <h4>Total Users</h4>
                        <h2>{{ $totalUsers }}</h2>
                        <small class="text-muted">Registered accounts</small>
                    </div>
                    <div class="col-6">
                        <h4>Role Distribution</h4>
                        <ul class="list-unstyled mb-0">
                            <li><span class="badge bg-primary">Chief Engineer:</span> {{ $chiefEngineerCount }}</li>
                            <li><span class="badge bg-info">Technician:</span> {{ $technicianCount }}</li>
                            <li><span class="badge bg-secondary">Viewer:</span> {{ $viewerCount }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-database me-2"></i>System Overview
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <h4>Assets</h4>
                        <h2>{{ $totalAssets }}</h2>
                        <small class="text-muted">Total registered assets</small>
                    </div>
                    <div class="col-6">
                        <h4>Maintenance Plans</h4>
                        <h2>{{ $totalMaintenancePlans }}</h2>
                        <small class="text-muted">Active maintenance schedules</small>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <h4>Work Orders</h4>
                        <h2>{{ $totalWorkOrders }}</h2>
                        <small class="text-muted">Total work orders</small>
                    </div>
                    <div class="col-6">
                        <h4>Pending</h4>
                        <h2>{{ $pendingWorkOrders }}</h2>
                        <small class="text-muted">Open work orders</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-exclamation-triangle me-2"></i>Spare Parts Status
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <h4>Low Stock</h4>
                        <h2 class="text-warning">{{ $lowStockSpareParts }}</h2>
                        <small class="text-muted">Items at or below reorder level</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-clock me-2"></i>Recent Activity
            </div>
            <div class="card-body">
                @if($recentActivities->isNotEmpty())
                    <ul class="list-unstyled mb-0">
                        @foreach($recentActivities as $activity)
                            <li class="py-2 border-bottom small">
                                <span class="text-muted me-2">{{ $activity->timestamp->diffForHum() }}</span>
                                <span>{{ substr($activity->action, 0, 20) }}</span>
                                <span class="text-muted">{{ $activity->change_details ?? '—' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">No recent activity.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->isSystemAdministrator())
<div class="row">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-cog me-2"></i>Administrator Controls
            </div>
            <div class="card-body">
                <a href="{{ route('admin.users') }}" class="btn btn-primary me-2">
                    <i class="fa fa-user me-1"></i>Manage Users
                </a>
                <a href="{{ route('admin.activity') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-history me-1"></i>Activity Log
                </a>
            </div>
        </div>
    </div>
</div>
@endif
</div>
@endsection