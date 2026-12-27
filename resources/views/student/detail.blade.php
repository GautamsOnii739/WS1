@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<section class="space-y-6">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Student management</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Student Details</h1>
        <p class="mt-2 text-sm text-gray-600">View the student profile and contact information.</p>
    </div>

    <dl class="grid grid-cols-1 gap-4 rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-8">
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">ID:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Name:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Email:</dt>
            <dd class="mt-1 break-words text-base font-semibold text-gray-900">{{ $student->email }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Phone:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Date of Birth:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Age:</dt>
            <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
        </div>
        <div class="rounded-lg bg-gray-50 p-4 sm:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Address:</dt>
            <dd class="mt-1 text-base text-gray-900">{{ $student->address }}</dd>
        </div>
    </dl>

    <div class="flex flex-col gap-3 sm:flex-row">
        <a class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" href="{{ route('students.index') }}">Back to Students</a>
    </div>
</section>
@endsection