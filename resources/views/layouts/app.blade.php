<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="flex min-h-screen flex-col">
        <nav class="bg-gray-900 text-white">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-4 py-4 md:flex-row md:items-center md:justify-between md:px-6">
                <a href="{{ route('courses.index') }}" class="text-lg font-semibold text-white">Training Institute</a>

                <div class="flex flex-col gap-2 md:flex-row md:items-center">
                    @auth
                        <a href="{{ route('courses.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                            Courses
                        </a>
                        <a href="{{ route('students.index') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                            Students
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white md:w-auto md:text-center">
                                Log Out
                            </button>
                        </form>
                    @endauth

                    @guest
                        <a href="{{ route('register') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                            Register
                        </a>
                        <a href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">
                            Login
                        </a>
                    @endguest
                </div>
            </div>
        </nav>

        <main class="mx-auto flex w-full max-w-6xl flex-1 px-4 py-6 md:px-6 md:py-8">
            <div class="w-full">
                @if(session('success'))
                    <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer class="border-t border-gray-200 bg-white py-4 text-center text-sm text-gray-500">
            <div class="mx-auto w-full max-w-6xl px-4 md:px-6">
                &copy; {{ date('Y') }} Training Institute
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>