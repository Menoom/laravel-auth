@extends('layouts.app')

@section('title', 'Users - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h2>
                <i class="fa fa-users"></i> User Management
                @if(auth()->user()->current_role === 'admin')
                    <a href="{{ route('users.create') }}" class="btn btn-primary pull-right">
                        <i class="fa fa-plus"></i> Create New User
                    </a>
                @endif
            </h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($users->count() > 0)
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-list"></i> User List 
                        <span class="badge">{{ $users->count() }}</span>
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Tasks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                            @if($user->employee)
                                                <br><small class="text-muted">ID: {{ $user->employee->employee_id }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? 'Not provided' }}</td>
                                        <td>
                                            <span class="label label-{{ $user->current_role === 'admin' ? 'danger' : ($user->current_role === 'manager' ? 'warning' : 'info') }}">
                                                {{ ucfirst($user->current_role) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($user->is_verified)
                                                <span class="label label-success">Verified</span>
                                            @else
                                                <span class="label label-warning">Unverified</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <small class="text-muted">
                                                Assigned: {{ $user->assignedTasks->count() }}<br>
                                                Created: {{ $user->createdTasks->count() }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="{{ route('users.show', $user) }}" class="btn btn-info btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if(auth()->user()->current_role === 'admin' && $user->id !== auth()->id())
                                                    <form action="{{ route('users.destroy', $user) }}" method="POST" 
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
                <h4>No users found</h4>
                <p>
                    @if(auth()->user()->current_role === 'admin')
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Create First User
                        </a>
                    @else
                        No users have been created yet.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>
@endsection