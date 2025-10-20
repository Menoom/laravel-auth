@extends('layouts.app')

@section('title', 'Admin Dashboard - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2><i class="fa fa-cog"></i> Administrator Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $user->name }}! You have full system access.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row">
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['total_users'] }}</div>
            <div>Total Users</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['total_employees'] }}</div>
            <div>Employees</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['total_tasks'] }}</div>
            <div>Total Tasks</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['completed_tasks'] }}</div>
            <div>Completed</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['pending_tasks'] }}</div>
            <div>Pending</div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="stats-box">
            <div class="stats-number">{{ $stats['admins'] }}</div>
            <div>Admins</div>
        </div>
    </div>
</div>

<!-- Role Distribution -->
<div class="row">
    <div class="col-md-4">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-pie-chart"></i> Role Distribution</h3>
            </div>
            <div class="panel-body">
                <div class="row text-center">
                    <div class="col-xs-4">
                        <div class="stats-box" style="background: #d9534f; color: white;">
                            <div class="stats-number" style="color: white;">{{ $stats['admins'] }}</div>
                            <div>Admins</div>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <div class="stats-box" style="background: #f0ad4e; color: white;">
                            <div class="stats-number" style="color: white;">{{ $stats['managers'] }}</div>
                            <div>Managers</div>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <div class="stats-box" style="background: #5cb85c; color: white;">
                            <div class="stats-number" style="color: white;">{{ $stats['users'] }}</div>
                            <div>Users</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-md-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-bolt"></i> Administrative Actions</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('users.create') }}" class="btn btn-primary btn-block">
                            <i class="fa fa-user-plus"></i><br>Create User
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('employees.create') }}" class="btn btn-success btn-block">
                            <i class="fa fa-id-card"></i><br>Add Employee
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('tasks.create') }}" class="btn btn-info btn-block">
                            <i class="fa fa-tasks"></i><br>Create Task
                        </a>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <a href="{{ route('users.index') }}" class="btn btn-warning btn-block">
                            <i class="fa fa-users"></i><br>Manage Users
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Users -->
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-users"></i> Recent Users
                    <a href="{{ route('users.index') }}" class="btn btn-xs btn-default pull-right">
                        View All
                    </a>
                </h3>
            </div>
            <div class="panel-body" style="max-height: 400px; overflow-y: auto;">
                @if($allUsers->count() > 0)
                    @foreach($allUsers->sortByDesc('created_at')->take(8) as $recentUser)
                        <div class="media" style="margin-bottom: 15px;">
                            <div class="media-left">
                                <div class="media-object" style="width: 40px; height: 40px; background: #337ab7; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                    {{ strtoupper(substr($recentUser->name, 0, 1)) }}
                                </div>
                            </div>
                            <div class="media-body">
                                <h6 class="media-heading" style="margin-top: 0;">
                                    {{ $recentUser->name }}
                                    <span class="label label-{{ $recentUser->current_role === 'admin' ? 'danger' : ($recentUser->current_role === 'manager' ? 'warning' : 'info') }} pull-right">
                                        {{ ucfirst($recentUser->current_role) }}
                                    </span>
                                </h6>
                                <small class="text-muted">
                                    {{ $recentUser->email }} | 
                                    Joined {{ $recentUser->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-users fa-2x" style="margin-bottom: 10px;"></i>
                        <p>No users found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Tasks -->
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-tasks"></i> Recent Tasks
                    <a href="{{ route('tasks.index') }}" class="btn btn-xs btn-default pull-right">
                        View All
                    </a>
                </h3>
            </div>
            <div class="panel-body" style="max-height: 400px; overflow-y: auto;">
                @if($allTasks->count() > 0)
                    @foreach($allTasks->take(8) as $task)
                        <div class="task-card panel panel-default task-priority-{{ $task->priority }}" style="margin-bottom: 10px;">
                            <div class="panel-body" style="padding: 10px;">
                                <h6 style="margin-top: 0;">
                                    <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                    <span class="label label-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }} pull-right">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </h6>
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
                                <small class="text-muted">
                                    By: {{ $task->assignedByUser->name }} | 
                                    {{ $task->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-tasks fa-2x" style="margin-bottom: 10px;"></i>
                        <p>No tasks found.</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                            <i class="fa fa-plus"></i> Create First Task
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- System Overview -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-bar-chart"></i> System Overview</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-4">
                        <h5>User Activity</h5>
                        <div class="progress">
                            <div class="progress-bar progress-bar-success" style="width: {{ $stats['total_users'] > 0 ? ($stats['users'] / $stats['total_users']) * 100 : 0 }}%">
                                Users ({{ $stats['users'] }})
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-warning" style="width: {{ $stats['total_users'] > 0 ? ($stats['managers'] / $stats['total_users']) * 100 : 0 }}%">
                                Managers ({{ $stats['managers'] }})
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-danger" style="width: {{ $stats['total_users'] > 0 ? ($stats['admins'] / $stats['total_users']) * 100 : 0 }}%">
                                Admins ({{ $stats['admins'] }})
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <h5>Task Progress</h5>
                        <div class="progress">
                            <div class="progress-bar progress-bar-success" style="width: {{ $stats['total_tasks'] > 0 ? ($stats['completed_tasks'] / $stats['total_tasks']) * 100 : 0 }}%">
                                Completed ({{ $stats['completed_tasks'] }})
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-warning" style="width: {{ $stats['total_tasks'] > 0 ? ($stats['pending_tasks'] / $stats['total_tasks']) * 100 : 0 }}%">
                                Pending ({{ $stats['pending_tasks'] }})
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <h5>Quick Stats</h5>
                        <ul class="list-unstyled">
                            <li><strong>Total Employees:</strong> {{ $stats['total_employees'] }}</li>
                            <li><strong>Active Tasks:</strong> {{ $stats['total_tasks'] - $stats['completed_tasks'] }}</li>
                            <li><strong>Completion Rate:</strong> {{ $stats['total_tasks'] > 0 ? round(($stats['completed_tasks'] / $stats['total_tasks']) * 100, 1) : 0 }}%</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection