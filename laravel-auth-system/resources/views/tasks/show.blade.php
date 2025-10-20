@extends('layouts.app')

@section('title', 'Task: ' . $task->title . ' - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="page-header">
            <h2>
                <i class="fa fa-tasks"></i> Task Details
                <div class="pull-right">
                    @if(auth()->user()->current_role === 'admin' || 
                        (auth()->user()->current_role === 'manager' && $task->assigned_by === auth()->id()))
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                    @endif
                    <a href="{{ route('tasks.index') }}" class="btn btn-default">
                        <i class="fa fa-arrow-left"></i> Back to Tasks
                    </a>
                </div>
            </h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default task-priority-{{ $task->priority }}">
            <div class="panel-heading">
                <h3 class="panel-title">
                    {{ $task->title }}
                    <span class="label label-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }} pull-right">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                </h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4>Description</h4>
                        <p>{{ $task->description ?: 'No description provided.' }}</p>
                        
                        <h4>Task Information</h4>
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Priority:</strong></td>
                                <td>
                                    <span class="label label-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }}">
                                        {{ ucfirst($task->priority) }} Priority
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="label label-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Assigned To:</strong></td>
                                <td>{{ $task->assignedUser->name }} ({{ $task->assignedUser->email }})</td>
                            </tr>
                            <tr>
                                <td><strong>Assigned By:</strong></td>
                                <td>{{ $task->assignedByUser->name }} ({{ $task->assignedByUser->email }})</td>
                            </tr>
                            <tr>
                                <td><strong>Created Date:</strong></td>
                                <td>{{ $task->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Due Date:</strong></td>
                                <td>
                                    {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                    @if($task->due_date && $task->due_date->isPast() && $task->status !== 'completed')
                                        <span class="label label-danger">Overdue</span>
                                    @endif
                                </td>
                            </tr>
                            @if($task->completed_at)
                                <tr>
                                    <td><strong>Completed Date:</strong></td>
                                    <td>{{ $task->completed_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                    
                    <div class="col-md-4">
                        @if(auth()->user()->current_role === 'user' && $task->assigned_to === auth()->id())
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <h4 class="panel-title">Update Status</h4>
                                </div>
                                <div class="panel-body">
                                    <form method="POST" action="{{ route('tasks.update', $task) }}">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="form-group">
                                            <label for="status">Task Status</label>
                                            <select class="form-control" id="status" name="status" required>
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
                                        
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fa fa-save"></i> Update Status
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Progress Indicator -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">Progress</h4>
                            </div>
                            <div class="panel-body">
                                @php
                                    $progress = 0;
                                    if ($task->status === 'in_progress') $progress = 50;
                                    if ($task->status === 'completed') $progress = 100;
                                @endphp
                                
                                <div class="progress">
                                    <div class="progress-bar progress-bar-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }}" 
                                         style="width: {{ $progress }}%">
                                        {{ $progress }}%
                                    </div>
                                </div>
                                
                                <ul class="list-unstyled">
                                    <li>
                                        <i class="fa fa-{{ $task->status === 'pending' ? 'circle' : 'check-circle' }} text-{{ $task->status === 'pending' ? 'muted' : 'success' }}"></i>
                                        Task Created
                                    </li>
                                    <li>
                                        <i class="fa fa-{{ in_array($task->status, ['pending']) ? 'circle-o' : 'check-circle' }} text-{{ in_array($task->status, ['pending']) ? 'muted' : 'success' }}"></i>
                                        In Progress
                                    </li>
                                    <li>
                                        <i class="fa fa-{{ $task->status === 'completed' ? 'check-circle' : 'circle-o' }} text-{{ $task->status === 'completed' ? 'success' : 'muted' }}"></i>
                                        Completed
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection