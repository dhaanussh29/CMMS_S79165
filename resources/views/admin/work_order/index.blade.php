@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Work Order Management</h1>
        <p class="text-muted mb-0">Track and manage maintenance work orders.</p>
    </div>
    <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Create Work Order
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
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Asset</th>
                        <th>State</th>
                        <th>Technician</th>
                        <th>Completion</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($workOrders as $wo)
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
                        <td>{{ $wo->technician ? $wo->technician->name : 'Unassigned' }}</td>
                        <td>
                            @if(!is_null($wo->actual_completion_date))
                                {{ \Carbon\Carbon::parse($wo->actual_completion_date)->format('d M Y') . ', ' . number_format($wo->actual_completion_hours, 1) . 'h' }}
                            @else
                                <span title="Not yet completed">—</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('work-orders.show', $wo->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            @if(auth()->user()->isChiefEngineer() && $wo->state === 'submitted')
                                <form action="{{ route('work-orders.return', $wo->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to return this work order?')">
                                    @csrf
                                    <input type="hidden" name="return_reason" value="Returned by Chief Engineer">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Return to In Progress</button>
                                </form>
                                <form action="{{ route('work-orders.close', $wo->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Approve and close this work order?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Approve &amp; Close</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
