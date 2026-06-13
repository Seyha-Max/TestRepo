@extends('layouts.app')
@section('title' , 'Login')
@section('content')
      <div class="container d-flex justify-content-center align-items-center" style="height: 100vh">
        <div class="form shadow card p-4 " style="width: 400px">
            <form action="{{ route('login.user') }}" method="post">
                <div class="text-center mb-3">
                    <h4>Login</h4>
                </div>
                @csrf
                <div class="mb-2">
                        @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif
                </div>
                <div class="mb-2">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email">
                </div>
                <div class="mb-2">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                @if(session('error'))
                <div class="text-danger">
                    {{ session('error') }}
                </div>
                @endif
                <div class="text-center mt-2">
                    <span>Don't have an account? </span><a href="{{ url('/register') }}">Register here</a>
                </div>
            </form>
        </div>
    </div>
@endsection