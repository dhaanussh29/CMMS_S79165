@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Asset Management</h1>
        <p class="text-muted mb-0">Manage equipment and machinery across all vessels.</p>
    </div>
    <a href="{{ route('assets.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Asset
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
        <div class="row mb-3">
            <div class="col-md-3">
                <input type="text" name="search" id="assetSearch" class="form-control" placeholder="Search by code, name, or subsystem">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary w-100" id="assetSearchBtn">Search</button>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">
                <select name="criticality" class="form-control">
                    <option value="">All Criticality</option>
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                    <option value="Critical">Critical</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="Operational">Operational</option>
                    <option value="Out of Service">Out of Service</option>
                    <option value="Under Maintenance">Under Maintenance</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="vessel_id" class="form-control">
                    <option value="">All Vessels</option>
                    @foreach($vessels as $vessel)
                        <option value="{{ $vessel->id }}">{{ $vessel->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-sm btn-primary w-100" id="assetFilterBtn">Filter</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Subsystem</th>
                        <th>Criticality</th>
                        <th>Status</th>
                        <th>Vessel</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assets as $asset)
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
                        <td>{{ $asset->vessel->name }}</td>
                        <td class="text-end">
                            <a href="{{ route('assets.show', $asset->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('assets.edit', $asset->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this asset?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $assets->links() }}
    </div>
</div>
</div>

<script>
    document.getElementById('assetSearchBtn').addEventListener('click', function() {
        const search = document.getElementById('assetSearch').value;
        const criticality = document.querySelector('select[name="criticality"]').value;
        const status = document.querySelector('select[name="status"]').value;
        const vesselId = document.querySelector('select[name="vessel_id"]').value;
        
        let params = '';
        if (search) params += '&search=' + encodeURIComponent(search);
        if (criticality) params += '&criticality=' + criticality;
        if (status) params += '&status=' + status;
        if (vesselId) params += '&vessel_id=' + vesselId;
        
        if (params) {
            window.location.href = '{{ route('assets.index') }}' + '?' + params.slice(1);
        }
    });

    document.getElementById('assetFilterBtn').addEventListener('click', function() {
        const criticality = document.querySelector('select[name="criticality"]').value;
        const status = document.querySelector('select[name="status"]').value;
        const vesselId = document.querySelector('select[name="vessel_id"]').value;
        
        let params = '';
        if (criticality) params += '&criticality=' + criticality;
        if (status) params += '&status=' + status;
        if (vesselId) params += '&vessel_id=' + vesselId;
        
        if (params) {
            window.location.href = '{{ route('assets.index') }}' + '?' + params.slice(1);
        }
    });
</script>
@endsection
