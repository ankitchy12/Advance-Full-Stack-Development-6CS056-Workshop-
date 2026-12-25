@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:p-8">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Edit Course</h1>
        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700">Description</label>
                <textarea id="description" name="description" rows="4" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">{{ old('description', $course->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="duration" class="mb-2 block text-sm font-medium text-gray-700">Duration (Weeks)</label>
                    <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="fee" class="mb-2 block text-sm font-medium text-gray-700">Fee</label>
                    <input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @error('fee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label for="difficulty" class="mb-2 block text-sm font-medium text-gray-700">Difficulty</label>
                <select id="difficulty" name="difficulty" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
                @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <label for="is_active" class="flex items-center gap-2 text-sm font-medium text-gray-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Is Active
            </label>
            <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-between">
                <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Courses</a>
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Course</button>
            </div>
        </form>
    </div>
@endsection