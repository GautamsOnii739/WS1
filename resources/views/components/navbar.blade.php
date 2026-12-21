<nav style="display:flex; gap:16px; padding:12px; align-items:center;">
    @guest
        <a href="/register">Register</a>
        <a href="/login">Login</a>
    @endguest

    @auth
        <a href="/courses">Courses</a>
        <a href="/students">Students</a>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>
