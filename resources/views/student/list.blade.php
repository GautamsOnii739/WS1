@extends('layouts.app')

@section('title', 'Students')

@section('content')
<section class="space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Training Institute</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Students</h1>
            <p class="mt-2 text-sm text-gray-600">Browse student records and manage their profiles.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('students.create') }}">Add Student</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="student-search">Search students</label>
            <input class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="search" id="student-search" placeholder="Search by student name or email...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">ID</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Name</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Email</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Phone</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700" id="student-table-body"></tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5" id="student-pagination">
            <span class="text-sm font-medium text-gray-600" id="student-page">Page 1</span>
            <div class="flex gap-2">
                <button class="inline-flex min-h-10 flex-1 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 sm:flex-none" type="button" id="student-previous" disabled>Previous</button>
                <button class="inline-flex min-h-10 flex-1 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 sm:flex-none" type="button" id="student-next" disabled>Next</button>
            </div>
        </div>
    </section>
</section>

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
        tableBody.innerHTML = `<tr><td class="px-4 py-8 text-center text-sm text-gray-500" colspan="5">${message}</td></tr>`;
    }

    function renderStudents(students) {
        if (students.length === 0) {
            showMessage('No students found.');
            return;
        }

        tableBody.innerHTML = students.map(student => `
            <tr class="transition-colors hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="${studentUrl(studentShowUrl, student.id)}">View</a>
                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="${studentUrl(studentEditUrl, student.id)}">Edit</a>
                    <form class="inline" action="${studentUrl(studentDestroyUrl, student.id)}" method="POST" style="display:inline"
                          onsubmit="return confirm('Delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="min-h-9 cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" type="submit">Delete</button>
                    </form>
                    </div>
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
