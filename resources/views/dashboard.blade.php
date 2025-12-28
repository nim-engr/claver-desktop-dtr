@extends('layouts.app')

@section('content')

<div class="page-header">
    <h3><i class="fas fa-th-large me-2"></i>Employee Dashboard</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>
    </nav>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">

    <!-- TOTAL EMPLOYEES -->
    <div class="col-md-3 mb-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.875rem;">Total Employees</p>
                        <h3 class="mb-0 fw-bold">{{ $employees->total() }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Employee List Card -->
<div class="card shadow-sm">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-white">
                <i class="fas fa-list me-2"></i>List of Employees
            </h5>
            <a href="{{ route('employee.index') }}" class="btn btn-light btn-sm">
                <i class="fas fa-user-cog me-1"></i>Manage
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        @if($employees->count() === 0)
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <p class="text-muted mb-0">No employees found.</p>
                <a href="{{ route('employee.index') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-plus me-2"></i>Add First Employee
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag me-2"></i>Biometric No.</th>
                            <th><i class="fas fa-user me-2"></i>Name</th>
                            <th><i class="fas fa-briefcase me-2"></i>Position</th>
                            <th style="width:120px;"><i class="fas fa-cog me-2"></i>Manage</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($employees as $emp)
                        <tr>
                            <td>
                                <span class="badge bg-secondary">{{ $emp->biometric_number }}</span>
                            </td>
                            <td>
                                {{ $emp->first_name }}
                                {{ $emp->middle_initial ? $emp->middle_initial . ' ' : '' }}
                                {{ $emp->family_name }}
                                {{ $emp->name_extension }}
                            </td>
                            <td>{{ $emp->position }}</td>
                            <td>
                                <a href="{{ route('employee.edit', $emp->id) }}" class="btn btn-sm btn-primary">
                                    Manage
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-top">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} employees
                    </small>
                    {{ $employees->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
