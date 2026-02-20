@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>Change Password</h1>
            <p>You must change your password to continue</p>
        </div>

        @if(session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        <form action="{{ route('change-password.post') }}" method="POST" class="login-form">
            @csrf
            
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input 
                    type="password" 
                    id="current_password" 
                    name="current_password" 
                    class="form-control @error('current_password') is-invalid @enderror" 
                    required 
                    autofocus
                >
                @error('current_password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">New Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    required
                >
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
                <small class="form-text text-muted">Minimum 8 characters</small>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    class="form-control" 
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Change Password</button>
        </form>
    </div>
</div>
@endsection
