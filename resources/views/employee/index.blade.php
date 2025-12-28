@extends('layouts.app')

@section('content')

<style>
    /* Equal button width for actions on this page */
    .btn-equal {
        width: 95px;
        display: inline-block;
        text-align: center;
    }

    /* Make buttons full-width on very small screens */
    @media (max-width: 576px) {
        .btn-equal { width: 100%; }
    }
</style>

<div class="d-flex justify-content-between mb-3">
    <h3>Employees</h3>
    <a href="{{ route('employee.create') }}" class="btn btn-success">+ Add Employee</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Biometric No.</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Supervisor</th>
                    <th style="width:220px; white-space:nowrap;">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($employees as $emp)
                <tr>
                    <td>{{ $emp->biometric_number }}</td>
                    <td>{{ $emp->full_name }}</td>
                    <td>{{ $emp->position }}</td>
                    <td>{{ $emp->employment_status }}</td>
                    <td>{{ $emp->supervisor_full_name }}</td>
                    <td class="text-nowrap pe-2 d-flex align-items-center gap-1">
                        <a href="{{ route('employee.edit', $emp->id) }}" class="btn btn-primary btn-sm btn-equal">Edit</a>

                        <form action="{{ route('employee.destroy', $emp->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm btn-equal"
                                onclick="return confirm('Delete this employee?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

        {{ $employees->links() }}

    </div>
</div>

@endsection
