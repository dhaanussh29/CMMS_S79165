@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Work Order Details</h1>
        <p class="text-muted mb-0">Information for Work Order #{{ $workOrder->id }}.</p>
    </div>
    <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Work Orders
    </a>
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

<div class="card mb-3">
    <div class="card-header">
        <strong>Work Order #{{ $workOrder->id }}</strong>
    </div>
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <th style="width: 220px;">Maintenance Plan</th>
                    <td>{{ $workOrder->plan->plan_code ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Asset</th>
                    <td>
                        @if($workOrder->asset)
                            {{ $workOrder->asset->asset_code }} - {{ $workOrder->asset->name }}
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>State</th>
                    <td>
                        @if($workOrder->state === 'open')
                            <span class="badge bg-secondary">Open</span>
                        @elseif($workOrder->state === 'in_progress')
                            <span class="badge bg-primary">In Progress</span>
                        @elseif($workOrder->state === 'submitted')
                            <span class="badge bg-warning text-dark">Submitted</span>
                        @elseif($workOrder->state === 'closed')
                            <span class="badge bg-success">Closed</span>
                        @else
                            <span class="badge bg-dark">{{ ucfirst($workOrder->state) }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Assigned Technician</th>
                    <td>{{ $workOrder->technician->name ?? 'Unassigned' }}</td>
                </tr>
                <tr>
                    <th>Actual Completion</th>
                    <td>
                        @if($workOrder->actual_completion_date)
                            {{ \Carbon\Carbon::parse($workOrder->actual_completion_date)->format('d M Y') }}
                            @if(!is_null($workOrder->actual_completion_hours))
                                , {{ number_format($workOrder->actual_completion_hours, 1) }} h
                            @endif
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Submission Date</th>
                    <td>{{ $workOrder->submission_date ? \Carbon\Carbon::parse($workOrder->submission_date)->format('d M Y H:i') : '—' }}</td>
                </tr>
                <tr>
                    <th>Approval Date</th>
                    <td>{{ $workOrder->approval_date ? \Carbon\Carbon::parse($workOrder->approval_date)->format('d M Y H:i') : '—' }}</td>
                </tr>
                <tr>
                    <th>Return Reason</th>
                    <td>{{ $workOrder->return_reason ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Evidence Notes</th>
                    <td>{{ $workOrder->evidence_notes ?? '—' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->isChiefEngineer() && $workOrder->state === 'submitted')
    <div class="card">
        <div class="card-header">Actions</div>
        <div class="card-body">
            <form action="{{ route('work-orders.close', $workOrder->id) }}" method="POST" class="mb-3" onsubmit="return confirm('Approve and close this work order?')">
                @csrf
                <button type="submit" class="btn btn-success">Approve &amp; Close</button>
            </form>

            <form action="{{ route('work-orders.return', $workOrder->id) }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label required">Return Reason</label>
                    <textarea name="return_reason" class="form-control @error('return_reason') is-invalid @enderror" rows="2" required></textarea>
                    @error('return_reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-warning">Return to In Progress</button>
            </form>
        </div>
    </div>
@endif
@endsection
