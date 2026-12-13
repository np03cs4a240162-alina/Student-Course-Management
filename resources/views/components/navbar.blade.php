<nav style="padding: 15px; background: #eeeeee;">

    <a href="/" style="margin-right: 20px;">
        Home
    </a>

    @guest

        <a href="{{ route('register') }}" style="margin-right: 20px;">
            Register
        </a>

        <a href="{{ route('login') }}">
            Login
        </a>

    @endguest

    @auth

        <a href="{{ route('courses.index') }}" style="margin-right: 20px;">
            Courses
        </a>

        <a href="{{ route('students.index') }}" style="margin-right: 20px;">
            Students
        </a>

        <span style="margin-right: 20px;">
            Welcome, {{ Auth::user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf

            <button type="submit">
                Logout
            </button>
        </form>

    @endauth

</nav>
