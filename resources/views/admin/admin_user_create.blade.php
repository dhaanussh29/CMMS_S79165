@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fa fa-user-plus me-2"></i> Create New User</h1>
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

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card bg-white">
            <div class="card-header">
                <h4>Add New User Account</h4>
            </div>
            <div class="card-body">
                {{-- Prevent administrator from creating another administrator via this form --}}
                @if(auth()->user()->isSystemAdministrator())
                    <p class="text-muted small mb-3">
                        Administrators are created by the system seeder. Use the admin dashboard for management.
                    </p>
                @endif

                <form method="POST" action="{{ route('admin.user-store') }}">
                    @csrf

                    <div class="row mb-3">
                        <label class="col-form-label required">Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label required">Email</label>
                        <div class="col-sm-10">
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label required">Password</label>
                        <div class="col-sm-10">
                            <input type="password" name="password" class="form-control" minlength="8" required>
                            <small class="text-muted">Password must be at least 8 characters</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label required">Role</label>
                        <div class="col-sm-10">
                            <select name="role" class="form-select" required>
                                <option value="chief_engineer">Chief Engineer</option>
                                <option value="technician">Senior Technician</option>
                                <option value="viewer">Vessel Viewer</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-sm-10 offset-sm-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-user-plus me-1"></i> Create User
                            </button>
                            <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                                <i class="fa fa-arrow-left me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection