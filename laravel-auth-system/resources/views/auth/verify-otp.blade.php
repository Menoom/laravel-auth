@extends('layouts.app')

@section('title', 'Verify OTP - Laravel Auth System')

@section('content')
<div class="row">
    <div class="col-md-4 col-md-offset-4">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">
                    <i class="fa fa-shield"></i> Email Verification
                </h3>
            </div>
            <div class="panel-body">
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> 
                    We've sent a 6-digit verification code to <strong>{{ $email }}</strong>. 
                    Please enter the code below to verify your email.
                </div>
                
                <form method="POST" action="{{ route('otp.verify') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    
                    <div class="form-group">
                        <label for="otp">Verification Code</label>
                        <input type="text" class="form-control text-center" id="otp" name="otp" 
                               maxlength="6" style="font-size: 18px; letter-spacing: 3px;" 
                               placeholder="000000" required autofocus>
                        <small class="help-block">Enter the 6-digit code sent to your email</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-check"></i> Verify Code
                        </button>
                    </div>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <p>Didn't receive the code?</p>
                    <form method="POST" action="{{ route('otp.resend') }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        <input type="hidden" name="type" value="{{ $type }}">
                        <button type="submit" class="btn btn-link">
                            <i class="fa fa-refresh"></i> Resend Code
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-format OTP input
    $('#otp').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Auto-submit when 6 digits are entered
    $('#otp').on('input', function() {
        if (this.value.length === 6) {
            $(this).closest('form').submit();
        }
    });
});
</script>
@endpush
@endsection