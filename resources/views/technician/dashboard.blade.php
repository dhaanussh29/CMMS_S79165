@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $workOrders->count() }}</h3>
                    <p>My Work Orders</p>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa fa-clipboard-list"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $workOrders->where('state', 'closed')->count() }}</h3>
                    <p>Completed Tasks</p>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $workOrders->where('state', 'in_progress')->count() }}</h3>
                    <p>In Progress</p>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fa fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-white">
            <div class="card-body">
                <div class="stat-info">
                    <h3>{{ $workOrders->where('state', 'submitted')->count() }}</h3>
                    <p>Pending Submission</p>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa fa-hourglass-end"></i>
                </div>
            </div>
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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-tasks me-2"></i>My Work Orders
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Plan</th>
                                <th>Asset</th>
                                <th>State</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $myWOs = App\Models\WorkOrder::where('assigned_technician', auth()->id())
                                    ->whereIn('state', ['open', 'in_progress'])
                                    ->with(['plan', 'asset'])
                                    ->latest('id')
                                    ->get();
                            @endphp
                            @if($myWOs->isNotEmpty())
                                @foreach($myWOs as $wo)
                                    <tr>
                                        <td>{{ $wo->plan->plan_code }}</td>
                                        <td>{{ $wo->asset->asset_code . ' - ' . $wo->asset->name }}</td>
                                        <td>
                                            @if($wo->state === 'open')
                                                <span class="badge bg-secondary">Open</span>
                                            @elseif($wo->state === 'in_progress')
                                                <span class="badge bg-primary">In Progress</span>
                                            @elseif($wo->state === 'submitted')
                                                <span class="badge bg-warning text-dark">Submitted</span>
                                            @elseif($wo->state === 'closed')
                                                <span class="badge bg-success">Closed</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($wo->state === 'open')
                                                <form action="{{ route('work-orders.start', $wo->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary">Start</button>
                                                </form>
                                            @elseif($wo->state === 'in_progress')
                                                <form action="{{ route('work-orders.submit', $wo->id) }}" method="POST" class="d-inline-flex flex-wrap align-items-center gap-1">
                                                    @csrf
                                                    <input type="date" name="actual_completion_date" class="form-control form-control-sm" style="width:140px" value="{{ old('actual_completion_date', now()->format('Y-m-d')) }}" required aria-label="Completion date">
                                                    <input type="number" step="0.01" min="0" name="actual_completion_hours" class="form-control form-control-sm" style="width:100px" placeholder="Hours" required aria-label="Completion hours">
                                                    <input type="text" name="evidence_notes" class="form-control form-control-sm" style="width:150px" placeholder="Evidence notes" aria-label="Evidence notes">
                                                    <button type="submit" class="btn btn-sm btn-success">Submit</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No work orders assigned</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-exclamation-triangle me-2"></i>Low Stock Items
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Current Stock</th>
                                <th>Reorder Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $lowStock = App\Models\SpareItem::whereColumn('current_stock', '<=', 'reorder_level')->get();
                            @endphp
                            @if($lowStock->isNotEmpty())
                                @foreach($lowStock as $item)
                                    <tr>
                                        <td>{{ $item->spare_code . ': ' . $item->description }}</td>
                                        <td>{{ $item->current_stock }} {{ $item->unit }}</td>
                                        <td>{{ $item->reorder_level }}</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">All items adequately stocked</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fa fa-user me-2"></i>Profile
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                <p><strong>Role:</strong> <span class="badge bg-info">{{ ucfirst(auth()->user()->role) }}</span></p>
                <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
