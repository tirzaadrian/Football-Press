@extends('layouts.app')

@section('title', 'Register - Football Press')

@section('content')
<div class="auth-page">
    <main class="form-container">
        <form class="register-form" method="POST" action="{{ route('register') }}">
            @csrf
            <h2>Register</h2>

            @if($errors->any())
                <div style="color:red;text-align:center;margin-bottom:15px;">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="input-box">
                <img src="{{ asset('ICON/username.png') }}" alt="Username Icon">
                <input type="text" name="nama" placeholder="Nama Lengkap" required value="{{ old('nama') }}">
            </div>

            <div class="input-box">
                <img src="{{ asset('ICON/username.png') }}" alt="Username Icon">
                <input type="text" name="username" placeholder="Username" required value="{{ old('username') }}">
            </div>

            <div class="input-box">
                <img src="{{ asset('ICON/email1.jpg') }}" alt="Email Icon">
                <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
            </div>

            <div class="input-box">
                <img src="{{ asset('ICON/Password.svg') }}" alt="Password Icon">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="input-box">
                <img src="{{ asset('ICON/Confirm Password.svg') }}" alt="Confirm Password Icon">
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>

            <button type="submit" name="daftar" class="btn-register">Register Now</button>
            
            <p>Have an account? <a href="{{ route('login') }}">Login</a></p>
        </form>
    </main>
</div>
@endsection