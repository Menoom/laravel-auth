@extends('layouts.app')

@section('title', 'Select Role - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-users"></i> Choose Your Role
                </h3>
            </div>
            <div class="panel-body">
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> 
                    Welcome! Please select your role to access the appropriate dashboard and features.
                </div>
                
                <form method="POST" action="{{ route('role.select') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="panel panel-default role-option" style="cursor: pointer; transition: all 0.3s;">
                                <div class="panel-body text-center">
                                    <input type="radio" name="role" value="user" id="role_user" style="display: none;">
                                    <label for="role_user" style="cursor: pointer; width: 100%; margin: 0;">
                                        <i class="fa fa-user fa-3x" style="color: #5cb85c; margin-bottom: 15px;"></i>
                                        <h4>User</h4>
                                        <p class="text-muted">
                                            View and manage your assigned tasks. 
                                            Update task status and view your profile.
                                        </p>
                                        <ul class="list-unstyled text-left" style="font-size: 12px;">
                                            <li><i class="fa fa-check text-success"></i> View assigned tasks</li>
                                            <li><i class="fa fa-check text-success"></i> Update task status</li>
                                            <li><i class="fa fa-check text-success"></i> View profile</li>
                                        </ul>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="panel panel-default role-option" style="cursor: pointer; transition: all 0.3s;">
                                <div class="panel-body text-center">
                                    <input type="radio" name="role" value="manager" id="role_manager" style="display: none;">
                                    <label for="role_manager" style="cursor: pointer; width: 100%; margin: 0;">
                                        <i class="fa fa-briefcase fa-3x" style="color: #f0ad4e; margin-bottom: 15px;"></i>
                                        <h4>Manager</h4>
                                        <p class="text-muted">
                                            Manage users and tasks. 
                                            Assign tasks to team members and monitor progress.
                                        </p>
                                        <ul class="list-unstyled text-left" style="font-size: 12px;">
                                            <li><i class="fa fa-check text-success"></i> All User permissions</li>
                                            <li><i class="fa fa-check text-success"></i> Create & assign tasks</li>
                                            <li><i class="fa fa-check text-success"></i> Manage employees</li>
                                            <li><i class="fa fa-check text-success"></i> View users</li>
                                        </ul>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="panel panel-default role-option" style="cursor: pointer; transition: all 0.3s;">
                                <div class="panel-body text-center">
                                    <input type="radio" name="role" value="admin" id="role_admin" style="display: none;">
                                    <label for="role_admin" style="cursor: pointer; width: 100%; margin: 0;">
                                        <i class="fa fa-cog fa-3x" style="color: #d9534f; margin-bottom: 15px;"></i>
                                        <h4>Administrator</h4>
                                        <p class="text-muted">
                                            Full system access. 
                                            Manage all users, employees, and system settings.
                                        </p>
                                        <ul class="list-unstyled text-left" style="font-size: 12px;">
                                            <li><i class="fa fa-check text-success"></i> All Manager permissions</li>
                                            <li><i class="fa fa-check text-success"></i> Create/delete users</li>
                                            <li><i class="fa fa-check text-success"></i> Delete employees</li>
                                            <li><i class="fa fa-check text-success"></i> Delete tasks</li>
                                        </ul>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center" style="margin-top: 20px;">
                        <button type="submit" class="btn btn-primary btn-lg" id="submit-btn" disabled>
                            <i class="fa fa-arrow-right"></i> Continue to Dashboard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.role-option:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}
.role-option.selected {
    border-color: #337ab7;
    box-shadow: 0 0 10px rgba(51, 122, 183, 0.3);
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Handle role selection
    $('input[name="role"]').change(function() {
        $('.role-option').removeClass('selected');
        $(this).closest('.role-option').addClass('selected');
        $('#submit-btn').prop('disabled', false);
    });
    
    // Handle panel click
    $('.role-option').click(function() {
        $(this).find('input[type="radio"]').prop('checked', true).trigger('change');
    });
});
</script>
@endpush
@endsection