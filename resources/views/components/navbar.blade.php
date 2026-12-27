
<nav class="text-white px-4 py-4 sm:px-6"
     style="background-color: #D96B27;">

    <div class="max-w-7xl mx-auto flex flex-col gap-4
                md:flex-row md:items-center md:justify-between">

        <a href="{{ url('/') }}"
           class="text-xl font-bold hover:text-orange-100 transition">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4">

            @guest
                <a href="{{ route('register') }}"
                   class="hover:text-orange-200 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="hover:text-orange-200 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="hover:text-orange-200 transition
                   {{ request()->routeIs('courses.*') ? 'font-bold underline underline-offset-4' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="hover:text-orange-200 transition
                   {{ request()->routeIs('students.*') ? 'font-bold underline underline-offset-4' : '' }}">
                    Students
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-md transition hover:opacity-90"
                            style="background-color: #BD5819;">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
