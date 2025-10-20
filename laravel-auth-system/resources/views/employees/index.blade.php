@extends('layouts.app')

@section('title', 'Employees - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h2>
                <i class="fa fa-users"></i> Employee Management
                @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                    <a href="{{ route('employees.create') }}" class="btn btn-primary pull-right">
                        <i class="fa fa-plus"></i> Add New Employee
                    </a>
                @endif
            </h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($employees->count() > 0)
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-list"></i> Employee List 
                        <span class="badge">{{ $employees->count() }}</span>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th>Hire Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employees as $employee)
                                    <tr>
                                        <td><strong>{{ $employee->employee_id }}</strong></td>
                                        <td>{{ $employee->user->name }}</td>
                                        <td>{{ $employee->user->email }}</td>
                                        <td>{{ $employee->department ?? 'Not assigned' }}</td>
                                        <td>{{ $employee->position ?? 'Not assigned' }}</td>
                                        <td>
                                            <span class="label label-{{ $employee->status === 'active' ? 'success' : ($employee->status === 'inactive' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($employee->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $employee->hire_date ? $employee->hire_date->format('M d, Y') : 'Not set' }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('employees.show', $employee) }}" class="btn btn-info btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                                                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if(auth()->user()->current_role === 'admin')
                                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" 
                                                          style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center text-muted" style="margin-top: 50px;">
                <i class="fa fa-users fa-3x" style="margin-bottom: 20px;"></i>
                <h4>No employees found</h4>
                <p>
                    @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                        <a href="{{ route('employees.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Add First Employee
                        </a>
                    @else
                        No employee records have been created yet.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
@endsection