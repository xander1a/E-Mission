<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Authorization System - RP Karongi College</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-gradient-to-r from-blue-600 to-blue-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <!-- Logo/Brand -->
                    <a href="{{ route('missions.index') }}" class="flex items-center space-x-2 text-white hover:text-blue-100 transition-colors duration-200">
                        <i class="fas fa-paper-plane text-xl"></i>
                        <span class="font-bold text-lg hidden sm:block">Mission Authorization System</span>
                        <span class="font-bold text-lg sm:hidden">MAS</span>
                    </a>
                    
                    <!-- Main Navigation -->
                    <div class="hidden md:flex items-center space-x-1 ml-10">
                        <a href="{{ route('missions.index') }}" class="flex items-center space-x-2 px-4 py-2 text-white hover:bg-blue-500 rounded-lg transition-all duration-200 group">
                            <i class="fas fa-list-check group-hover:scale-110 transition-transform"></i>
                            <span>Missions</span>
                        </a>
                        
                        <!-- Admin Only Links -->
                        @if (Auth::user()->function === 'Administrator')
                        <a href="{{ route('missions.create') }}" class="flex items-center space-x-2 px-4 py-2 text-white hover:bg-blue-500 rounded-lg transition-all duration-200 group">
                            <i class="fas fa-plus-circle group-hover:scale-110 transition-transform"></i>
                            <span>New Mission</span>
                        </a>
                        
                        <a href="/users" class="flex items-center space-x-2 px-4 py-2 text-white hover:bg-blue-500 rounded-lg transition-all duration-200 group">
                            <i class="fas fa-users-cog group-hover:scale-110 transition-transform"></i>
                            <span>Manage Users</span>
                        </a>
                        @endif
                    </div>
                </div>
                
                <!-- Right Side Navigation -->
                <div class="flex items-center space-x-4">
                    <!-- User Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 px-4 py-2 text-white hover:bg-blue-500 rounded-lg transition-all duration-200">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-2">
                                <a href="#" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                    <i class="fas fa-cog w-5"></i>
                                    <span>Profile</span>
                                </a>
                                <hr class="my-2 border-gray-200">
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center space-x-3 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors">
                                    <i class="fas fa-sign-out-alt w-5"></i>
                                    <span>Logout</span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-white hover:text-blue-100 focus:outline-none" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-blue-700 border-t border-blue-600">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('missions.index') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-600 rounded-lg transition-all">
                    <i class="fas fa-list-check w-5"></i>
                    <span>Missions</span>
                </a>
                @if (Auth::user()->function === 'Administrator')
                <a href="{{ route('missions.create') }}" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-600 rounded-lg transition-all">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span>New Mission</span>
                </a>
                <a href="/users" class="flex items-center space-x-3 px-4 py-3 text-white hover:bg-blue-600 rounded-lg transition-all">
                    <i class="fas fa-users-cog w-5"></i>
                    <span>Manage Users</span>
                </a>
                @endif
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <footer class="bg-gray-100 mt-auto py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <h5 class="font-bold text-gray-800">RP Karongi College</h5>
                    <p class="text-gray-600">Mission Authorization System</p>
                </div>
                <div class="text-center md:text-right">
                    <p class="font-semibold text-gray-700">"Skills for a better Destiny"</p>
                    <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} RP Karongi College. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>