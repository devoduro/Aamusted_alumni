<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AAMUSTED Alumni Directory - Connect with Fellow Graduates</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    
    <style>
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Blob animations */
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }
            33% {
                transform: translate(30px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }
        
        .animate-blob {
            animation: blob 7s infinite;
        }
        
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        
        /* Custom Tailwind colors */
        .text-primary-400 { color: #C94B8A; }
        .text-primary-500 { color: #B03375; }
        .text-primary-600 { color: #9E1C60; }
        .text-primary-700 { color: #8B1854; }
        .text-primary-100 { color: #F5E6ED; }
        .bg-primary-50 { background-color: #FDF5F8; }
        .bg-primary-100 { background-color: #F5E6ED; }
        .bg-primary-200 { background-color: #E8C9D9; }
        .bg-primary-400 { background-color: #C94B8A; }
        .bg-primary-500 { background-color: #B03375; }
        .bg-primary-600 { background-color: #9E1C60; }
        .bg-primary-700 { background-color: #8B1854; }
        .bg-primary-800 { background-color: #781448; }
        .border-primary-100 { border-color: #F5E6ED; }
        .border-primary-200 { border-color: #E8C9D9; }
        .border-primary-500 { border-color: #B03375; }
        
        .text-secondary-500 { color: #F5AD18; }
        .text-secondary-600 { color: #D99A14; }
        .text-secondary-700 { color: #D99A14; }
        .bg-secondary-50 { background-color: #FEF9F0; }
        .bg-secondary-100 { background-color: #FEF3E0; }
        .bg-secondary-500 { background-color: #F5AD18; }
        .bg-secondary-600 { background-color: #D99A14; }
        .bg-secondary-700 { background-color: #BD8711; }
        .border-secondary-100 { border-color: #FEF3E0; }
        .border-secondary-500 { border-color: #F5AD18; }
        
        .text-accent-500 { color: #228B22; }
        .text-accent-600 { color: #228B22; }
        .text-accent-700 { color: #1E7A1E; }
        .bg-accent-50 { background-color: #F0F9F0; }
        .bg-accent-100 { background-color: #D4F1D4; }
        .bg-accent-500 { background-color: #228B22; }
        .bg-accent-600 { background-color: #1E7A1E; }
        .bg-accent-700 { background-color: #1A691A; }
        .border-accent-100 { border-color: #D4F1D4; }
        .border-accent-500 { border-color: #228B22; }
        
        /* Focus ring colors */
        .focus\:ring-primary-100:focus { --tw-ring-color: rgba(245, 230, 237, 0.5); }
        .focus\:ring-secondary-100:focus { --tw-ring-color: rgba(254, 243, 224, 0.5); }
        .focus\:ring-accent-100:focus { --tw-ring-color: rgba(212, 241, 212, 0.5); }
        .focus\:border-primary-500:focus { border-color: #B03375; }
        .focus\:border-secondary-500:focus { border-color: #F5AD18; }
        .focus\:border-accent-500:focus { border-color: #228B22; }
        
        /* Gradient colors */
        .from-primary-50 { --tw-gradient-from: #FDF5F8; }
        .from-primary-400 { --tw-gradient-from: #C94B8A; }
        .from-primary-600 { --tw-gradient-from: #9E1C60; }
        .from-primary-700 { --tw-gradient-from: #8B1854; }
        .from-primary-800 { --tw-gradient-from: #781448; }
        .via-primary-600 { --tw-gradient-via: #9E1C60; }
        .to-primary-400 { --tw-gradient-to: #C94B8A; }
        .to-primary-600 { --tw-gradient-to: #9E1C60; }
        .to-primary-700 { --tw-gradient-to: #8B1854; }
        .to-primary-800 { --tw-gradient-to: #781448; }
        
        .from-secondary-50 { --tw-gradient-from: #FEF9F0; }
        .from-secondary-600 { --tw-gradient-from: #F5AD18; }
        .from-secondary-700 { --tw-gradient-from: #BD8711; }
        .via-secondary-600 { --tw-gradient-via: #F5AD18; }
        .to-secondary-50 { --tw-gradient-to: #FEF9F0; }
        .to-secondary-700 { --tw-gradient-to: #BD8711; }
        
        .from-accent-50 { --tw-gradient-from: #F0F9F0; }
        .from-accent-600 { --tw-gradient-from: #228B22; }
        .from-accent-700 { --tw-gradient-from: #1A691A; }
        .to-accent-700 { --tw-gradient-to: #1A691A; }
        
        .hover\:text-primary-400:hover { color: #C94B8A; }
        .hover\:text-primary-600:hover { color: #9E1C60; }
        .hover\:from-primary-700:hover { --tw-gradient-from: #8B1854; }
        .hover\:to-primary-800:hover { --tw-gradient-to: #781448; }
        
        /* Fade-in animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fade-in {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .animate-scale-in {
            animation: scaleIn 0.6s ease-out forwards;
        }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }
        
        /* Enhanced card hover effects */
        .feature-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
        }
        
        /* Gradient text animation */
        @keyframes gradient-shift {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }
        
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
        
        /* Gradient text support */
        .bg-clip-text {
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .text-transparent {
            color: transparent;
        }
        
        /* Pulse animation for CTAs */
        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);
            }
            50% {
                box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);
            }
        }
        
        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }
        
        /* Mobile menu toggle */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .mobile-menu.active {
            max-height: 500px;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-primary-50 via-white to-secondary-50">
    
    <!-- Navigation Header -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-br from-primary-600 to-primary-800 p-2 shadow-lg">
                        <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">AAMUSTED Alumni</h1>
                        <p class="text-xs text-gray-500">Connect. Grow. Make a Difference.</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Home</a>
                    <a href="/alumni" class="text-primary-600 font-semibold">Find Alumni</a>
                    <a href="{{ route('executives.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">
                        <i class="fas fa-users-crown mr-1"></i>Executives
                    </a>
                    <a href="{{ route('jobs.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">
                        <i class="fas fa-briefcase mr-1"></i>Jobs
                    </a>
                    <a href="{{ route('mentorship.mentors') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">
                        <i class="fas fa-user-tie mr-1"></i>Mentors
                    </a>
                    <a href="#features" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Features</a>
                    <a href="#how-it-works" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">How It Works</a>
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="hidden md:flex px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-xl font-semibold hover:from-primary-700 hover:to-primary-800 transition-all duration-200 shadow-lg hover:shadow-xl items-center">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="hidden md:block text-gray-600 hover:text-primary-600 font-medium transition-colors">
                                Sign In
                            </a>
                            <a href="/alumni/register" class="hidden md:flex px-6 py-3 text-white rounded-xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl items-center" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                Join Network
                            </a>
                        @endauth
                    @endif
                    
                    <!-- Mobile menu button -->
                    <button onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu md:hidden">
                <div class="py-4 space-y-3 border-t border-gray-100">
                    <a href="/" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">Home</a>
                    <a href="/alumni" class="block px-4 py-2 text-primary-600 font-semibold bg-primary-50 rounded-lg">Find Alumni</a>
                    <a href="{{ route('executives.index') }}" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <i class="fas fa-users-crown mr-2"></i>Executives
                    </a>
                    <a href="{{ route('jobs.index') }}" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <i class="fas fa-briefcase mr-2"></i>Jobs
                    </a>
                    <a href="{{ route('mentorship.mentors') }}" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <i class="fas fa-user-tie mr-2"></i>Network of Mentors
                    </a>
                    <a href="#features" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">Features</a>
                    <a href="#how-it-works" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">How It Works</a>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}"  class="block px-4 py-3 text-white rounded-xl font-semibold text-center transition-all duration-200" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-3 text-white rounded-xl font-semibold text-center transition-all duration-200" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">Sign In</a>
                            <a href="/alumni/register" class="block px-4 py-3 text-white rounded-xl font-semibold text-center transition-all duration-200" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                Join Network
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>
    
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('mobileMenu');
            const button = event.target.closest('button');
            if (!menu.contains(event.target) && !button) {
                menu.classList.remove('active');
            }
        });
    </script>

    <!-- Hero Section -->
    <div class="relative bg-gradient-to-br from-primary-50 via-white to-secondary-50 py-20 lg:py-32 overflow-hidden" style="box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);">
        <!-- Background Image with Gradient Overlay -->
        <div class="absolute inset-0 overflow-hidden">
            <!-- Graduate Background Image -->
            <div class="absolute inset-0" style="
                background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1920&q=80');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0.25;
            "></div>
            
            <!-- University Campus/Pattern Overlay -->
            <div class="absolute inset-0" style="
                background-image: url('{{ asset('images/pgrc-1.jpg') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0.90;
                mix-blend-mode: multiply;
            "></div>
            
            <!-- Color Tint Overlay -->
            <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.75) 0%, rgba(113, 37, 72, 0.82) 50%, rgba(158, 28, 96, 0.75) 100%);"></div>
            
            <!-- Decorative Background Elements -->
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-secondary-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-accent-100 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="inline-flex items-center justify-center mb-6 animate-fade-in">
                    <span class="px-4 py-2 text-white rounded-full text-sm font-semibold" style="background-color: #9E1C60;">
                        🎓 The Exclusive Digital Home for AAMUSTED Alumni
                    </span>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold mb-6 leading-tight animate-fade-in-up delay-100" style="color: #febd0aff;">
                    Welcome to <span class="inline-block px-6 py-2 rounded-2xl text-white animate-gradient" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); background-size: 200% 200%; box-shadow: 0 0 40px rgba(158, 28, 96, 0.6);">AAMUSTED Connect</span>
                </h1>
                
                <p class="text-xl lg:text-2xl text-white max-w-4xl mx-auto mb-12 leading-relaxed animate-fade-in-up delay-200">
                    The exclusive digital home for AAMUSTED alumni worldwide. Connect with {{ number_format($stats['public_profiles']) }} verified graduates, grow your career, and make a difference together.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16 animate-fade-in-up delay-300">
                    <a href="/alumni/register" class="group px-8 py-4 text-white rounded-xl font-bold text-lg transition-all duration-200 shadow-xl hover:shadow-2xl transform hover:scale-105" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                        Join Our Community
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#alumni-directory" class="px-8 py-4 bg-white text-primary-600 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all duration-200 shadow-lg hover:shadow-xl border-2 border-primary-200">
                        <i class="fas fa-search mr-2"></i>Explore Connections
                    </a>
                </div>
                
                <!-- Quick Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 animate-scale-in delay-300">
                        <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['total_alumni']) }}+</div>
                        <div class="text-sm font-medium text-gray-600">Alumni Members</div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 animate-scale-in delay-400">
                        <div class="text-4xl font-bold text-accent-600 mb-2">{{ number_format($stats['mentors_available']) }}+</div>
                        <div class="text-sm font-medium text-gray-600">Active Mentors</div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 animate-scale-in delay-500">
                        <div class="text-4xl font-bold text-secondary-600 mb-2">{{ number_format($stats['countries_represented']) }}+</div>
                        <div class="text-sm font-medium text-gray-600">Countries</div>
                    </div>
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-8 shadow-lg border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 animate-scale-in delay-600">
                        <div class="text-4xl font-bold text-primary-600 mb-2">{{ number_format($stats['recent_graduates']) }}+</div>
                        <div class="text-sm font-medium text-gray-600">Recent Grads</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Join Section -->
    <div id="features" class="py-20 bg-gradient-to-br from-primary-50 via-white to-secondary-50" style="box-shadow: inset 0 0 50px rgba(158, 28, 96, 0.1);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Why Join AAMUSTED Connect?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Discover the exclusive features that make our alumni network the most valuable professional community</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Exclusive Network</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Connect with verified AAMUSTED alumni across the globe. Build meaningful relationships with fellow graduates who share your values and experiences.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Career Growth</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Access exclusive job opportunities, mentorship programs, and professional development resources tailored for AAMUSTED alumni.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-hands-helping text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Give Back</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Mentor current students, support university initiatives, and contribute to the growth of future generations of AAMUSTED graduates.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div id="how-it-works" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">How to Get Started</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Join thousands of alumni who are already building meaningful connections and advancing their careers</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:shadow-2xl group-hover:scale-110 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);">
                        <span class="text-white text-3xl font-bold">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">Create Your Profile</h3>
                    <p class="text-gray-600 leading-relaxed">Sign up and complete your alumni profile with your academic background and professional information.</p>
                    <div class="mt-4 inline-flex items-center text-primary-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:shadow-2xl group-hover:scale-110 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);">
                        <span class="text-white text-3xl font-bold">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">Connect & Engage</h3>
                    <p class="text-gray-600 leading-relaxed">Find and connect with fellow alumni, join communities, and participate in events and discussions.</p>
                    <div class="mt-4 inline-flex items-center text-primary-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                
                <div class="text-center group">
                    <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg group-hover:shadow-2xl group-hover:scale-110 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);">
                        <span class="text-white text-3xl font-bold">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">Grow Together</h3>
                    <p class="text-gray-600 leading-relaxed">Access career opportunities, mentorship programs, and give back to the AAMUSTED community.</p>
                    <div class="mt-4 inline-flex items-center text-primary-600 font-semibold opacity-0 group-hover:opacity-100 transition-opacity">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="py-20 bg-gradient-to-br from-secondary-50 via-white to-primary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">What Our Alumni Say</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Hear from fellow graduates about their experience with AAMUSTED Connect</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-gray-50 to-white p-8 rounded-2xl border border-gray-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary-600 to-primary-700 rounded-full flex items-center justify-center text-white font-bold text-xl">
                            AK
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Akosua Mensah</h4>
                            <p class="text-sm text-gray-600">Class of 2018</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                    </div>
                    <p class="text-gray-600 italic leading-relaxed">"AAMUSTED Connect helped me find a mentor who guided my career transition. The network is invaluable for professional growth."</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-white p-8 rounded-2xl border border-gray-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-accent-600 to-accent-700 rounded-full flex items-center justify-center text-white font-bold text-xl">
                            KO
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Kwame Osei</h4>
                            <p class="text-sm text-gray-600">Class of 2015</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                    </div>
                    <p class="text-gray-600 italic leading-relaxed">"I've reconnected with classmates from 10 years ago and found amazing business opportunities through the platform."</p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-50 to-white p-8 rounded-2xl border border-gray-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex items-center mb-6">
                        <div class="w-14 h-14 bg-gradient-to-br from-secondary-600 to-secondary-700 rounded-full flex items-center justify-center text-white font-bold text-xl">
                            EA
                        </div>
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900">Esi Agyeman</h4>
                            <p class="text-sm text-gray-600">Class of 2020</p>
                        </div>
                    </div>
                    <div class="flex mb-4">
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                        <i class="fas fa-star text-secondary-500"></i>
                    </div>
                    <p class="text-gray-600 italic leading-relaxed">"The job board connected me with my dream role. Being part of this community has been transformative for my career."</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alumni Directory Section -->
    <div id="alumni-directory" class="py-20 bg-gradient-to-br from-primary-50 via-gray-50 to-secondary-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">

            <!-- Search and Filter Section -->
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl shadow-xl p-8 mb-12 border border-gray-200">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Find Alumni</h2>
                        <p class="text-gray-600">Search and filter through our verified alumni network</p>
                    </div>
                    <div class="hidden md:flex items-center space-x-4">
                        <div class="flex items-center px-4 py-2 bg-primary-100 text-primary-700 rounded-xl font-semibold">
                            <i class="fas fa-users mr-2"></i>
                            {{ $alumni->total() }} alumni found
                        </div>
                    </div>
                </div>
                
                <form method="GET" action="/alumni" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4">
                        <!-- Search Input -->
                        <div class="lg:col-span-2">
                            <div class="relative">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Search by name or Student ID..."
                                       class="w-full pl-12 pr-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all duration-200 bg-white text-gray-900 placeholder-gray-400">
                                <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Graduation Year Filter -->
                        <div>
                            <select name="graduation_year" class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500 bg-white text-gray-900 transition-all duration-200 cursor-pointer">
                                <option value="">All Years</option>
                                @foreach($graduationYears as $year)
                                    <option value="{{ $year->graduation_year }}" {{ request('graduation_year') == $year->graduation_year ? 'selected' : '' }}>
                                        {{ $year->graduation_year }} ({{ $year->count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Faculty Filter -->
                        <div>
                            <select name="faculty_id" class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500 bg-white text-gray-900 transition-all duration-200 cursor-pointer">
                                <option value="">All Faculties</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}" {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Department Filter -->
                        <div>
                            <select name="department_id" class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-secondary-100 focus:border-secondary-500 bg-white text-gray-900 transition-all duration-200 cursor-pointer">
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Program Filter -->
                        <div>
                            <select name="program_id" class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-accent-100 focus:border-accent-500 bg-white text-gray-900 transition-all duration-200 cursor-pointer">
                                <option value="">All Programs</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ request('program_id') == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Industry Filter -->
                        <div>
                            <select name="industry" class="w-full px-4 py-3.5 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-secondary-100 focus:border-secondary-500 bg-white text-gray-900 transition-all duration-200 cursor-pointer">
                                <option value="">All Industries</option>
                                @foreach($industries as $industry)
                                    <option value="{{ $industry }}" {{ request('industry') == $industry ? 'selected' : '' }}>{{ $industry }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Search Button -->
                        <div>
                            <button type="submit" class="w-full px-4 py-3.5 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Alumni Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($alumni as $alumnus)
                    <div class="group bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-rotate-1 border border-gray-100 overflow-hidden">
                        <!-- Alumni Photo -->
                        <div class="h-56 relative overflow-hidden bg-gradient-to-br from-primary-400 via-primary-600 to-primary-400">
                            @if($alumnus->photo_path)
                                <img src="{{ asset('storage/' . $alumnus->photo_path) }}" alt="{{ $alumnus->first_name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                        <span class="text-white text-3xl font-bold">{{ substr($alumnus->first_name, 0, 1) }}{{ substr($alumnus->last_name, 0, 1) }}</span>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Graduation Year Badge -->
                            @if($alumnus->graduation_year)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1.5 bg-secondary-500 text-white rounded-full text-xs font-bold shadow-lg backdrop-blur-sm">
                                        Class of {{ $alumnus->graduation_year }}
                                    </span>
                                </div>
                            @endif
                            
                            <!-- Mentor Badge -->
                            @if($alumnus->willing_to_mentor)
                                <div class="absolute top-4 right-4">
                                    <span class="px-3 py-1.5 bg-accent-500 text-white rounded-full text-xs font-semibold flex items-center shadow-lg backdrop-blur-sm">
                                        <i class="fas fa-hands-helping mr-1"></i>Mentor
                                    </span>
                                </div>
                            @endif
                            
                            <!-- Overlay Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <!-- Alumni Info -->
                        <div class="p-6">
                            <div class="text-center mb-4">
                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-primary-600 mb-2 transition-colors">
                                    {{ $alumnus->first_name }} {{ $alumnus->last_name }}
                                </h3>
                                @if($alumnus->current_position)
                                    <p class="text-sm font-semibold text-primary-600 mb-1">{{ $alumnus->current_position }}</p>
                                @endif
                                @if($alumnus->employer)
                                    <p class="text-xs text-gray-500 mb-2">{{ $alumnus->employer }}</p>
                                @endif
                                @if($alumnus->city && $alumnus->country)
                                    <p class="text-xs text-gray-500 flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt mr-1 text-secondary-500"></i>
                                        {{ $alumnus->city }}, {{ $alumnus->country }}
                                    </p>
                                @endif
                            </div>

                            <!-- Academic Info -->
                            <div class="space-y-2.5 mb-4">
                                @if($alumnus->faculty)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-university mr-3 w-4 text-primary-500"></i>
                                        <span class="truncate">{{ $alumnus->faculty }}</span>
                                    </div>
                                @endif
                                @if($alumnus->department)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-building mr-3 w-4 text-secondary-500"></i>
                                        <span class="truncate">{{ $alumnus->department }}</span>
                                    </div>
                                @endif
                                @if($alumnus->hall_residence)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-home mr-3 w-4 text-secondary-600"></i>
                                        <span class="truncate">{{ $alumnus->hall_residence }}</span>
                                    </div>
                                @endif
                                @if($alumnus->industry)
                                    <div class="flex items-center text-sm text-gray-600">
                                        <i class="fas fa-briefcase mr-3 w-4 text-accent-500"></i>
                                        <span class="truncate">{{ $alumnus->industry }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Skills Preview -->
                            @if($alumnus->skills_talents && count($alumnus->skills_talents) > 0)
                                <div class="mb-4">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(array_slice($alumnus->skills_talents, 0, 2) as $skill)
                                            <span class="px-2.5 py-1 bg-primary-50 text-primary-700 rounded-lg text-xs font-medium">{{ $skill }}</span>
                                        @endforeach
                                        @if(count($alumnus->skills_talents) > 2)
                                            <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-medium">+{{ count($alumnus->skills_talents) - 2 }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Contact Actions -->
                            <div class="flex gap-2">
                                <a href="/alumni/{{ $alumnus->id }}" class="flex-1 px-4 py-2.5 text-white text-center rounded-xl transition-all duration-200 text-sm font-semibold shadow-lg hover:shadow-xl transform hover:scale-105" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.5);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                    View Profile
                                </a>
                                @if($alumnus->allow_networking && $alumnus->email)
                                    <a href="mailto:{{ $alumnus->email }}" class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors shadow-md hover:shadow-lg flex items-center justify-center">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20">
                        <div class="w-32 h-32 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-8 shadow-lg">
                            <i class="fas fa-user-graduate text-primary-600 text-5xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">No Alumni Found</h3>
                        <p class="text-lg text-gray-600 mb-8 max-w-md mx-auto">
                            No alumni match your current search criteria. Try adjusting your filters or search terms.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="/alumni" class="px-8 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-all duration-200 shadow-md hover:shadow-lg">
                                <i class="fas fa-refresh mr-2"></i>Clear Filters
                            </a>
                            <a href="/alumni/register" class="px-8 py-3 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl" style="background-color: #9E1C60; box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                <i class="fas fa-user-plus mr-2"></i>Join Alumni Network
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($alumni->hasPages())
                <div class="flex justify-center mt-12">
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100 p-4">
                        {{ $alumni->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Logo and Description -->
                <div class="md:col-span-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-br from-primary-600 to-primary-800 p-2 shadow-lg">
                            <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">AAMUSTED Alumni</h3>
                    <p class="text-gray-400 text-sm mb-6">
                        The exclusive digital home for AAMUSTED alumni worldwide. Connect, grow, and make a difference together.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="/alumni" class="text-gray-400 hover:text-primary-400 transition-colors">Find Alumni</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-primary-400 transition-colors">Features</a></li>
                        <li><a href="#how-it-works" class="text-gray-400 hover:text-primary-400 transition-colors">How It Works</a></li>
                        <li><a href="/alumni/register" class="text-gray-400 hover:text-primary-400 transition-colors">Join Network</a></li>
                    </ul>
                </div>

                <!-- Resources -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Resources</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/dashboard') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Mentorship</a></li>
                        <li><a href="{{ url('/dashboard') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Job Board</a></li>
                        <li><a href="{{ url('/dashboard') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Events</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-primary-400 transition-colors">Help Center</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h4 class="text-lg font-bold mb-4">Support</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">Contact Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">About Us</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm mb-4 md:mb-0">
                        &copy; {{ date('Y') }} AAMUSTED Alumni Connect. All rights reserved.
                    </p>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-primary-400 transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top Button -->
    <button id="scrollToTop" class="fixed bottom-8 right-8 w-14 h-14 bg-gradient-to-br from-primary-600 to-primary-700 text-white rounded-full shadow-2xl hover:shadow-3xl transition-all duration-300 hover:scale-110 opacity-0 pointer-events-none z-50 flex items-center justify-center">
        <i class="fas fa-arrow-up text-xl"></i>
    </button>
    
    <script>
        // Scroll to top functionality
        const scrollToTopBtn = document.getElementById('scrollToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.opacity = '1';
                scrollToTopBtn.style.pointerEvents = 'auto';
            } else {
                scrollToTopBtn.style.opacity = '0';
                scrollToTopBtn.style.pointerEvents = 'none';
            }
        });
        
        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Add animation on scroll for elements
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe all feature cards and testimonials
        document.querySelectorAll('.feature-card, .testimonial-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease-out';
            observer.observe(el);
        });
    </script>
</body>
</html>
