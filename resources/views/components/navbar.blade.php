<header class="bg-gray-900 text-white">
    <div class="w-full max-w-6xl mx-auto px-4 py-4 md:px-6 lg:px-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="flex items-center justify-center md:justify-start gap-2.5 text-white hover:opacity-90 transition">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-blue-600 text-sm font-bold text-white">
                TI
            </span>
            <span class="flex flex-col">
                <span class="text-base font-bold tracking-tight leading-none">Training Institute</span>
                <span class="text-xs text-gray-300 mt-0.5">Management System</span>
            </span>
        </a>

        <nav class="flex flex-wrap items-center justify-center gap-2 md:justify-end">
            <a
                href="{{ url('/') }}"
                class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->is('/') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
            >
                Overview
            </a>

            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <span class="hidden lg:inline-block mx-1 h-5 w-px bg-gray-700" aria-hidden="true"></span>
                <span class="hidden lg:inline-block px-2 text-xs text-gray-300">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>
                <a
                    href="{{ route('register') }}"
                    class="rounded-md px-3 py-2 text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </nav>
    </div>
</header>
