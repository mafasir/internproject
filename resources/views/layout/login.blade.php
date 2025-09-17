@extends('layout.master')

@section('title', 'Login')

@section('styles')
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
@endsection

@section('content')
    <div class="login-container">
        <h1 class="text-center mb-4">Login</h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input 
                    type="email" 
                    class="form-control @error('email') is-invalid @enderror" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                >
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    class="form-control @error('password') is-invalid @enderror" 
                    id="password" 
                    name="password" 
                    required
                >
            </div>

            @if (session('message'))
                <div id="error-message" class="alert alert-danger mb-3">
                    {{ session('message') }}
                </div>
            @endif
            
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let errorBox = document.getElementById("error-message");
            if (errorBox) {
                setTimeout(() => {
                    errorBox.style.transition = "opacity 0.5s";
                    errorBox.style.opacity = "0";
                    setTimeout(() => errorBox.remove(), 500);
                }, 3000);
            }
        });
    </script>
@endsection
