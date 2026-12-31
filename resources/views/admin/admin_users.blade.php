@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fa fa-users me-2"></i> User Management</h1>
            <p class="subtitle">Manage all system users</p>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card bg-white">
            <div class="card-body">
                <div class="d-flex justify-between align-items-center mb-3">
                    <h4>All Registered Users</h4>
                    @if(auth()->user()->isSystemAdministrator())
                        <a href="{{ route('admin.user-create') }}" class="btn btn-sm btn-success">
                            <i class="fa fa-plus"></i> Add User
                        </a>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge
                                        @if($user->role === 'chief_engineer') bg-primary
                                        @elseif($user->role === 'technician') bg-info
                                        @elseif($user->role === 'viewer') bg-secondary
                                        @elseif($user->role === 'system_administrator') bg-warning
                                        @endif
                                    ">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                </td>
                                <td class="text-end">
                                    @if(auth()->user()->isSystemAdministrator() && ! ($user->id === auth()->id()))
                                        <a href="{{ route('admin.user-edit', $user->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.user-toggle', $user->id) }}" method="POST" style="display:inline" onclick="return confirm('Toggle user status?')">
                                            @csrf @method('POST')
                                            <button type="submit" class="btn btn-sm btn-outline-{{ $user->role === 'system_administrator' ? 'danger' : 'success' }}">
                                                <i class="fa fa-ban me-1"></i> {{ $user->role === 'system_administrator' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.user-reset-password', $user->id) }}" method="POST" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-info">
                                                <i class="fa fa-key me-1"></i> Reset Password
                                            </button>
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
    </div>
</div>
@endsection