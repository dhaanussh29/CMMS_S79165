@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Edit Work Order #{{ $workOrder->id }}</h1>
        <p class="text-muted mb-0">Update work order details.</p>
    </div>
    <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Work Orders
    </a>
</div>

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

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('work-orders.update', $workOrder->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label required">Maintenance Plan</label>
                <select name="plan_id" class="form-select" required>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" @selected(old('plan_id', $workOrder->plan_id) == $plan->id)>
                            {{ $plan->plan_code }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label required">State</label>
                <select name="state" class="form-select" required>
                    @foreach(['open', 'in_progress', 'submitted', 'closed'] as $state)
                        <option value="{{ $state }}" @selected(old('state', $workOrder->state) === $state)>{{ ucfirst(str_replace('_', ' ', $state)) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Work Order</button>
        </form>
    </div>
</div>
@endsection
