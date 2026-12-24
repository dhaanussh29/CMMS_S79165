@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Add Asset</h1>
        <p class="text-muted mb-0">Register a new asset and assign it to a vessel.</p>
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
        <form method="POST" action="{{ route('assets.store') }}">
            @csrf
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Vessel</label>
                <div class="col-sm-10">
                    <select name="vessel_id" class="form-select @error('vessel_id') is-invalid @enderror" required>
                        <option value="">Select vessel</option>
                        @foreach($vessels as $vessel)
                            <option value="{{ $vessel->id }}">{{ $vessel->name }}</option>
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
                    <input type="text" name="asset_code" class="form-control @error('asset_code') is-invalid @enderror" required>
                    @error('asset_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Name</label>
                <div class="col-sm-10">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Subsystem</label>
                <div class="col-sm-10">
                    <input type="text" name="subsystem" class="form-control @error('subsystem') is-invalid @enderror" required>
                    @error('subsystem')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Location</label>
                <div class="col-sm-10">
                    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" required>
                    @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Criticality</label>
                <div class="col-sm-10">
                    <select name="criticality" class="form-select @error('criticality') is-invalid @enderror" required>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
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
                        <option value="Operational">Operational</option>
                        <option value="Out of Service">Out of Service</option>
                        <option value="Under Maintenance">Under Maintenance</option>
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
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                    @error('has_meter')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-primary">Create Asset</button>
                    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
