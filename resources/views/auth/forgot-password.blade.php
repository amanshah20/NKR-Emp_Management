@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>Forgot Password</h1>
            <p>Enter your email to receive a temporary password</p>
        </div>

        <form action="{{ route('forgot-password.post') }}" method="POST" class="login-form">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
        </form>

        <div class="login-footer">
            <a href="{{ route('login') }}" class="text-link">Back to Login</a>
        </div>
    </div>
</div>
@endsection
