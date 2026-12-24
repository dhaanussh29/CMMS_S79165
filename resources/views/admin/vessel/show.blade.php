@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Vessel Details</h1>
        <p class="text-muted mb-0">Information for {{ $vessel->name }}.</p>
    </div>
    <a href="{{ route('vessels.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Vessels
    </a>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $vessel->name }}</dd>
            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9">{{ $vessel->description }}</dd>
            <dt class="col-sm-3">Home Port</dt>
            <dd class="col-sm-9">{{ $vessel->home_port }}</dd>
            <dt class="col-sm-3">IMO Number</dt>
            <dd class="col-sm-9">{{ $vessel->imo_number }}</dd>
            <dt class="col-sm-3">Classification Society</dt>
            <dd class="col-sm-9">{{ $vessel->classification_society }}</dd>
        </dl>
    </div>
</div>

<div class="mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa fa-box me-2"></i>Assets</span>
        </div>
        <div class="card-body">
            <p class="text-muted">This vessel has {{ $vessel->assets->count() }} asset(s).</p>
            @if($vessel->assets->count() > 0)
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Subsystem</th>
                        <th>Criticality</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vessel->assets as $asset)
                    <tr>
                        <td>{{ $asset->asset_code }}</td>
                        <td>{{ $asset->name }}</td>
                        <td>{{ $asset->subsystem }}</td>
                        <td>
                            @if($asset->criticality == 'High')
                                <span class="badge bg-danger">High</span>
                            @elseif($asset->criticality == 'Critical')
                                <span class="badge bg-dark">Critical</span>
                            @elseif($asset->criticality == 'Medium')
                                <span class="badge bg-warning text-dark">Medium</span>
                            @else
                                <span class="badge bg-success">Low</span>
                            @endif
                        </td>
                        <td>
                            @if($asset->service_status == 'Operational')
                                <span class="badge bg-success">Operational</span>
                            @elseif($asset->service_status == 'Out of Service')
                                <span class="badge bg-danger">Out of Service</span>
                            @else
                                <span class="badge bg-warning text-dark">Under Maintenance</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
