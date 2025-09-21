<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookingHub - Your Ultimate Booking Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#3b82f6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-indigo-50 min-h-screen">
    <!-- Navigation Header -->
    <nav class="bg-white/90 backdrop-blur-md shadow-lg border-b border-indigo-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">BookingHub</h1>
                        <p class="text-xs text-slate-500">Ultimate Booking Platform</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-slate-700 hover:text-indigo-600 font-medium transition-colors duration-300">Home</a>
                    <a href="{{ route('listings') }}" class="text-slate-700 hover:text-indigo-600 font-medium transition-colors duration-300">Browse Listings</a>
                    
                    @if(session('user_logged_in'))
                        @if(session('user')['role'] === 'Creator')
                            <a href="{{ route('creator.listings') }}" class="text-slate-700 hover:text-indigo-600 font-medium transition-colors duration-300">My Listings</a>
                        @else
                            <a href="{{ route('bookings') }}" class="text-slate-700 hover:text-indigo-600 font-medium transition-colors duration-300">My Bookings</a>
                        @endif
                    @endif
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    @if(session('user_logged_in'))
                        <div class="relative group">
                            <button class="flex items-center space-x-2 px-4 py-2 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                                <img src="{{ session('user')['avatar'] }}" alt="Avatar" class="w-6 h-6 rounded-full">
                                <span>{{ session('user')['name'] }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                                <div class="py-2">
                                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-300">
                                        <i class="fas fa-tachometer-alt w-5"></i>
                                        <span class="ml-2">Dashboard</span>
                                    </a>
                                    <a href="{{ route('profile') }}" class="flex items-center px-4 py-2 text-slate-700 hover:bg-indigo-50 hover:text-indigo-600 transition-colors duration-300">
                                        <i class="fas fa-user w-5"></i>
                                        <span class="ml-2">Profile</span>
                                    </a>
                                    <div class="border-t border-slate-200 my-1"></div>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center px-4 py-2 text-red-600 hover:bg-red-50 transition-colors duration-300">
                                            <i class="fas fa-sign-out-alt w-5"></i>
                                            <span class="ml-2">Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('login') }}" class="px-4 py-2 text-indigo-600 hover:text-indigo-700 font-semibold transition-colors duration-300">Login</a>
                            <a href="{{ route('register') }}" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">Sign Up</a>
                        </div>
                    @endif

                    <!-- Admin Panel Link -->
                    <a href="{{ route('admin.login') }}" class="hidden md:flex items-center px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg font-medium transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-cog mr-2"></i>
                        <span class="text-sm">Admin</span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden p-2 text-slate-700 hover:text-indigo-600" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden bg-white border-t border-slate-200 hidden" id="mobile-menu">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">Home</a>
                <a href="{{ route('listings') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">Browse Listings</a>
                
                @if(session('user_logged_in'))
                    @if(session('user')['role'] === 'Creator')
                        <a href="{{ route('creator.listings') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">My Listings</a>
                    @else
                        <a href="{{ route('bookings') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">My Bookings</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">Dashboard</a>
                    <a href="{{ route('profile') }}" class="block text-slate-700 hover:text-indigo-600 font-medium">Profile</a>
                @else
                    <a href="{{ route('login') }}" class="block text-indigo-600 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="block text-indigo-600 font-medium">Sign Up</a>
                @endif
                
                <a href="{{ route('admin.login') }}" class="block text-slate-800 font-medium">Admin Panel</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-16 mt-16">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Four Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                
                <!-- Column 1: Company Info -->
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar-check text-white text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold">BookingHub</h3>
                    </div>
                    <p class="text-slate-300 text-sm mb-4 leading-relaxed">
                        Your ultimate booking platform connecting creators with customers. Discover amazing experiences and book with confidence.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-indigo-600 transition-colors duration-300">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-indigo-600 transition-colors duration-300">
                            <i class="fab fa-twitter text-sm"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-indigo-600 transition-colors duration-300">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Home</a></li>
                        <li><a href="{{ route('listings') }}" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Browse Listings</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">About Us</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Contact</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Help Center</a></li>
                    </ul>
                </div>

                <!-- Column 3: For Users -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">For Users</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('register') }}" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Sign Up</a></li>
                        <li><a href="{{ route('login') }}" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Login</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Become a Creator</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Safety Guidelines</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-300 text-sm">Community</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-3">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-slate-300 text-sm">123 Platform Street</p>
                                <p class="text-slate-300 text-sm">Suite 100, Tech City, TC 12345</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-phone text-slate-400"></i>
                            <p class="text-slate-300 text-sm">+1 (555) 123-BOOK</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-envelope text-slate-400"></i>
                            <p class="text-slate-300 text-sm">support@bookinghub.com</p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-slate-400"></i>
                            <p class="text-slate-300 text-sm">24/7 Customer Support</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Border and Copyright -->
            <div class="border-t border-slate-700 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <!-- Left: Copyright -->
                    <div class="text-sm text-slate-400 mb-4 md:mb-0">
                        © {{ date('Y') }} BookingHub. All rights reserved.
                    </div>
                    
                    <!-- Center: Privacy Links -->
                    <div class="flex space-x-6 mb-4 md:mb-0">
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Privacy Policy</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Terms of Service</a>
                        <a href="#" class="text-slate-400 hover:text-white transition-colors duration-300 text-sm">Cookie Policy</a>
                    </div>
                    
                    <!-- Right: LaraCopilot Branding -->
                    <div class="text-sm text-slate-400">
                        Made with ❤️ <span class="text-white font-medium">LaraCopilot</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        $('#mobile-menu-btn').click(function() {
            $('#mobile-menu').toggleClass('hidden');
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').click(function(e) {
            e.preventDefault();
            var target = $(this.getAttribute('href'));
            if(target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
            }
        });

        // Add scroll effect to navigation
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('nav').addClass('shadow-xl').removeClass('shadow-lg');
            } else {
                $('nav').addClass('shadow-lg').removeClass('shadow-xl');
            }
        });
    </script>
</body>
</html>