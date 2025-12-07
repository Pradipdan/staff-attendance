@extends('layouts/layoutMaster')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <!-- Statistics Cards -->
        @can('user-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Total Users</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $totalUsers }}</h4>
                                </div>
                                <small class="text-muted">Registered users</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-primary rounded p-2">
                                    <i class="ti ti-users ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('role-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Total Roles</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $totalRoles }}</h4>
                                </div>
                                <small class="text-muted">System roles</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-info rounded p-2">
                                    <i class="ti ti-shield-check ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('branch-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Total Branches</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $totalBranches }}</h4>
                                </div>
                                <small class="text-muted">Office branches</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-warning rounded p-2">
                                    <i class="ti ti-building ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('staff-attendance-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Staff Records</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $totalStaffAttendance }}</h4>
                                </div>
                                <small class="text-muted">Attendance records</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-danger rounded p-2">
                                    <i class="ti ti-clock-check ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    </div>

    <div class="row">
        <!-- Quick Actions -->
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @can('user-create')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('users.create') }}" class="btn btn-primary w-100">
                                    <i class="ti ti-user-plus me-1"></i> Add New User
                                </a>
                            </div>
                        @endcan
                        @can('user-list')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('users.index') }}" class="btn btn-info w-100">
                                    <i class="ti ti-users me-1"></i> Manage Users
                                </a>
                            </div>
                        @endcan
                        @can('role-create')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('roles.create') }}" class="btn btn-success w-100">
                                    <i class="ti ti-shield-plus me-1"></i> Add New Role
                                </a>
                            </div>
                        @endcan
                        @can('role-list')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('roles.index') }}" class="btn btn-warning w-100">
                                    <i class="ti ti-shield me-1"></i> Manage Roles
                                </a>
                            </div>
                        @endcan
                        @can('branch-create')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('branches.create') }}" class="btn btn-primary w-100">
                                    <i class="ti ti-building-store me-1"></i> Add New Branch
                                </a>
                            </div>
                        @endcan
                        @can('branch-list')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('branches.index') }}" class="btn btn-info w-100">
                                    <i class="ti ti-building me-1"></i> Manage Branches
                                </a>
                            </div>
                        @endcan
                        @can('staff-attendance-create')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('staff-attendance.create') }}" class="btn btn-success w-100">
                                    <i class="ti ti-clock-plus me-1"></i> Add Staff Record
                                </a>
                            </div>
                        @endcan
                        @can('staff-attendance-list')
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <a href="{{ route('staff-attendance.index') }}" class="btn btn-warning w-100">
                                    <i class="ti ti-clock-check me-1"></i> Staff Attendance
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="row">
        <!-- Welcome Card -->
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h4 class="card-title text-white mb-1">Welcome back, {{ Auth::user()->name }}! 🎉</h4>
                    <p class="card-text pb-0">
                        @if (Auth::user()->hasRole('Super Admin'))
                            You have full access to the admin panel. Manage all aspects of the system.
                        @elseif(Auth::user()->hasRole('Admin'))
                            You have administrative access. Manage users, roles, branches, and staff.
                        @elseif(Auth::user()->hasRole('Manager'))
                            You have manager access. Manage staff attendance and view reports.
                        @else
                            Welcome to your dashboard. Access the features available to you.
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
