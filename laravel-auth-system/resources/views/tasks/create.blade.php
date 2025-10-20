@extends('layouts.app')

@section('title', 'Create Task - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="page-header">
            <h2>
                <i class="fa fa-plus"></i> Create New Task
                <a href="{{ route('tasks.index') }}" class="btn btn-default pull-right">
                    <i class="fa fa-arrow-left"></i> Back to Tasks
                </a>
            </h2>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-edit"></i> Task Information</h3>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('tasks.store') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="title">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="{{ old('title') }}" required autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4" placeholder="Describe the task details...">{{ old('description') }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="assigned_to">Assign To <span class="text-danger">*</span></label>
                                <select class="form-control" id="assigned_to" name="assigned_to" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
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
                                    <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                        Low Priority
                                    </option>
                                    <option value="medium" {{ old('priority') === 'medium' || !old('priority') ? 'selected' : '' }}>
                                        Medium Priority
                                    </option>
                                    <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                        High Priority
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="due_date">Due Date (Optional)</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" 
                               value="{{ old('due_date') }}" min="{{ date('Y-m-d') }}">
                        <small class="help-block">Leave empty if no specific due date is required.</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Create Task
                        </button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-default">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection