<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BookingHub Admin - Platform Management')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white min-h-screen fixed left-0 top-0 z-50">
            <div class="p-6">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-cogs text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold">BookingHub Admin</h2>
                        <p class="text-sm text-slate-300">Platform Management</p>
                    </div>
                </div>

                <!-- Admin User Info -->
                @if(session('admin_logged_in'))
                <div class="bg-slate-700/50 rounded-xl p-4 mb-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-shield text-white"></i>
                        </div>
                        <div>
                            <p class="font-semibold">{{ session('admin_user')['name'] }}</p>
                            <p class="text-xs text-slate-300">{{ session('admin_user')['role'] }}</p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Navigation -->
                <nav class="space-y-2">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors duration-200">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Users Management -->
                    <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-users w-5"></i>
                        <span>Users</span>
                    </a>

                    <!-- Listings Management -->
                    <a href="{{ route('admin.listings') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-list w-5"></i>
                        <span>Listings</span>
                    </a>

                    <!-- Bookings Management -->
                    <a href="{{ route('admin.bookings') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-calendar-check w-5"></i>
                        <span>Bookings</span>
                    </a>

                    <!-- Payments Management -->
                    <a href="{{ route('admin.payments') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-credit-card w-5"></i>
                        <span>Payments</span>
                    </a>

                    <!-- Settings -->
                    <a href="{{ route('admin.settings') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-cog w-5"></i>
                        <span>Settings</span>
                    </a>

                    <!-- Divider -->
                    <div class="border-t border-slate-700 my-4"></div>

                    <!-- Reports (Coming Soon) -->
                    <a href="#" onclick="alert('Reports feature coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Reports</span>
                        <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                    </a>

                    <!-- Analytics (Coming Soon) -->
                    <a href="#" onclick="alert('Advanced analytics coming soon!')" class="flex items-center space-x-3 px-4 py-3 text-slate-300 hover:text-white hover:bg-slate-700 rounded-lg transition-colors duration-200">
                        <i class="fas fa-chart-line w-5"></i>
                        <span>Analytics</span>
                        <span class="ml-auto text-xs bg-orange-500 text-white px-2 py-1 rounded-full">Soon</span>
                    </a>
                </nav>
            </div>

            <!-- Back to Website & Logout -->
            <div class="absolute bottom-0 left-0 right-0 p-6 space-y-3">
                <a href="/" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left w-4"></i>
                    <span>Back to Website</span>
                </a>
                
                @if(session('admin_logged_in'))
                <form action="{{ route('admin.logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center space-x-2 px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-all duration-300">
                        <i class="fas fa-sign-out-alt w-4"></i>
                        <span>Logout</span>
                    </button>
                </form>
                @endif
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-slate-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-slate-600">@yield('page-description', 'Welcome to BookingHub Admin Panel')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors duration-200">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- Quick Actions -->
                        <div class="relative group">
                            <button class="p-2 text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors duration-200">
                                <i class="fas fa-plus text-lg"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                <div class="py-2">
                                    <a href="#" class="flex items-center px-4 py-2 text-slate-700 hover:bg-slate-50 transition-colors duration-300">
                                        <i class="fas fa-user-plus w-5"></i>
                                        <span class="ml-2">Add User</span>
                                    </a>
                                    <a href="#" class="flex items-center px-4 py-2 text-slate-700 hover:bg-slate-50 transition-colors duration-300">
                                        <i class="fas fa-plus-circle w-5"></i>
                                        <span class="ml-2">New Listing</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Add active state to current navigation item
        $(document).ready(function() {
            var currentPath = window.location.pathname;
            $('nav a').each(function() {
                if ($(this).attr('href') === currentPath) {
                    $(this).removeClass('text-slate-300 hover:text-white hover:bg-slate-700')
                           .addClass('text-white bg-indigo-600');
                }
            });
        });

        // Auto-hide alerts
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Confirmation dialogs for delete actions
        $('.delete-btn').click(function(e) {
            if (!confirm('Are you sure you want to delete this item?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>