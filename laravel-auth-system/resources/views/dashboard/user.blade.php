@extends('layouts.app')

@section('title', 'User Dashboard - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2><i class="fa fa-dashboard"></i> User Dashboard</h2>
        <p class="text-muted">Welcome back, {{ $user->name }}!</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row">
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $pendingTasks }}</div>
            <div>Pending Tasks</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $inProgressTasks }}</div>
            <div>In Progress</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $completedTasks }}</div>
            <div>Completed</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-box">
            <div class="stats-number">{{ $tasks->count() }}</div>
            <div>Total Tasks</div>
        </div>
    </div>
</div>

<!-- Profile Section -->
<div class="row">
    <div class="col-md-4">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-user"></i> Profile Information</h3>
            </div>
            <div class="panel-body">
                <table class="table table-condensed">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td>{{ $user->phone ?? 'Not provided' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Role:</strong></td>
                        <td><span class="label label-info">{{ ucfirst($user->current_role) }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Joined:</strong></td>
                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                    </tr>
                </table>
                <a href="{{ route('profile') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
    
    <!-- Recent Tasks -->
    <div class="col-md-8">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-tasks"></i> My Tasks
                    <a href="{{ route('tasks.index') }}" class="btn btn-xs btn-default pull-right">
                        View All
                    </a>
                </h3>
            </div>
            <div class="panel-body">
                @if($tasks->count() > 0)
                    @foreach($tasks->take(5) as $task)
                        <div class="task-card panel panel-default task-priority-{{ $task->priority }}">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 style="margin-top: 0;">
                                            <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                        </h5>
                                        <p class="text-muted" style="margin-bottom: 5px;">
                                            {{ Str::limit($task->description, 100) }}
                                        </p>
                                        <small class="text-muted">
                                            Assigned by: {{ $task->assignedByUser->name }} |
                                            Due: {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <div class="form-group" style="margin-bottom: 5px;">
                                            <select class="form-control input-sm task-status-select" 
                                                    data-task-id="{{ $task->id }}">
                                                <option value="pending" {{ $task->status === 'pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>
                                                <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                                    In Progress
                                                </option>
                                                <option value="completed" {{ $task->status === 'completed' ? 'selected' : '' }}>
                                                    Completed
                                                </option>
                                            </select>
                                        </div>
                                        <span class="label label-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted">
                        <i class="fa fa-tasks fa-3x" style="margin-bottom: 15px;"></i>
                        <p>No tasks assigned yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Add CSRF token to meta tag for AJAX requests
$('head').append('<meta name="csrf-token" content="{{ csrf_token() }}">');
</script>
@endpush
@endsection