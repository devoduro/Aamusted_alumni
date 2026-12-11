<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Member Portal') - USTED Alumni Association</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // USTED brand: maroon #9E1C60 and gold #F5AD18. The portal's old indigo/purple/pink utilities now resolve to the brand palette.
        const maroon = {50:'#fdf2f8',100:'#fbe6f1',200:'#f6c9de',300:'#ee9ec1',400:'#d9609a',500:'#b92f78',600:'#9E1C60',700:'#8B1854',800:'#721546',900:'#5c1239'};
        const gold = {50:'#fffaeb',100:'#fef0c7',200:'#fde08a',300:'#fbcc57',400:'#f8bc34',500:'#F5AD18',600:'#db9410',700:'#b8760c',800:'#945d0f',900:'#7a4c10'};
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'] }, colors: { indigo: maroon, purple: maroon, violet: maroon, pink: gold, primary: maroon } } } };
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .sidebar-transition { transition: all 0.3s ease-in-out; }
        .gradient-bg { background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Mobile menu overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transform -translate-x-full lg:translate-x-0 sidebar-transition">
        <!-- Sidebar Header -->
        <div class="flex items-center justify-between h-16 px-6 gradient-bg">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-white rounded-full flex items-center justify-center overflow-hidden"><img src="{{ asset('images/logos/logo.png') }}" alt="USTED" class="w-7 h-7 object-contain"></div>
                <h1 class="text-white font-bold text-base leading-tight">USTED Alumni</h1>
            </div>
            <button id="close-sidebar" class="text-white lg:hidden">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Member Info -->
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                    @if(auth('member')->user()->photo_path)
                        <img src="{{ asset('storage/' . auth('member')->user()->photo_path) }}" alt="{{ auth('member')->user()->full_name }}" class="w-10 h-10 rounded-full object-cover object-top">
                    @else
                        <i class="fas fa-user text-gray-500"></i>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth('member')->user()->full_name }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth('member')->user()->student_id ?: auth('member')->user()->member_id }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="mt-6 px-3">
            <div class="space-y-1">
                <a href="{{ route('member.dashboard') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.dashboard') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.dashboard') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-home mr-3 w-5 text-center"></i>Dashboard
                </a>
                <a href="{{ route('member.profile') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.profile*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.profile*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-user mr-3 w-5 text-center"></i>My Profile
                </a>
                <a href="{{ route('member.find-mentors') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.find-mentors') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.find-mentors') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-user-friends mr-3 w-5 text-center"></i>Find Mentors
                </a>
                @if(\App\Models\Member::viewerHasPaidDues())
                <a href="{{ route('jobs.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('jobs.*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('jobs.*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-briefcase mr-3 w-5 text-center"></i>Job Opportunities
                </a>
                @endif
                <a href="{{ route('member.events.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.events*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.events*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-calendar-alt mr-3 w-5 text-center"></i>Events
                </a>
                <a href="{{ route('member.dashboard') }}#donate-section" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-credit-card mr-3 w-5 text-center"></i>Pay Dues
                </a>
                <a href="{{ route('member.payments.history') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.payments.*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.payments.*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-receipt mr-3 w-5 text-center"></i>Payment History
                </a>

                <div class="border-t border-gray-200 my-4"></div>

                <a href="{{ route('member.settings.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.settings*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.settings*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-cog mr-3 w-5 text-center"></i>Settings
                </a>
                <a href="{{ route('member.help.index') }}" class="flex items-center px-3 py-2.5 text-sm font-semibold rounded-xl {{ request()->routeIs('member.help*') ? 'text-white shadow' : 'text-gray-700 hover:bg-gray-100' }}" style="{{ request()->routeIs('member.help*') ? 'background:#9E1C60' : '' }}">
                    <i class="fas fa-question-circle mr-3 w-5 text-center"></i>Help & Support
                </a>

                <form method="POST" action="{{ route('member.logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                        <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>Logout
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="lg:pl-64">
        <!-- Top Navigation -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="text-gray-500 hover:text-gray-700 lg:hidden">
                    <i class="fas fa-bars text-xl"></i>
                </button>

                <!-- Page Title -->
                <div class="flex-1 lg:flex-none">
                    <h1 class="text-xl font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                </div>

                <!-- Top Navigation Items -->
                <div class="flex items-center space-x-4">
                    <!-- Notifications -->
                    <div class="relative">
                        <button class="text-gray-500 hover:text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full"></span>
                        </button>
                    </div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profile-dropdown-button" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 p-2 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                @if(auth('member')->user()->photo_path)
                                    <img src="{{ asset('storage/' . auth('member')->user()->photo_path) }}" alt="{{ auth('member')->user()->full_name }}" class="w-6 h-6 rounded-full object-cover object-top">
                                @else
                                    <i class="fas fa-user text-gray-500 text-sm"></i>
                                @endif
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="profile-dropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 hidden z-50">
                            <div class="py-2">
                                <a href="{{ route('member.profile') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-3"></i>Profile
                                </a>
                                <a href="{{ route('member.settings.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-3"></i>Settings
                                </a>
                                <div class="border-t border-gray-200 my-1"></div>
                                <form method="POST" action="{{ route('member.logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <main>
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg" role="alert">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Mobile menu functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const sidebar = document.getElementById('sidebar');
        const closeSidebar = document.getElementById('close-sidebar');
        const overlay = document.getElementById('mobile-menu-overlay');

        mobileMenuButton?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        closeSidebar?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        // Profile dropdown functionality
        const profileDropdownButton = document.getElementById('profile-dropdown-button');
        const profileDropdown = document.getElementById('profile-dropdown');

        profileDropdownButton?.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', () => {
            profileDropdown?.classList.add('hidden');
        });

        // Auto-hide flash messages
        setTimeout(() => {
            const alerts = document.querySelectorAll('[role="alert"]');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
