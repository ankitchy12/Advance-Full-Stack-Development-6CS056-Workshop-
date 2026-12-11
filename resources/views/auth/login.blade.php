@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    <form method="POST" action="/login">
        @csrf
        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p style="color:red">{{ $message }}</p> @enderror
        </div>
        <div>
            <label>Password</label><br>
            <input type="password" name="password" required>
            @error('password') <p style="color:red">{{ $message }}</p> @enderror
        </div>
        <button type="submit" style="margin-top: 10px;">Login</button>
    </form>
@endsection