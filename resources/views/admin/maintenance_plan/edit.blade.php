@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Edit Maintenance Plan</h1>
        <p class="text-muted mb-0">Update maintenance schedule for {{ $maintenancePlan->plan_code }}.</p>
    </div>
    <a href="{{ route('maintenance-plans.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Plans
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>{{ $maintenancePlan->plan_code . ': Edit' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('maintenance-plans.update', $maintenancePlan->id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label required">Asset</label>
                        <select name="asset_id" class="form-select @error('asset_id') is-invalid @enderror" required>
                            <option value="">Select Asset</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" {{ $asset->id == $maintenancePlan->asset_id ? 'selected' : '' }}>{{ $asset->asset_code . ' - ' . $asset->name . ' (' . $asset->vessel->name . ')' }}</option>
                            @endforeach
                        </select>
                        @error('asset_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Plan Code</label>
                        <input type="text" name="plan_code" class="form-control @error('plan_code') is-invalid @enderror" value="{{ $maintenancePlan->plan_code }}" required>
                        @error('plan_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Trigger Type</label>
                        <select name="trigger_type" class="form-select @error('trigger_type') is-invalid @enderror" required>
                            <option value="calendar" {{ $maintenancePlan->trigger_type == 'calendar' ? 'selected' : '' }}>Calendar</option>
                            <option value="running_hour" {{ $maintenancePlan->trigger_type == 'running_hour' ? 'selected' : '' }}>Running Hour</option>
                            <option value="dual" {{ $maintenancePlan->trigger_type == 'dual' ? 'selected' : '' }}>Dual-Trigger</option>
                        </select>
                        @error('trigger_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Interval Days</label>
                            <input type="number" name="interval_days" class="form-control @error('interval_days') is-invalid @enderror" min="0" value="{{ $maintenancePlan->interval_days }}">
                            @error('interval_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Interval Hours</label>
                            <input type="number" name="interval_hours" class="form-control @error('interval_hours') is-invalid @enderror" min="0" value="{{ $maintenancePlan->interval_hours }}">
                            @error('interval_hours')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Completion Date</label>
                        <input type="date" name="last_completion_date" class="form-control @error('last_completion_date') is-invalid @enderror" value="{{ $maintenancePlan->last_completion_date?->format('Y-m-d') }}">
                        @error('last_completion_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Completion Hours</label>
                        <input type="number" step="0.01" name="last_completion_hours" class="form-control @error('last_completion_hours') is-invalid @enderror" min="0" value="{{ $maintenancePlan->last_completion_hours }}">
                        @error('last_completion_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input @if($maintenancePlan->is_active) checked @endif" id="is_active">
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Plan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
