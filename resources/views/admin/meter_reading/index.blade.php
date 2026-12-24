@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Meter Readings</h1>
        <p class="text-muted mb-0">Record and track equipment meter readings.</p>
    </div>
    <a href="{{ route('meter-readings.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Record New Reading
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
                        <th>Asset</th>
                        <th>Cumulative Hours</th>
                        <th>Reading Date</th>
                        <th>Recorded By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($readings as $reading)
                    <tr>
                        <td>{{ $reading->asset->asset_code . ' - ' . $reading->asset->name . ' (' . $reading->asset->vessel->name . ')' }}</td>
                        <td>{{ $reading->cumulative_hours }}h</td>
                        <td>{{ \Carbon\Carbon::parse($reading->reading_date)->format('d M Y') }}</td>
                        <td>{{ $reading->user ? $reading->user->name : 'N/A' }}</td>
                        <td class="text-end">
                            @if(auth()->user()->isChiefEngineer())
                                <a href="{{ route('meter-readings.show', $reading->id) }}" class="btn btn-sm btn-outline-primary">View</a>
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
