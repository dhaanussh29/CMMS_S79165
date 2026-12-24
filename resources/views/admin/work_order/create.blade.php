@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Create Work Order</h1>
        <p class="text-muted mb-0">Create a new work order from a maintenance plan.</p>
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
        <form method="POST" action="{{ route('work-orders.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label required">Maintenance Plan</label>
                <select name="plan_id" class="form-select @error('plan_id') is-invalid @enderror" required>
                    <option value="">-- Select Maintenance Plan --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" @selected(old('plan_id') == $plan->id)>
                            {{ $plan->plan_code }} - {{ $plan->asset->asset_code ?? '' }} {{ $plan->asset->name ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('plan_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <input type="hidden" name="state" value="open">

            <button type="submit" class="btn btn-primary">Create Work Order</button>
        </form>
    </div>
</div>
@endsection
