@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Maintenance Plans</h1>
        <p class="text-muted mb-0">Manage maintenance scheduling for all assets.</p>
    </div>
    <a href="{{ route('maintenance-plans.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Plan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <input type="text" name="search" id="planSearch" class="form-control" placeholder="Search by plan code or asset">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary w-100" id="planSearchBtn">Search</button>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-2">
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="trigger" class="form-control">
                    <option value="">All Triggers</option>
                    <option value="calendar">Calendar</option>
                    <option value="running_hour">Running Hour</option>
                    <option value="dual">Dual</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="asset_id" class="form-control">
                    <option value="">All Assets</option>
                    @foreach($vessels as $vessel)
                        <optgroup label="{{ $vessel->name }}">
                            @foreach($vessel->assets as $asset)
                                <option value="{{ $asset->id }}">{{ $asset->asset_code . ' - ' . $asset->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-sm btn-primary w-100" id="planFilterBtn">Filter</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Plan Code</th>
                        <th>Asset</th>
                        <th>Trigger Type</th>
                        <th>Interval</th>
                        <th>Last Completion</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($plans as $plan)
                    <tr>
                        <td>{{ $plan->plan_code }}</td>
                        <td>{{ $plan->asset->asset_code . ' - ' . $plan->asset->name }}</td>
                        <td>
                            @if($plan->trigger_type === 'calendar')
                                <span class="badge bg-primary">Calendar</span>
                            @elseif($plan->trigger_type === 'running_hour')
                                <span class="badge bg-info">Running Hour</span>
                            @elseif($plan->trigger_type === 'dual')
                                <span class="badge bg-warning text-dark">Dual</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->interval_days)
                                {{ $plan->interval_days }} days
                            @elseif($plan->interval_hours)
                                {{ $plan->interval_hours }} hours
                            @endif
                        </td>
                        <td>
                            @if($plan->last_completion_date)
                                {{ \Carbon\Carbon::parse($plan->last_completion_date)->format('d M Y') . ', ' . number_format($plan->last_completion_hours ?? 0, 1) . 'h' }}
                            @else
                                <span title="Not set">—</span>
                            @endif
                        </td>
                        <td>
                            @if($plan->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('maintenance-plans.edit', $plan->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @if(auth()->user()->isChiefEngineer())
                                <form action="{{ route('maintenance-plans.destroy', $plan->id) }}" method="POST" style="display:inline" onclick="return confirm('Are you sure you want to delete this plan?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $plans->links() }}
    </div>
</div>
</div>

<script>
    document.getElementById('planSearchBtn').addEventListener('click', function() {
        const search = document.getElementById('planSearch').value;
        const status = document.querySelector('select[name="status"]').value;
        const trigger = document.querySelector('select[name="trigger"]').value;
        const assetId = document.querySelector('select[name="asset_id"]').value;
        
        let params = '';
        if (search) params += '&search=' + encodeURIComponent(search);
        if (status) params += '&status=' + status;
        if (trigger) params += '&trigger=' + trigger;
        if (assetId) params += '&asset_id=' + assetId;
        
        if (params) {
            window.location.href = '{{ route('maintenance-plans.index') }}' + '?' + params.slice(1);
        }
    });

    document.getElementById('planFilterBtn').addEventListener('click', function() {
        const status = document.querySelector('select[name="status"]').value;
        const trigger = document.querySelector('select[name="trigger"]').value;
        const assetId = document.querySelector('select[name="asset_id"]').value;
        
        let params = '';
        if (status) params += '&status=' + status;
        if (trigger) params += '&trigger=' + trigger;
        if (assetId) params += '&asset_id=' + assetId;
        
        if (params) {
            window.location.href = '{{ route('maintenance-plans.index') }}' + '?' + params.slice(1);
        }
    });
</script>
@endsection
