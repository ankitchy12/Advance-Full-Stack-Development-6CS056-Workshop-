@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div>
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students">
    </div>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div>
        <button type="button" id="student-previous">Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next">Next</button>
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
                    return '<tr><td colspan="5">No students found.</td></tr>';
                }

                return data.students.map((student) => `
                    <tr>
                        <td>${escapeStudentHtml(student.id)}</td>
                        <td>${escapeStudentHtml(student.name)}</td>
                        <td>${escapeStudentHtml(student.email)}</td>
                        <td>${escapeStudentHtml(student.phone)}</td>
                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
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

                    studentTableBody.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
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