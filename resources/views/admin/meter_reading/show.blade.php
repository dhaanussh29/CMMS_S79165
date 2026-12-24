@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Meter Reading Details</h1>
        <p class="text-muted mb-0">Information for reading #{{ $meterReading->id }}.</p>
    </div>
    <a href="{{ route('meter-readings.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Meter Readings
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Meter Reading Details</h4>
            </div>
            <div class="card-body">
                <p><strong>Asset:</strong> {{ $meterReading->asset->asset_code . ' - ' . $meterReading->asset->name . ' (' . $meterReading->asset->vessel->name . ')' }}</p>
                <p><strong>Cumulative Hours:</strong> {{ $meterReading->cumulative_hours }}h</p>
                <p><strong>Reading Date:</strong> {{ \Carbon\Carbon::parse($meterReading->reading_date)->format('d M Y') }}</p>
                <p><strong>Recorded By:</strong> {{ $meterReading->user ? $meterReading->user->name : 'N/A' }}</p>
                <hr>
                <small>Created: {{ \Carbon\Carbon::parse($meterReading->created_at)->format('d M Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
