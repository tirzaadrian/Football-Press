@extends('layouts.app')

@section('title', 'Login - Football Press')

@section('content')
<div class="auth-page">
    <main class="form-container">
        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf
            <h2>Login</h2>
            
            @if($errors->any())
                <p style="color:red;text-align:center;">{{ $errors->first() }}</p>
            @endif

            <div class="input-box">
                <img src="{{ asset('ICON/username.png') }}" alt="User Icon">
                <input type="text" name="username" placeholder="Username" required value="{{ old('username') }}">
            </div>

            <div class="input-box">
                <img src="{{ asset('ICON/Password.svg') }}" alt="Password Icon">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <a href="#" class="forgot">Forgot Password?</a>
            
            <button type="submit" name="login" class="btn-register">Login</button>
            
            <p>Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
        </form>
    </main>
</div>
@endsection