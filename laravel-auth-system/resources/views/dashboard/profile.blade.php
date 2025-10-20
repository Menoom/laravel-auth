@extends('layouts.app')

@section('title', 'Profile - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <h2><i class="fa fa-user"></i> My Profile</h2>
        <p class="text-muted">Manage your personal information and account settings.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-edit"></i> Edit Profile Information</h3>
            </div>
            <div class="panel-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" class="form-control" id="email" 
                                       value="{{ $user->email }}" disabled>
                                <small class="help-block">Email cannot be changed after registration.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="current_role">Current Role</label>
                                <input type="text" class="form-control" 
                                       value="{{ ucfirst($user->current_role) }}" disabled>
                                <small class="help-block">Role is assigned by administrators.</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Update Profile
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-default">
                            <i class="fa fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Account Information -->
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><i class="fa fa-info-circle"></i> Account Information</h3>
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-condensed">
                            <tr>
                                <td><strong>Account Status:</strong></td>
                                <td>
                                    @if($user->is_verified)
                                        <span class="label label-success">Verified</span>
                                    @else
                                        <span class="label label-warning">Unverified</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Email Verified:</strong></td>
                                <td>{{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y H:i') : 'Not verified' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Member Since:</strong></td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Last Updated:</strong></td>
                                <td>{{ $user->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Assigned Roles</h5>
                        @if($user->roles->count() > 0)
                            @foreach($user->roles as $role)
                                <span class="label label-info" style="margin-right: 5px; margin-bottom: 5px; display: inline-block;">
                                    {{ $role->display_name }}
                                </span>
                            @endforeach
                        @else
                            <p class="text-muted">No roles assigned.</p>
                        @endif
                        
                        @if($user->employee)
                            <h5 style="margin-top: 20px;">Employee Information</h5>
                            <table class="table table-condensed">
                                <tr>
                                    <td><strong>Employee ID:</strong></td>
                                    <td>{{ $user->employee->employee_id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td>{{ $user->employee->department ?? 'Not assigned' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Position:</strong></td>
                                    <td>{{ $user->employee->position ?? 'Not assigned' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="label label-{{ $user->employee->status === 'active' ? 'success' : 'warning' }}">
                                            {{ ucfirst($user->employee->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection