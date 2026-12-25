@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex min-h-[calc(100vh-12rem)] items-center">
        <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-6 shadow-sm md:p-8">
            <h2 class="mb-6 text-2xl font-bold text-gray-900">Login</h2>
            <form method="POST" action="/login" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Login</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">
                Need an account?
                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Register</a>
            </p>
        </div>
    </div>
@endsection