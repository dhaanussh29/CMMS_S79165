@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Asset Details</h1>
        <p class="text-muted mb-0">Information for {{ $asset->asset_code }}.</p>
    </div>
    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Assets
    </a>
</div>

<div class="card">
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Asset Code</dt>
            <dd class="col-sm-9">{{ $asset->asset_code }}</dd>
            <dt class="col-sm-3">Name</dt>
            <dd class="col-sm-9">{{ $asset->name }}</dd>
            <dt class="col-sm-3">Subsystem</dt>
            <dd class="col-sm-9">{{ $asset->subsystem }}</dd>
            <dt class="col-sm-3">Location</dt>
            <dd class="col-sm-9">{{ $asset->location }}</dd>
            <dt class="col-sm-3">Criticality</dt>
            <dd class="col-sm-9">
                @if($asset->criticality == 'High')
                    <span class="badge bg-danger">High</span>
                @elseif($asset->criticality == 'Critical')
                    <span class="badge bg-dark">Critical</span>
                @elseif($asset->criticality == 'Medium')
                    <span class="badge bg-warning text-dark">Medium</span>
                @else
                    <span class="badge bg-success">Low</span>
                @endif
            </dd>
            <dt class="col-sm-3">Service Status</dt>
            <dd class="col-sm-9">
                @if($asset->service_status == 'Operational')
                    <span class="badge bg-success">Operational</span>
                @elseif($asset->service_status == 'Out of Service')
                    <span class="badge bg-danger">Out of Service</span>
                @else
                    <span class="badge bg-warning text-dark">Under Maintenance</span>
                @endif
            </dd>
            <dt class="col-sm-3">Has Meter</dt>
            <dd class="col-sm-9">{{ $asset->has_meter ? 'Yes' : 'No' }}</dd>
            <dt class="col-sm-3">Vessel</dt>
            <dd class="col-sm-9">{{ $asset->vessel->name }}</dd>
        </dl>
    </div>
</div>

<div class="mt-4">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa fa-calendar me-2"></i>Maintenance Plans</span>
        </div>
        <div class="card-body">
            <p class="text-muted">{{ $asset->maintenancePlans->count() }} active plan(s)</p>
        </div>
    </div>
</div>

<div class="mt-3">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa fa-clipboard me-2"></i>Work Orders</span>
        </div>
        <div class="card-body">
            <p class="text-muted">{{ $asset->workOrders->count() }} work order(s)</p>
        </div>
    </div>
</div>
@endsection
