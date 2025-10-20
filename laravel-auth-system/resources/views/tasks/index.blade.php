@extends('layouts.app')

@section('title', 'Tasks - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="page-header">
            <h2>
                <i class="fa fa-tasks"></i> Tasks Management
                @if(in_array(auth()->user()->current_role, ['manager', 'admin']))
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary pull-right">
                        <i class="fa fa-plus"></i> Create New Task
                    </a>
                @endif
            </h2>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<div class="row">
    <div class="col-md-12">
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active">
                <a href="#all" aria-controls="all" role="tab" data-toggle="tab">
                    All Tasks <span class="badge">{{ $tasks->count() }}</span>
                </a>
            </li>
            <li role="presentation">
                <a href="#pending" aria-controls="pending" role="tab" data-toggle="tab">
                    Pending <span class="badge">{{ $tasks->where('status', 'pending')->count() }}</span>
                </a>
            </li>
            <li role="presentation">
                <a href="#in_progress" aria-controls="in_progress" role="tab" data-toggle="tab">
                    In Progress <span class="badge">{{ $tasks->where('status', 'in_progress')->count() }}</span>
                </a>
            </li>
            <li role="presentation">
                <a href="#completed" aria-controls="completed" role="tab" data-toggle="tab">
                    Completed <span class="badge">{{ $tasks->where('status', 'completed')->count() }}</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="tab-content">
            <!-- All Tasks -->
            <div role="tabpanel" class="tab-pane active" id="all">
                @include('tasks.partials.task-list', ['taskList' => $tasks, 'showAll' => true])
            </div>
            
            <!-- Pending Tasks -->
            <div role="tabpanel" class="tab-pane" id="pending">
                @include('tasks.partials.task-list', ['taskList' => $tasks->where('status', 'pending'), 'showAll' => false])
            </div>
            
            <!-- In Progress Tasks -->
            <div role="tabpanel" class="tab-pane" id="in_progress">
                @include('tasks.partials.task-list', ['taskList' => $tasks->where('status', 'in_progress'), 'showAll' => false])
            </div>
            
            <!-- Completed Tasks -->
            <div role="tabpanel" class="tab-pane" id="completed">
                @include('tasks.partials.task-list', ['taskList' => $tasks->where('status', 'completed'), 'showAll' => false])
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