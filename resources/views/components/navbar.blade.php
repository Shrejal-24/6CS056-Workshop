<nav>
    @auth
        <a href="{{ route('courses.index') }}">Courses</a> |
        <a href="{{ route('students.index') }}">Students</a> |

        <span>Signed in as <strong>{{ auth()->user()->name }}</strong></span>

        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('register') }}">Register</a> |
        <a href="{{ route('login') }}">Login</a>
    @endguest
</nav>
