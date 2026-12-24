@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Record New Meter Reading</h1>
        <p class="text-muted mb-0">Log equipment meter readings for maintenance tracking.</p>
    </div>
    <a href="{{ route('meter-readings.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Meter Readings
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($lastReading)
    <div class="alert alert-info alert-dismissible fade show">
        <p>Previous reading for {{ $lastReading->asset->asset_code . ' - ' . $lastReading->asset->name }}:
            {{ $lastReading->cumulative_hours }}h on {{ \Carbon\Carbon::parse($lastReading->reading_date)->format('d M Y') }}
        </p>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>{{ $title ?? 'Record New Meter Reading' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('meter-readings.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">Asset</label>
                        <select name="asset_id" class="form-control @error('asset_id') is-invalid @enderror" required>
                            <option value="">Select Asset</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}" {{ $asset->id == old('asset_id') ? 'selected' : '' }}>{{ $asset->asset_code . ' - ' . $asset->name . ' (' . $asset->vessel->name . ')' }}</option>
                            @endforeach
                        </select>
                        @error('asset_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Cumulative Hours</label>
                        <input type="number" step="0.01" name="cumulative_hours" class="form-control @error('cumulative_hours') is-invalid @enderror" min="0" required>
                        @error('cumulative_hours')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Reading Date</label>
                        <input type="date" name="reading_date" class="form-control @error('reading_date') is-invalid @enderror" required>
                        @error('reading_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Record Reading</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
