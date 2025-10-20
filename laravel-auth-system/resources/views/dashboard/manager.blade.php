@extends('layouts.app')

@section('title', 'Manager Dashboard - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2><i class="fa fa-briefcase"></i> Manager Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $user->name }}!</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row">
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['total_users'] }}</div>
            <div>Total Users</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['total_tasks_assigned'] }}</div>
            <div>Tasks Assigned</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['completed_tasks'] }}</div>
            <div>Completed Tasks</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['pending_tasks'] }}</div>
            <div>Pending Tasks</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-bolt"></i> Quick Actions</h3>
            </div>
            <div class="panel-body">
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Create New Task
                </a>
                <a href="{{ route('employees.create') }}" class="btn btn-success">
                    <i class="fa fa-user-plus"></i> Add Employee
                </a>
                <a href="{{ route('tasks.index') }}" class="btn btn-info">
                    <i class="fa fa-tasks"></i> View All Tasks
                </a>
                <a href="{{ route('users.index') }}" class="btn btn-warning">
                    <i class="fa fa-users"></i> Manage Users
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- My Tasks -->
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-user"></i> My Tasks
                    <a href="{{ route('tasks.index') }}" class="btn btn-xs btn-default pull-right">
                        View All
                    </a>
                </h3>
            </div>
            <div class="panel-body" style="max-height: 400px; overflow-y: auto;">
                @if($myTasks->count() > 0)
                    @foreach($myTasks->take(5) as $task)
                        <div class="task-card panel panel-default task-priority-{{ $task->priority }}">
                            <div class="panel-body">
                                <h6 style="margin-top: 0;">
                                    <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                </h6>
                                <p class="text-muted" style="margin-bottom: 5px; font-size: 12px;">
                                    {{ Str::limit($task->description, 80) }}
                                </p>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <small class="text-muted">
                                            By: {{ $task->assignedByUser->name }}
                                        </small>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <span class="label label-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }}">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-tasks fa-2x" style="margin-bottom: 10px;"></i>
                        <p>No tasks assigned to you.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Tasks I Assigned -->
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-tasks"></i> Tasks I Assigned
                    <a href="{{ route('tasks.create') }}" class="btn btn-xs btn-success pull-right">
                        <i class="fa fa-plus"></i> New
                    </a>
                </h3>
            </div>
            <div class="panel-body" style="max-height: 400px; overflow-y: auto;">
                @if($assignedTasks->count() > 0)
                    @foreach($assignedTasks->take(5) as $task)
                        <div class="task-card panel panel-default task-priority-{{ $task->priority }}">
                            <div class="panel-body">
                                <h6 style="margin-top: 0;">
                                    <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                </h6>
                                <p class="text-muted" style="margin-bottom: 5px; font-size: 12px;">
                                    {{ Str::limit($task->description, 80) }}
                                </p>
                                <div class="row">
                                    <div class="col-xs-6">
                                        <small class="text-muted">
                                            To: {{ $task->assignedUser->name }}
                                        </small>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <span class="label label-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }}">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-tasks fa-2x" style="margin-bottom: 10px;"></i>
                        <p>You haven't assigned any tasks yet.</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                            <i class="fa fa-plus"></i> Create First Task
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Team Overview -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-users"></i> Team Overview
                    <a href="{{ route('users.index') }}" class="btn btn-xs btn-default pull-right">
                        View All Users
                    </a>
                </h3>
            </div>
            <div class="panel-body">
                @if($users->count() > 0)
                    <div class="row">
                        @foreach($users->take(6) as $teamUser)
                            <div class="col-md-4 col-sm-6" style="margin-bottom: 15px;">
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-xs-8">
                                                <h6 style="margin-top: 0;">{{ $teamUser->name }}</h6>
                                                <small class="text-muted">{{ $teamUser->email }}</small>
                                                @if($teamUser->employee)
                                                    <br><small class="text-info">{{ $teamUser->employee->position ?? 'Employee' }}</small>
                                                @endif
                                            </div>
                                            <div class="col-xs-4 text-right">
                                                <span class="label label-info">{{ ucfirst($teamUser->current_role) }}</span>
                                                <br><br>
                                                <small class="text-muted">
                                                    {{ $teamUser->assignedTasks->where('status', '!=', 'completed')->count() }} active
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-users fa-3x" style="margin-bottom: 15px;"></i>
                        <p>No team members found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection