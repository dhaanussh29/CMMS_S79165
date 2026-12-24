@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Maintenance Plan Details</h1>
        <p class="text-muted mb-0">Information for {{ $maintenancePlan->plan_code }}.</p>
    </div>
    <a href="{{ route('maintenance-plans.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Plans
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>{{ $maintenancePlan->plan_code . ': ' . $maintenancePlan->trigger_type . ' Plan' }}</h4>
            </div>
            <div class="card-body">
                <p><strong>Plan Code:</strong> {{ $maintenancePlan->plan_code }}</p>
                <p><strong>Asset:</strong> {{ $maintenancePlan->asset->asset_code . ' - ' . $maintenancePlan->asset->name . ' (' . $maintenancePlan->asset->vessel->name . ')' }}</p>
                <p><strong>Trigger Type:</strong>
                    @if($maintenancePlan->trigger_type === 'calendar')
                        <span class="badge bg-primary">Calendar</span>
                    @elseif($maintenancePlan->trigger_type === 'running_hour')
                        <span class="badge bg-info">Running Hour</span>
                    @elseif($maintenancePlan->trigger_type === 'dual')
                        <span class="badge bg-warning text-dark">Dual-Trigger</span>
                    @endif
                </p>
                <p><strong>Interval Days:</strong> {{ $maintenancePlan->interval_days ?? 'N/A' }}</p>
                <p><strong>Interval Hours:</strong> {{ $maintenancePlan->interval_hours ?? 'N/A' }}</p>
                <p><strong>Last Completion Date:</strong> {{ $maintenancePlan->last_completion_date ?? 'Not set' }}</p>
                <p><strong>Last Completion Hours:</strong> {{ number_format($maintenancePlan->last_completion_hours ?? 0, 2) }}</p>
                <p><strong>Status:</strong>
                    @if($maintenancePlan->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </p>
                @php
                    $dueStatus = strtoupper($maintenancePlan->getDueStatus());
                @endphp
                <p><strong>Due Status:</strong>
                    <span class="badge
                        @if($dueStatus === 'OVERDUE') bg-danger
                        @elseif($dueStatus === 'DUE') bg-warning text-dark
                        @elseif($dueStatus === 'NOT_DUE') bg-success
                        @elseif($dueStatus === 'NO_BASELINE') bg-secondary
                        @else bg-info
                        @endif
                    ">{{ $dueStatus }}</span>
                </p>
                <hr>
                <small>Created: {{ \Carbon\Carbon::parse($maintenancePlan->created_at)->format('d M Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
