@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <div>
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search courses">
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-table-body">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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

                    courseTableBody.innerHTML = '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
                    console.error(error);
                }
            }

            function renderCourses(courses) {
                if (courses.length === 0) {
                    courseTableBody.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courseTableBody.innerHTML = courses.map((course) => `
                    <tr>
                        <td>${escapeCourseHtml(course.id)}</td>
                        <td>${escapeCourseHtml(course.name)}</td>
                        <td>${escapeCourseHtml(course.duration)}</td>
                        <td>${escapeCourseHtml(Number(course.fee).toFixed(2))}</td>
                        <td>${escapeCourseHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        <td>
                            <a href="/courses/${encodeURIComponent(course.id)}">View</a>
                            <a href="/courses/${encodeURIComponent(course.id)}/edit">Edit</a>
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