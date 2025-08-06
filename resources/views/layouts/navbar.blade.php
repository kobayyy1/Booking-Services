<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <img src="https://th.bing.com/th/id/OIP.skCElFuEjiCxk0aI6Jf29wHaES?w=285&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                        alt="Bengkel Online Logo" class="h-8 w-auto" />
                    <span class="ml-2 text-xl font-bold text-gray-800">RBGarage</span>
                </div>
            </div>
            <div class="hidden md:ml-6 md:flex md:items-center md:space-x-32">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'border-b-2 border-blue-500 text-gray-900' : 'text-gray-500 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Home</a>
                <a href="{{ route('services') }}"
                    class="{{ request()->routeIs('services') ? 'border-b-2 border-blue-500 text-gray-900' : 'text-gray-500 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Services</a>
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'border-b-2 border-blue-500 text-gray-900' : 'text-gray-500 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-sm font-medium">About</a>
            </div> <a href="{{ route('bookings.index') }}"
                class="{{ request()->routeIs('bookings.index') ? 'border-b-2 border-blue-500 text-gray-900' : 'text-gray-500 hover:text-gray-700' }} inline-flex items-center px-1 pt-1 text-sm font-medium">Cek
                Bookings</a>
            <div class="flex items-center space-x-4">
                @auth
                    <!-- User Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-3 text-sm focus:outline-none">
                            <img class="h-8 w-8 rounded-full object-cover"
                                src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=0066CC&color=fff' }}"
                                alt="{{ Auth::user()->name }}">
                            <span class="hidden md:block text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95" @click.away="open = false"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <hr class="my-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="inline-block w-4 h-4 mr-2" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Login & Register buttons -->
                    <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700 text-sm font-medium">Login</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Alpine.js for dropdown functionality -->
