@extends('layouts.app')
@section('title' , 'Register')
@section('content')
     <div class="container d-flex justify-content-center align-items-center" style="height: 100vh">
        <div class="form shadow card p-4 " style="width: 400px">
            <form action="{{ route('register.user') }}" method="post">
                <div class="text-center mb-3">
                    <h4>Sign up</h4>
                </div>
                @csrf
                <div class="mb-2">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name">
                </div>
                <div class="mb-2">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email">
                </div>
                <div class="mb-2">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Enter your password">
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Register</button>
                <div>
                    {{-- @if(session('error'))
                        <span class="text-danger">{{ session('error') }}</span>
                    @endif --}}
                </div>
                <div class="text-center mt-2">
                    <span>Already have an account? </span><a href="{{ route('login') }}">Login here</a>
                </div>
            </form>
        </div>
    </div>
@endsection