@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Out of Stock Items</h1>
        <p class="text-muted mb-0">Spare parts that are out of stock.</p>
    </div>
    @if(auth()->user()->isChiefEngineer())
        <a href="{{ route('spare-parts.index') }}" class="btn btn-primary">
            <i class="fa fa-arrow-left me-2"></i>Return to Inventory
        </a>
    @endif
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card bg-danger bg-opacity-5 border-danger">
            <div class="card-header bg-danger text-white">
                <h4>Out of Stock Items</h4>
            </div>
            <div class="card-body text-white">
                @if($spareItems->isNotEmpty())
                    <p class="text-white">The following spare parts are out of stock:</p>
                    <ul class="list-unstyled mb-3">
                        @foreach($spareItems as $item)
                            <li>
                                <strong>{{ $item->spare_code }}: {{ $item->description }}</strong>
                                <br>
                                <small class="text-muted">Minimum Stock: {{ $item->minimum_stock }}</small>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-success">All spare parts have stock.</p>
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
