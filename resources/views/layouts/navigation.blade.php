<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">

    <!-- Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- Left -->
            <div class="flex items-center gap-10">

                <!-- Logo -->
                <a href="/" class="text-2xl font-bold text-red-500">
                    Kedai Wiguna
                </a>

                <!-- Menu -->
                <div class="hidden sm:flex gap-6">

                    <a href="{{ route('dashboard') }}"
                       class="text-gray-700 hover:text-red-500 transition">
                        Dashboard
                    </a>

                </div>

            </div>

            <!-- Right -->
            <div class="hidden sm:flex items-center gap-4">

                @auth

                    <!-- User Dropdown -->
                    <div class="flex items-center gap-3">

                        <div class="text-right">
                            <div class="font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </div>

                            <div class="text-sm text-gray-500">
                                {{ Auth::user()->email }}
                            </div>
                        </div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                Logout
                            </button>
                        </form>

                    </div>

                @else

                    <a href="{{ route('login') }}"
                       class="text-gray-700 hover:text-red-500">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                        Register
                    </a>

                @endauth

            </div>

            <!-- Mobile Button -->
            <div class="sm:hidden flex items-center">

                <button @click="open = ! open"
                        class="text-gray-700">

                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16">
                        </path>

                    </svg>

                </button>

            </div>

        </div>

    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden px-4 pb-4">

        <div class="flex flex-col gap-3">

            <a href="{{ route('dashboard') }}"
               class="text-gray-700">
                Dashboard
            </a>

            @auth

                <div class="border-t pt-3">

                    <div class="font-semibold">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ Auth::user()->email }}
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="w-full mt-3 bg-red-500 text-white py-2 rounded-lg">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}"
                   class="text-gray-700">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-red-500 text-white px-4 py-2 rounded-lg text-center">
                    Register
                </a>

            @endauth

        </div>

    </div>

</nav>