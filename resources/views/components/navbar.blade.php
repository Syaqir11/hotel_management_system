<nav class="bg-white shadow-lg auto-">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo/Brand -->
            <div class="">
                <a href="{{ route('homepage.index') }}" class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">Hotel</span>
                    <span class="text-2xl font-light text-gray-700 ml-2">Koyo</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex md:items-center md:space-x-8">
                <a href="{{ route('homepage.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                    Home
                </a>
                <a href="{{ route('room_types.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                    Rooms
                </a>
                @auth
                <a href="{{ route('booking.history')}}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                    My Bookings
                </a>
                @endauth
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                @auth
                    <!-- User Info & Logout -->
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700 text-sm font-medium">
                            Welcome, {{ Auth::user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                Logout
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Login Button -->
                    <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
    
</nav>
