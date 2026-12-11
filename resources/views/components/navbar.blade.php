<header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5 text-slate-900 hover:opacity-90 transition">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white shadow-xs">
                TI
            </span>
            <span class="flex flex-col">
                <span class="text-sm font-semibold tracking-tight leading-none">Training Institute</span>
                <span class="text-[11px] text-slate-500 mt-0.5">Management System</span>
            </span>
        </a>

        <nav class="flex items-center gap-1 sm:gap-2">
            <a
                href="{{ url('/') }}"
                class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->is('/') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                Overview
            </a>

            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    Students
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    Courses
                </a>

                <span class="hidden sm:inline-block mx-1 h-5 w-px bg-slate-200" aria-hidden="true"></span>
                <span class="hidden md:inline-block px-2 text-xs font-medium text-slate-500">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50 transition cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    Login
                </a>
                <a
                    href="{{ route('register') }}"
                    class="rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 transition"
                >
                    Register
                </a>
            @endguest
        </nav>
    </div>
</header>
