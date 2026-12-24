@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Spare Part Inventory</h1>
        <p class="text-muted mb-0">Track spare parts stock levels and movements.</p>
    </div>
    <a href="{{ route('spare-parts.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Spare Part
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
        <div class="row mt-3">
            <div class="col-md-4">
                @if($lowStockItems->isNotEmpty())
                    <div class="card bg-warning bg-opacity-10 border-warning">
                        <div class="card-body">
                            <h6 class="card-title text-warning"><i class="fa fa-exclamation-triangle me-2"></i>Low Stock Warning</h6>
                            <p class="card-text text-muted small">The following items are below or at reorder level:</p>
                            <ul class="list-unstyled mb-0">
                                @foreach($lowStockItems as $item)
                                    <li>{{ $item->spare_code . ': ' . $item->current_stock . ' ' . $item->unit }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-md-4">
                @if($outOfStockItems->isNotEmpty())
                    <div class="card bg-danger bg-opacity-10 border-danger">
                        <div class="card-body">
                            <h6 class="card-title text-danger"><i class="fa fa-times-circle me-2"></i>Out of Stock</h6>
                            <p class="card-text text-muted small">The following items are out of stock:</p>
                            <ul class="list-unstyled mb-0">
                                @foreach($outOfStockItems as $item)
                                    <li>{{ $item->spare_code . ': ' . $item->description }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
            </div>
            <div class="col-md-4">
                @if(auth()->user()->isChiefEngineer())
                    <div class="d-flex gap-2 mt-2">
                        <a href="{{ route('spare-parts.low-stock') }}" class="btn btn-sm btn-outline-warning flex-1">View Low Stock Report</a>
                        <a href="{{ route('spare-parts.out-of-stock') }}" class="btn btn-sm btn-outline-danger flex-1">View Out of Stock Report</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Unit</th>
                        <th>Current Stock</th>
                        <th>Reorder Level</th>
                        <th>Min Stock</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($spareItems as $item)
                    <tr>
                        <td>{{ $item->spare_code }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->unit }}</td>
                        <td>
                            @if($item->current_stock <= 0)
                                <span class="badge bg-danger">0</span>
                            @elseif($item->current_stock <= $item->reorder_level)
                                <span class="badge bg-warning text-dark">{{ $item->current_stock }}</span>
                            @else
                                <span class="badge bg-success">{{ $item->current_stock }}</span>
                            @endif
                        </td>
                        <td>{{ $item->reorder_level }}</td>
                        <td>{{ $item->minimum_stock }}</td>
                        <td>
                            @if($item->current_stock <= 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($item->current_stock <= $item->reorder_level)
                                <span class="badge bg-warning text-dark">Low Stock</span>
                            @else
                                <span class="badge bg-success">Adequate</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(auth()->user()->isChiefEngineer())
                                <a href="{{ route('spare-parts.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('spare-parts.destroy', $item->id) }}" method="POST" style="display:inline" onclick="return confirm('Are you sure you want to delete this spare part?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            @endif
                            @if(auth()->user()->isChiefEngineer() || auth()->user()->isTechnician())
                                <form action="{{ route('spare-parts.issue-stock', $item->id) }}" method="POST" class="d-inline-flex align-items-center gap-1 mb-1">
                                    @csrf
                                    <input type="number" name="quantity" min="1" value="1" class="form-control form-control-sm" style="width:70px" aria-label="Issue quantity">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Issue Stock">Issue</button>
                                </form>
                                <form action="{{ route('spare-parts.return-stock', $item->id) }}" method="POST" class="d-inline-flex align-items-center gap-1 mb-1">
                                    @csrf
                                    <input type="number" name="quantity" min="1" value="1" class="form-control form-control-sm" style="width:70px" aria-label="Return quantity">
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Return Stock">Return</button>
                                </form>
                                <form action="{{ route('spare-parts.adjust-stock', $item->id) }}" method="POST" class="d-inline-flex align-items-center gap-1 mb-1">
                                    @csrf
                                    <input type="number" name="quantity" value="0" class="form-control form-control-sm" style="width:70px" aria-label="Adjust quantity">
                                    <button type="submit" class="btn btn-sm btn-outline-info" title="Adjust Stock">Adjust</button>
                                </form>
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
