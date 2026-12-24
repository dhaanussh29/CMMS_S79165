@extends('layouts.app')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <div>
        <h1>Vessel Management</h1>
        <p class="text-muted mb-0">Manage fleet vessels and their registration details.</p>
    </div>
    <a href="{{ route('vessels.create') }}" class="btn btn-primary">
        <i class="fa fa-plus me-2"></i>Add Vessel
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
            <div class="col-md-4">
                <input type="text" name="search" id="vesselSearch" class="form-control" placeholder="Search by name, IMO, or home port">
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-primary w-100" id="vesselSearchBtn">Search</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>IMO Number</th>
                        <th>Home Port</th>
                        <th>Classification</th>
                        <th>Assets</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vessels as $vessel)
                    <tr>
                        <td>{{ $vessel->name }}</td>
                        <td>{{ $vessel->imo_number ?? 'N/A' }}</td>
                        <td>{{ $vessel->home_port ?? 'N/A' }}</td>
                        <td>{{ $vessel->classification_society ?? 'N/A' }}</td>
                        <td>{{ $vessel->assets->count() }}</td>
                        <td class="text-end">
                            <a href="{{ route('vessels.show', $vessel->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="{{ route('vessels.edit', $vessel->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('vessels.destroy', $vessel->id) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this vessel?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $vessels->links() }}
    </div>
</div>
</div>

<script>
    document.getElementById('vesselSearchBtn').addEventListener('click', function() {
        const search = document.getElementById('vesselSearch').value;
        if (search) {
            window.location.href = '{{ route('vessels.index') }}?search=' + encodeURIComponent(search);
        }
    });
</script>
@endsection
