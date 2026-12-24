@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Edit Asset</h1>
        <p class="text-muted mb-0">Update asset information for {{ $asset->asset_code }}.</p>
    </div>
    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Assets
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
        <form method="POST" action="{{ route('assets.update', $asset->id) }}">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Vessel</label>
                <div class="col-sm-10">
                    <select name="vessel_id" class="form-select @error('vessel_id') is-invalid @enderror" required>
                        <option value="">Select vessel</option>
                        @foreach($vessels as $vessel)
                            <option value="{{ $vessel->id }}" {{ $asset->vessel_id == $vessel->id ? 'selected' : '' }}>{{ $vessel->name }}</option>
                        @endforeach
                    </select>
                    @error('vessel_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Asset Code</label>
                <div class="col-sm-10">
                    <input type="text" name="asset_code" class="form-control @error('asset_code') is-invalid @enderror" value="{{ $asset->asset_code }}" required>
                    @error('asset_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Name</label>
                <div class="col-sm-10">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $asset->name }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Subsystem</label>
                <div class="col-sm-10">
                    <input type="text" name="subsystem" class="form-control @error('subsystem') is-invalid @enderror" value="{{ $asset->subsystem }}" required>
                    @error('subsystem')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Location</label>
                <div class="col-sm-10">
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" value="{{ $asset->location }}" required>
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Criticality</label>
                <div class="col-sm-10">
                    <select name="criticality" class="form-select @error('criticality') is-invalid @enderror" required>
                        <option value="Low" {{ $asset->criticality === 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ $asset->criticality === 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ $asset->criticality === 'High' ? 'selected' : '' }}>High</option>
                        <option value="Critical" {{ $asset->criticality === 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    @error('criticality')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Service Status</label>
                <div class="col-sm-10">
                    <select name="service_status" class="form-select @error('service_status') is-invalid @enderror" required>
                        <option value="Operational" {{ $asset->service_status === 'Operational' ? 'selected' : '' }}>Operational</option>
                        <option value="Out of Service" {{ $asset->service_status === 'Out of Service' ? 'selected' : '' }}>Out of Service</option>
                        <option value="Under Maintenance" {{ $asset->service_status === 'Under Maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    </select>
                    @error('service_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Has Meter</label>
                <div class="col-sm-10">
                    <select name="has_meter" class="form-select @error('has_meter') is-invalid @enderror">
                        <option value="1" {{ $asset->has_meter ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ ! $asset->has_meter ? 'selected' : '' }}>No</option>
                    </select>
                    @error('has_meter')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-success">Update Asset</button>
                    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
