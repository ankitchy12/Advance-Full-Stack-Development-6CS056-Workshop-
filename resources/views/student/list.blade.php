@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage enrolled students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>

    <div class="mb-4 max-w-md">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
    <table class="w-full min-w-[600px]">
        <thead class="bg-gray-100">
            <tr>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">ID</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Name</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Email</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Phone</th>
                <th class="whitespace-nowrap px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Loading students...</td>
            </tr>
        </tbody>
    </table>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <button type="button" id="student-previous" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>

    @push('scripts')
        <script>
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let studentSearchTimeout;

            const studentSearchInput = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');
            const studentDataUrl = @json(route('students.data'));

            function escapeStudentHtml(value) {
                const element = document.createElement('div');
                element.textContent = value ?? '';
                return element.innerHTML;
            }

            function renderStudents(data) {
                if (data.students.length === 0) {
                    return '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td></tr>';
                }

                return data.students.map((student) => `
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeStudentHtml(student.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${escapeStudentHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeStudentHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeStudentHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-sm">
                            <div class="flex items-center gap-3">
                            <a href="/students/${encodeURIComponent(student.id)}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit" class="font-medium text-blue-600 hover:text-blue-800">Edit</a>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }

            function updateStudentPagination(currentPage, lastPage) {
                document.querySelector('#student-previous').disabled = currentPage === 1;
                document.querySelector('#student-next').disabled = currentPage === lastPage;
                document.querySelector('#student-page').textContent = `Page ${currentPage}`;
            }

            async function loadStudents(page = 1) {
                const search = studentSearchInput.value.trim();
                const url = new URL(studentDataUrl, window.location.origin);
                url.searchParams.set('page', page);

                if (search !== '') {
                    url.searchParams.set('search', search);
                }

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                try {
                    const response = await fetch(url, {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Student request failed (${response.status}).`);
                    }

                    const data = await response.json();
                    studentTableBody.innerHTML = renderStudents(data);
                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;
                    updateStudentPagination(currentStudentPage, lastStudentPage);
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Unable to load students. Please try again.</td></tr>';
                    console.error(error);
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                loadStudents(1);

                document.querySelector('#student-next').addEventListener('click', function () {
                    if (currentStudentPage < lastStudentPage) {
                        loadStudents(currentStudentPage + 1);
                    }
                });

                document.querySelector('#student-previous').addEventListener('click', function () {
                    if (currentStudentPage > 1) {
                        loadStudents(currentStudentPage - 1);
                    }
                });

                studentSearchInput.addEventListener('input', function () {
                    clearTimeout(studentSearchTimeout);
                    studentSearchTimeout = setTimeout(function () {
                        loadStudents(1);
                    }, 300);
                });
            });
        </script>
    @endpush
@endsection