@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Edit Vessel</h1>
        <p class="text-muted mb-0">Update vessel information for {{ $vessel->name }}.</p>
    </div>
    <a href="{{ route('vessels.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Vessels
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
        <form method="POST" action="{{ route('vessels.update', $vessel->id) }}">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label required">Name</label>
                <div class="col-sm-10">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $vessel->name }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                    <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" value="{{ $vessel->description }}">
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Home Port</label>
                <div class="col-sm-10">
                    <input type="text" name="home_port" class="form-control @error('home_port') is-invalid @enderror" value="{{ $vessel->home_port }}">
                    @error('home_port')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">IMO Number</label>
                <div class="col-sm-10">
                    <input type="text" name="imo_number" class="form-control @error('imo_number') is-invalid @enderror" value="{{ $vessel->imo_number }}">
                    @error('imo_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Classification Society</label>
                <div class="col-sm-10">
                    <input type="text" name="classification_society" class="form-control @error('classification_society') is-invalid @enderror" value="{{ $vessel->classification_society }}">
                    @error('classification_society')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" class="btn btn-success">Update Vessel</button>
                    <a href="{{ route('vessels.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
