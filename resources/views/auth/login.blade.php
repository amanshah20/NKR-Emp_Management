@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>NKR Tech Solutions</h1>
            <p>Employee Management System</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="login-form">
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

            <div class="form-group">
                <label for="password">Password</label>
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
            </div>

            <div class="form-group form-check">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember" 
                    class="form-check-input"
                >
                <label for="remember" class="form-check-label">Remember Me</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
            
            <div class="text-center mt-3">
                <a href="{{ route('forgot-password') }}" class="text-link">Forgot Password?</a>
            </div>
        </form>

        <div class="login-footer">
            <p class="text-muted">For assistance, contact HR department</p>
        </div>
    </div>
</div>
@endsection
