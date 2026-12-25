@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div><dt class="text-sm text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->id }}</dd></div>
                <div><dt class="text-sm text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->name }}</dd></div>
                <div><dt class="text-sm text-gray-500">Email</dt><dd class="mt-1 font-semibold text-gray-900 break-all">{{ $student->email }}</dd></div>
                <div><dt class="text-sm text-gray-500">Phone</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd></div>
                <div class="md:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="mt-1 text-gray-900">{{ $student->address }}</dd></div>
                <div><dt class="text-sm text-gray-500">Date of Birth</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd></div>
                <div><dt class="text-sm text-gray-500">Age</dt><dd class="mt-1 font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd></div>
            </dl>
            <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-between">
                <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Back to Students</a>
                <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Edit Student</a>
            </div>
        </div>
    </div>
@endsection