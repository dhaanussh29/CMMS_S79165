@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fa fa-history me-2"></i> Activity Monitoring</h1>
        </div>
    </div>
</div>

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-header">
                <i class="fa fa-list me-2"></i> Recent System Activities
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Record ID</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($activities->isNotEmpty())
                                @foreach($activities as $activity)
                                <tr>
                                    <td class="small">{{ $activity->timestamp->format('Y-m-d H:i') }}</td>
                                    <td class="small">{{ $activity->user ? $activity->user->name : 'System' }}</td>
                                    <td class="small">
                                        @if($activity->user)
                                            <span class="badge
                                                @if($activity->user->role === 'chief_engineer') bg-primary
                                                @elseif($activity->user->role === 'technician') bg-info
                                                @elseif($activity->user->role === 'viewer') bg-secondary
                                                @elseif($activity->user->role === 'system_administrator') bg-warning
                                                @endif
                                            ">{{ ucfirst(str_replace('_', ' ', $activity->user->role)) }}</span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        @php
                                            $action = $activity->action;
                                            if (str_contains($action, 'login')) {
                                                echo 'Login';
                                            } elseif (str_contains($action, 'logout')) {
                                                echo 'Logout';
                                            } elseif (str_contains($action, 'create')) {
                                                echo 'Created';
                                            } elseif (str_contains($action, 'update')) {
                                                echo 'Updated';
                                            } elseif (str_contains($action, 'delete')) {
                                                echo 'Deleted';
                                            } elseif (str_contains($action, 'issue')) {
                                                echo 'Issued';
                                            } elseif (str_contains($action, 'return')) {
                                                echo 'Returned';
                                            } elseif (str_contains($action, 'approve')) {
                                                echo 'Approved';
                                            } else {
                                                echo substr($action, 0, 25);
                                            }
                                        @endphp>
                                    </td>
                                    <td class="small">
                                        @php
                                            $targetType = $activity->target_type;
                                            if ($targetType === 'App\Models\Asset') {
                                                echo 'Asset';
                                            } elseif ($targetType === 'App\Models\WorkOrder') {
                                                echo 'Work Order';
                                            } elseif ($targetType === 'App\Models\MaintenancePlan') {
                                                echo 'Maintenance Plan';
                                            } elseif ($targetType === 'App\Models\SpareItem') {
                                                echo 'Spare Part';
                                            } elseif ($targetType === 'App\Models\User') {
                                                echo 'User';
                                            } else {
                                                echo ucfirst(str_replace('App\Models\\', '', $targetType));
                                            }
                                        @endphp>
                                    </td>
                                    <td class="small">{{ $activity->target_id ?? '—' }}</td>
                                    <td class="small text-muted">
                                        @php
                                            $details = $activity->change_details;
                                            if ($details) {
                                                echo substr($details, 0, 100);
                                            }
                                        @endphp>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No activity records found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection