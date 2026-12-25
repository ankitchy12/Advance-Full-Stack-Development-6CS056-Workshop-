@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Edit Student</h1>
        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            @foreach([
                ['name', 'Name', 'text', $student->name],
                ['email', 'Email', 'email', $student->email],
                ['phone', 'Phone', 'text', $student->phone],
            ] as $field)
                <div>
                    <label for="{{ $field[0] }}" class="mb-2 block text-sm font-medium text-gray-700">{{ $field[1] }}</label>
                    <input type="{{ $field[2] }}" id="{{ $field[0] }}" name="{{ $field[0] }}" value="{{ old($field[0], $field[3]) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @error($field[0]) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            @endforeach
            <div>
                <label for="address" class="mb-2 block text-sm font-medium text-gray-700">Address</label>
                <textarea id="address" name="address" rows="4" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">{{ old('address', $student->address) }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date_of_birth" class="mb-2 block text-sm font-medium text-gray-700">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-between">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Students</a>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Student</button>
            </div>
        </form>
    </div>
@endsection