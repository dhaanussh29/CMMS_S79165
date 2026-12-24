@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Spare Part Details</h1>
        <p class="text-muted mb-0">Information for {{ $spareItem->spare_code }}.</p>
    </div>
    <a href="{{ route('spare-parts.index') }}" class="btn btn-outline-secondary">
        <i class="fa fa-arrow-left me-2"></i>Back to Spare Parts
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>{{ $spareItem->spare_code . ': ' . $spareItem->description }}</h4>
            </div>
            <div class="card-body">
                <p><strong>Spare Code:</strong> {{ $spareItem->spare_code }}</p>
                <p><strong>Description:</strong> {{ $spareItem->description }}</p>
                <p><strong>Unit:</strong> {{ $spareItem->unit }}</p>
                <p><strong>Current Stock:</strong> {{ $spareItem->current_stock }} {{ $spareItem->unit }}</p>
                <p><strong>Reorder Level:</strong> {{ $spareItem->reorder_level }}</p>
                <p><strong>Minimum Stock:</strong> {{ $spareItem->minimum_stock }}</p>
                <p><strong>Status:</strong>
                    @if($spareItem->current_stock <= 0)
                        <span class="badge bg-danger">Out of Stock</span>
                    @elseif($spareItem->current_stock <= $spareItem->reorder_level)
                        <span class="badge bg-warning text-dark">Low Stock</span>
                    @else
                        <span class="badge bg-success">Adequate</span>
                    @endif
                </p>
                <hr>
                <small>Last updated: {{ \Carbon\Carbon::parse($spareItem->updated_at)->format('d M Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
