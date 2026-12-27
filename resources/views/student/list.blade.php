@extends('layouts.app')

@section('title', 'Students')

@section('content')
<h1>Students</h1>

<p>
    <a href="{{ route('students.create') }}">Create Student</a> |
    <a href="{{ route('courses.index') }}">Courses</a>
</p>

<input type="search" id="student-search" placeholder="Search students...">

<table>
    <thead>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
    </thead>
    <tbody id="student-table-body"></tbody>
</table>

<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next" disabled>Next</button>
</div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let searchTimeout;

    const searchInput = document.querySelector('#student-search');
    const tableBody = document.querySelector('#student-table-body');
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const studentDataUrl = @json(route('students.data'));
    const studentShowUrl = @json(route('students.show', ['student' => 'STUDENT_ID']));
    const studentEditUrl = @json(route('students.edit', ['student' => 'STUDENT_ID']));
    const studentDestroyUrl = @json(route('students.destroy', ['student' => 'STUDENT_ID']));

    function studentUrl(template, id) {
        return template.replace('STUDENT_ID', encodeURIComponent(id));
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function showMessage(message) {
        tableBody.innerHTML = `<tr><td colspan="5">${message}</td></tr>`;
    }

    function renderStudents(students) {
        if (students.length === 0) {
            showMessage('No students found.');
            return;
        }

        tableBody.innerHTML = students.map(student => `
            <tr>
                <td>${student.id}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td>
                    <a href="${studentUrl(studentShowUrl, student.id)}">View</a>
                    <a href="${studentUrl(studentEditUrl, student.id)}">Edit</a>
                    <form action="${studentUrl(studentDestroyUrl, student.id)}" method="POST" style="display:inline"
                          onsubmit="return confirm('Delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        `).join('');
    }

    function updateStudentPagination() {
        previousButton.disabled = currentStudentPage <= 1;
        nextButton.disabled = currentStudentPage >= lastStudentPage;
        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    async function loadStudents(page = 1) {
        studentController?.abort();
        studentController = new AbortController();

        const params = new URLSearchParams({ search: searchInput.value.trim(), page });

        try {
            const response = await fetch(`${studentDataUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: studentController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const data = await response.json();
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            renderStudents(data.students);
            updateStudentPagination();
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            showMessage('Could not load students. Please try again.');
        }
    }

    nextButton.addEventListener('click', () => {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    previousButton.addEventListener('click', () => {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => loadStudents(1), 300);
    });

    loadStudents(1);
</script>
@endsection
