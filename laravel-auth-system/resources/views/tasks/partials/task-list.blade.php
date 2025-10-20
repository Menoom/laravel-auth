@if($taskList->count() > 0)
    <div style="margin-top: 20px;">
        @foreach($taskList as $task)
            <div class="task-card panel panel-default task-priority-{{ $task->priority }}">
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 style="margin-top: 0;">
                                <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
                                <span class="label label-{{ $task->priority === 'high' ? 'danger' : ($task->priority === 'medium' ? 'warning' : 'success') }}">
                                    {{ ucfirst($task->priority) }} Priority
                                </span>
                            </h4>
                            <p class="text-muted">{{ $task->description ?: 'No description provided.' }}</p>
                            
                            <div class="row">
                                <div class="col-sm-6">
                                    <small class="text-muted">
                                        <i class="fa fa-user"></i> Assigned to: 
                                        <strong>{{ $task->assignedUser->name }}</strong>
                                    </small>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted">
                                        <i class="fa fa-user-circle"></i> Assigned by: 
                                        <strong>{{ $task->assignedByUser->name }}</strong>
                                    </small>
                                </div>
                            </div>
                            
                            <div class="row" style="margin-top: 5px;">
                                <div class="col-sm-6">
                                    <small class="text-muted">
                                        <i class="fa fa-calendar"></i> Created: 
                                        {{ $task->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                                <div class="col-sm-6">
                                    <small class="text-muted">
                                        <i class="fa fa-clock-o"></i> Due: 
                                        {{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}
                                        @if($task->due_date && $task->due_date->isPast() && $task->status !== 'completed')
                                            <span class="label label-danger">Overdue</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="text-right">
                                <!-- Status Badge -->
                                <div style="margin-bottom: 10px;">
                                    <span class="label label-lg label-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'default') }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                </div>
                                
                                <!-- Status Update (for users) -->
                                @if(auth()->user()->current_role === 'user' && $task->assigned_to === auth()->id())
                                    <div class="form-group" style="margin-bottom: 10px;">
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
                                @endif
                                
                                <!-- Action Buttons -->
                                <div class="btn-group-vertical btn-group-sm" role="group">
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                    
                                    @if(auth()->user()->current_role === 'admin' || 
                                        (auth()->user()->current_role === 'manager' && $task->assigned_by === auth()->id()))
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                    @endif
                                    
                                    @if(auth()->user()->current_role === 'admin')
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this task?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center text-muted" style="margin-top: 50px;">
        <i class="fa fa-tasks fa-3x" style="margin-bottom: 20px;"></i>
        <h4>No tasks found</h4>
        <p>
            @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="fa fa-plus"></i> Create First Task
                </a>
            @else
                No tasks have been assigned to you yet.
            @endif
        </p>
    </div>
@endif