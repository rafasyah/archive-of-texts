<nav class="bg-gray-900 text-gray-100 border-b border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide text-white hover:text-indigo-400 transition">
                Archive Of Texts
            </a>

            <!-- Right Section (Works + Auth Buttons) -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('works.index') }}"
                    class="text-sm font-medium text-gray-300 hover:text-white transition">
                    {{ __('Works') }}
                </a>

                @guest
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        {{ __('Login') }}
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg transition">
                        {{ __('Register') }}
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                        {{ __('Dashboard') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-800 rounded-lg transition">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                @endguest
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-toggle"
                    class="text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-md">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden border-t border-gray-700 bg-gray-800">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('works.index') }}" class="block text-gray-300 hover:text-white transition">
                {{ __('Works') }}
            </a>
            @guest
                <a href="{{ route('login') }}" 
                    class="block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700">
                    {{ __('Login') }}
                </a>
                <a href="{{ route('register') }}" 
                    class="block px-3 py-2 rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-500">
                    {{ __('Register') }}
                </a>
            @else
                <a href="{{ route('dashboard') }}" 
                    class="block px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700">
                    {{ __('Dashboard') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white hover:bg-gray-700">
                        {{ __('Log Out') }}
                    </button>
                </form>
            @endguest
        </div>
    </div>

    <script>
        const toggleButton = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        toggleButton.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    </script>
</nav>
