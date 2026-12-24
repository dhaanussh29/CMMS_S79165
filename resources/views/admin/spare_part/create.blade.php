@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Add Spare Part</h1>
        <p class="text-muted mb-0">Register a new spare part in inventory.</p>
    </div>
    <a href="{{ route('spare-parts.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Spare Parts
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
                <h4>{{ $title ?? 'Add Spare Part' }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('spare-parts.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required">Spare Code</label>
                        <input type="text" name="spare_code" class="form-control @error('spare_code') is-invalid @enderror" required>
                        @error('spare_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Description</label>
                        <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" required>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Unit</label>
                        <input type="text" name="unit" class="form-control @error('unit') is-invalid @enderror" required>
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Current Stock</label>
                        <input type="number" name="current_stock" class="form-control @error('current_stock') is-invalid @enderror" min="0" required>
                        @error('current_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reorder Level</label>
                        <input type="number" name="reorder_level" class="form-control @error('reorder_level') is-invalid @enderror" min="0" value="5">
                        @error('reorder_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Minimum Stock</label>
                        <input type="number" name="minimum_stock" class="form-control @error('minimum_stock') is-invalid @enderror" min="0" required>
                        @error('minimum_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Spare Part</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
