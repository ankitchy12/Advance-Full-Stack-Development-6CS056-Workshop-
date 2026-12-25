@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mb-4 max-w-md">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search courses" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[700px]">
        <thead class="bg-gray-100">
            <tr>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">ID</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Name</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Duration (Weeks)</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Fee</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Difficulty</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Active</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="course-table-body">
            @forelse($courses as $course)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ number_format($course->fee, 2) }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm">
                        <div class="flex items-center gap-3">
                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cursor-pointer font-medium text-red-600 hover:text-red-800">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    @push('scripts')
        <script>
            let courseSearchTimeout;
            let courseController = null;
            const courseSearchInput = document.querySelector('#course-search');
            const courseTableBody = document.querySelector('#course-table-body');
            const courseSearchUrl = @json(route('courses.search'));

            function escapeCourseHtml(value) {
                const element = document.createElement('div');
                element.textContent = value ?? '';
                return element.innerHTML;
            }

            async function searchCourses() {
                const search = courseSearchInput.value.trim();
                const url = new URL(courseSearchUrl, window.location.origin);

                if (search !== '') {
                    url.searchParams.set('search', search);
                }

                if (courseController) {
                    courseController.abort();
                }

                courseController = new AbortController();

                try {
                    const response = await fetch(url, {
                        signal: courseController.signal,
                        headers: {
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Course search failed (${response.status}).`);
                    }

                    const courses = await response.json();
                    renderCourses(courses);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    courseTableBody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Unable to load courses. Please try again.</td></tr>';
                    console.error(error);
                }
            }

            function renderCourses(courses) {
                if (courses.length === 0) {
                    courseTableBody.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseTableBody.innerHTML = courses.map((course) => `
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeCourseHtml(course.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${escapeCourseHtml(course.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeCourseHtml(course.duration)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeCourseHtml(Number(course.fee).toFixed(2))}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeCourseHtml(course.difficulty)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                            <div class="flex items-center gap-3">
                            <a href="/courses/${encodeURIComponent(course.id)}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            courseSearchInput.addEventListener('input', function () {
                clearTimeout(courseSearchTimeout);
                courseSearchTimeout = setTimeout(searchCourses, 300);
            });
        </script>
    @endpush
@endsection