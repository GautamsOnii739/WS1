<nav class="bg-gray-900 text-white shadow-sm" aria-label="Primary navigation">
    <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-4 px-4 py-4 sm:px-6 md:flex-row lg:px-8">
        <a class="text-center text-xl font-bold tracking-tight text-white" href="{{ auth()->check() ? route('courses.index') : route('login') }}">
            Training Institute
        </a>

        <div class="flex w-full flex-col items-stretch justify-center gap-2 sm:flex-row sm:items-center md:w-auto">
            @guest
                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-md px-4 py-2 text-center text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('register'),
                        'text-gray-300' => ! request()->routeIs('register'),
                    ])
                >Register</a>
                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-4 py-2 text-center text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('login'),
                        'text-gray-300' => ! request()->routeIs('login'),
                    ])
                >Login</a>
            @endguest

            @auth
                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-4 py-2 text-center text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('courses.*'),
                        'text-gray-300' => ! request()->routeIs('courses.*'),
                    ])
                    @if (request()->routeIs('courses.*')) aria-current="page" @endif
                >Courses</a>
                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-4 py-2 text-center text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white',
                        'bg-gray-800 text-white' => request()->routeIs('students.*'),
                        'text-gray-300' => ! request()->routeIs('students.*'),
                    ])
                    @if (request()->routeIs('students.*')) aria-current="page" @endif
                >Students</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full rounded-md px-4 py-2 text-sm font-medium text-gray-300 transition-colors hover:bg-gray-800 hover:text-white sm:w-auto" type="submit">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
