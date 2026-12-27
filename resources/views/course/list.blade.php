@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<section class="space-y-6">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Training Institute</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-2 text-sm text-gray-600">Browse courses and manage their details.</p>
        </div>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('courses.create') }}">Add Course</a>
    </header>

    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-5">
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="course-search">Search courses</label>
            <input class="w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="search" id="course-search" placeholder="Search by course name...">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">ID</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Name</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Duration (weeks)</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Active</th>
                        <th class="whitespace-nowrap px-4 py-3" scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700" id="course-results">
                    @forelse($courses as $course)
                        <tr class="transition-colors hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="{{ route('courses.show', $course) }}">View</a>
                                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="{{ route('courses.edit', $course) }}">Edit</a>
                                    <form class="inline" action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline"
                                          onsubmit="return confirm('Delete this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="min-h-9 cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="px-4 py-8 text-center text-sm text-gray-500" colspan="7">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</section>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const courseSearchUrl = @json(route('courses.search'));
    const courseShowUrl = @json(route('courses.show', ['course' => 'COURSE_ID']));
    const courseEditUrl = @json(route('courses.edit', ['course' => 'COURSE_ID']));
    const courseDestroyUrl = @json(route('courses.destroy', ['course' => 'COURSE_ID']));
    let searchTimeout;
    let courseController = null;

    function courseUrl(template, id) {
        return template.replace('COURSE_ID', encodeURIComponent(id));
    }

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    function showMessage(message) {
        courseResults.innerHTML = `<tr><td class="px-4 py-8 text-center text-sm text-gray-500" colspan="7">${message}</td></tr>`;
    }

    function buildTableRow(course) {
        return `
            <tr class="transition-colors hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3">${course.id}</td>
                <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.duration}</td>
                <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <div class="flex items-center gap-3">
                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="${courseUrl(courseShowUrl, course.id)}">View</a>
                    <a class="font-medium text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="${courseUrl(courseEditUrl, course.id)}">Edit</a>
                    <form class="inline" action="${courseUrl(courseDestroyUrl, course.id)}" method="POST" style="display:inline"
                          onsubmit="return confirm('Delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="min-h-9 cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600" type="submit">Delete</button>
                    </form>
                    </div>
                </td>
            </tr>`;
    }

    async function searchCourses(search) {
        courseController?.abort();
        courseController = new AbortController();

        try {
            const params = new URLSearchParams({ search });
            const response = await fetch(`${courseSearchUrl}?${params}`, {
                headers: { Accept: 'application/json' },
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                showMessage('No courses found.');
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            showMessage('Could not load courses. Please try again.');
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => searchCourses(this.value), 300);
    });
</script>
@endsection
