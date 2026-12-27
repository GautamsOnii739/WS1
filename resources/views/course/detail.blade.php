@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
<section class="space-y-6">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Course management</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Course Details</h1>
        <p class="mt-2 text-sm text-gray-600">View the course information and status.</p>
    </div>

    <dl class="grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-8">
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">ID:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Name:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4 sm:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Description:</dt>
            <dd class="mt-1 text-base text-gray-900">{{ $course->description }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Duration:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Fee:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->fee }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Difficulty:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->difficulty }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Active:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
        </div>
    </dl>

    <div class="flex flex-col gap-3 sm:flex-row">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('courses.edit', $course) }}">Edit Course</a>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('courses.index') }}">Back to Courses</a>
    </div>
</section>
@endsection