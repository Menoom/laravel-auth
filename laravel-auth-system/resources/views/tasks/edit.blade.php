@extends('layouts.app')

@section('title', 'Edit Task - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="page-header">
            <h2>
                <i class="fa fa-edit"></i> Edit Task
                <div class="pull-right">
                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-info">
                        <i class="fa fa-eye"></i> View Task
                    </a>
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
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-edit"></i> Update Task Information</h3>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="title">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="{{ old('title', $task->title) }}" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4" placeholder="Describe the task details...">{{ old('description', $task->description) }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="assigned_to">Assign To <span class="text-danger">*</span></label>
                                <select class="form-control" id="assigned_to" name="assigned_to" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ (old('assigned_to', $task->assigned_to) == $user->id) ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="priority">Priority <span class="text-danger">*</span></label>
                                <select class="form-control" id="priority" name="priority" required>
                                    <option value="low" {{ old('priority', $task->priority) === 'low' ? 'selected' : '' }}>
                                        Low Priority
                                    </option>
                                    <option value="medium" {{ old('priority', $task->priority) === 'medium' ? 'selected' : '' }}>
                                        Medium Priority
                                    </option>
                                    <option value="high" {{ old('priority', $task->priority) === 'high' ? 'selected' : '' }}>
                                        High Priority
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="pending" {{ old('status', $task->status) === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="in_progress" {{ old('status', $task->status) === 'in_progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>
                                    <option value="completed" {{ old('status', $task->status) === 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>
                                    <option value="cancelled" {{ old('status', $task->status) === 'cancelled' ? 'selected' : '' }}>
                                        Cancelled
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="due_date">Due Date</label>
                                <input type="date" class="form-control" id="due_date" name="due_date" 
                                       value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
                                <small class="help-block">Leave empty if no specific due date is required.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Update Task
                        </button>
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                        
                        @if(auth()->user()->current_role === 'admin')
                            <div class="pull-right">
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                                      style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this task? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fa fa-trash"></i> Delete Task
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Task History -->
        <div class="panel panel-info">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-history"></i> Task Information</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $task->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $task->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                            @if($task->completed_at)
                                <tr>
                                    <td><strong>Completed:</strong></td>
                                    <td>{{ $task->completed_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Current Assignee:</strong></td>
                                <td>{{ $task->assignedUser->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created By:</strong></td>
                                <td>{{ $task->assignedByUser->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Current Priority:</strong></td>
                                <td>
                                    <span class="label label-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }}">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection