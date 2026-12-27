@extends('layouts.app')

@section('title', 'Register')

@section('content')
<section class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Get started</p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">Create your account</h1>
    </div>

    @include('partials.errors')

    <form class="grid gap-5" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="name">Name</label>
            <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" id="name" name="name" placeholder="Name" value="{{ old('name') }}">
            @error('name')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="email">Email</label>
            <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" id="email" type="email" name="email" placeholder="Email" value="{{ old('email') }}">
            @error('email')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="password">Password</label>
            <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" id="password" type="password" name="password" placeholder="Password">
            @error('password')
                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700" for="password_confirmation">Confirm password</label>
            <input class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm password">
        </div>
        <button class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" type="submit">Register</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account?
        <a class="font-semibold text-blue-700 underline decoration-transparent underline-offset-4 hover:text-blue-900 hover:decoration-current" href="{{ route('login') }}">Login</a>
    </p>
</section>
@endsection
