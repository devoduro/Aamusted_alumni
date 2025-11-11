<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>AAMUSTED Alumni Database System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
        <!-- Navigation Header -->
        <nav class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-600 to-primary-800 rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-900">AAMUSTED Alumni</h1>
                            <p class="text-xs text-gray-500">Old Students Association</p>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="/alumni" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Alumni Directory</a>
                        <a href="#about" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">About</a>
                        <a href="#contact" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Contact</a>
                    </div>

                    <!-- Auth Links -->
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">
                                    Log in
                                </a>
                                @if (Route::has('register'))
                                    <a href="/alumni/register" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        Join Alumni
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative overflow-hidden py-20 lg:py-32">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 via-purple-600/10 to-indigo-600/10"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-indigo-600 rounded-full flex items-center justify-center mx-auto mb-8 shadow-2xl">
                        <i class="fas fa-graduation-cap text-white text-4xl"></i>
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent mb-6">
                        🎓 AAMUSTED Alumni
                    </h1>
                    <p class="text-xl lg:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto">
                        Welcome to the official database system of the AAMUSTED Old Students Association. 
                        Connect with fellow graduates, explore career opportunities, and strengthen our alumni network.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/alumni" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-users mr-2"></i>Browse Alumni Directory
                        </a>
                        <a href="/alumni/register" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl border-2 border-blue-600 hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-user-plus mr-2"></i>Register as Alumni
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Alumni Network Features</h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Discover the powerful features that connect AAMUSTED graduates worldwide
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Alumni Directory -->
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-8 border border-blue-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Alumni Directory</h3>
                        <p class="text-gray-600 mb-6">Search and connect with fellow AAMUSTED graduates by graduation year, faculty, department, or location.</p>
                        <a href="/alumni" class="text-blue-600 font-semibold hover:text-blue-700 transition-colors">
                            Explore Directory <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Mentorship Program -->
                    <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-3xl p-8 border border-purple-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-hands-helping text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Mentorship Program</h3>
                        <p class="text-gray-600 mb-6">Connect experienced alumni with recent graduates for career guidance and professional development.</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700 transition-colors">
                            Join Program <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Job Board -->
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-3xl p-8 border border-green-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-briefcase text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Career Opportunities</h3>
                        <p class="text-gray-600 mb-6">Discover job openings posted by alumni-owned businesses and partner organizations.</p>
                        <a href="#" class="text-green-600 font-semibold hover:text-green-700 transition-colors">
                            View Jobs <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Digital ID Cards -->
                    <div class="bg-gradient-to-br from-orange-50 to-red-50 rounded-3xl p-8 border border-orange-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-id-card text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Digital ID Cards</h3>
                        <p class="text-gray-600 mb-6">Get your official AAMUSTED Alumni digital ID card with QR code verification.</p>
                        <a href="#" class="text-orange-600 font-semibold hover:text-orange-700 transition-colors">
                            Get ID Card <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Alumni Events -->
                    <div class="bg-gradient-to-br from-teal-50 to-cyan-50 rounded-3xl p-8 border border-teal-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-cyan-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-calendar-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Alumni Events</h3>
                        <p class="text-gray-600 mb-6">Stay updated on reunions, networking events, and professional development workshops.</p>
                        <a href="#" class="text-teal-600 font-semibold hover:text-teal-700 transition-colors">
                            View Events <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>

                    <!-- Success Stories -->
                    <div class="bg-gradient-to-br from-yellow-50 to-amber-50 rounded-3xl p-8 border border-yellow-100 hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-amber-600 rounded-2xl flex items-center justify-center mb-6">
                            <i class="fas fa-trophy text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">Success Stories</h3>
                        <p class="text-gray-600 mb-6">Read inspiring stories of AAMUSTED alumni making impact in their fields worldwide.</p>
                        <a href="#" class="text-yellow-600 font-semibold hover:text-yellow-700 transition-colors">
                            Read Stories <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl font-bold text-white mb-4">Alumni Network by Numbers</h2>
                    <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                        Our growing community of AAMUSTED graduates making impact worldwide
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-white mb-2">1,500+</div>
                        <div class="text-blue-100 text-lg">Registered Alumni</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-white mb-2">50+</div>
                        <div class="text-blue-100 text-lg">Countries Represented</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-white mb-2">200+</div>
                        <div class="text-blue-100 text-lg">Active Mentorships</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-white mb-2">100+</div>
                        <div class="text-blue-100 text-lg">Job Opportunities</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Logo and Description -->
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary-600 to-primary-800 rounded-lg flex items-center justify-center">
                                <i class="fas fa-graduation-cap text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">AAMUSTED Alumni</h3>
                                <p class="text-gray-400 text-sm">Old Students Association</p>
                            </div>
                        </div>
                        <p class="text-gray-400 mb-6 max-w-md">
                            Connecting generations of AAMUSTED graduates through innovative alumni network management and engagement.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2">
                            <li><a href="/alumni" class="text-gray-400 hover:text-white transition-colors">Alumni Directory</a></li>
                            <li><a href="/alumni/register" class="text-gray-400 hover:text-white transition-colors">Register</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Mentorship</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Job Board</a></li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Contact</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><i class="fas fa-envelope mr-2"></i>alumni@aamusted.edu.gh</li>
                            <li><i class="fas fa-phone mr-2"></i>+233 XX XXX XXXX</li>
                            <li><i class="fas fa-map-marker-alt mr-2"></i>AAMUSTED Campus, Ghana</li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                    <p>&copy; {{ date('Y') }} AAMUSTED Old Students Association. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
