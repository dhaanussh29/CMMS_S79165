@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Low Stock Items</h1>
        <p class="text-muted mb-0">Spare parts at or below their reorder level.</p>
    </div>
    @if(auth()->user()->isChiefEngineer())
        <a href="{{ route('spare-parts.index') }}" class="btn btn-primary">
            <i class="fa fa-arrow-left me-2"></i>Return to Inventory
        </a>
    @endif
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4>Low Stock Items</h4>
            </div>
            <div class="card-body">
                @if($spareItems->isNotEmpty())
                    <p class="text-muted">The following spare parts are at or below their reorder level:</p>
                    <ul class="list-unstyled mb-3">
                        @foreach($spareItems as $item)
                            <li>
                                <strong>{{ $item->spare_code }}: {{ $item->description }}</strong> -
                                Current: {{ $item->current_stock }}, Reorder Level: {{ $item->reorder_level }}
                                <br>
                                <small class="text-muted">Minimum Stock: {{ $item->minimum_stock }}</small>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-success">All spare parts are adequately stocked.</p>
                @endif>

                <div class="mt-3">
                    @if(auth()->user()->isChiefEngineer())
                        <a href="{{ route('spare-parts.index') }}" class="btn btn-primary">Return to Inventory</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
