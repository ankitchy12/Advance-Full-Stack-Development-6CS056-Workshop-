@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf
        <div>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name') <p style="color:red">{{ $message }}</p> @enderror
        </div>
        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p style="color:red">{{ $message }}</p> @enderror
        </div>
        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Confirm Password</label><br>
            <input type="password" name="password_confirmation" required>
            @error('password') <p style="color:red">{{ $message }}</p> @enderror
        </div>
        <button type="submit" style="margin-top: 10px;">Register</button>
    </form>
@endsection