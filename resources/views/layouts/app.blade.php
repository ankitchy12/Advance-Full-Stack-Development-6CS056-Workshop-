<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    <nav style="padding: 10px 0;">
        @auth
            <a href="{{ route('courses.index') }}">Courses</a> |
            <a href="{{ route('students.index') }}">Students</a> |
            
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" style="cursor: pointer; background: none; border: none; color: blue; text-decoration: underline; padding: 0; font-family: inherit; font-size: inherit;">
                    Log Out
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}">Register</a> |
            <a href="{{ route('login') }}">Login</a>
        @endguest
    </nav>
    <hr>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @yield('content')
    @stack('scripts')
</body>
</html>