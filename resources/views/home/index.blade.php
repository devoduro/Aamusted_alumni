<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>USTED Alumni Association - Home</title>
    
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
                        <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">USTED Alumni</h1>
                        <p class="text-xs text-gray-500">Connect. Grow. Make a Difference.</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-primary-600 font-semibold">Home</a>
                    <a href="{{ route('alumni.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Find Alumni</a>
                    <a href="{{ route('stories.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">Stories</a>
                    <a href="{{ route('executives.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">
                        <i class="fas fa-users-crown mr-1"></i>Executives
                    </a>
@if(\App\Models\Member::viewerHasPaidDues())
                    <a href="{{ route('jobs.index') }}" class="text-gray-600 hover:text-primary-600 font-medium transition-colors">
                        <i class="fas fa-briefcase mr-1"></i>Jobs
                    </a>
@endif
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
                            <a href="{{ url('/dashboard') }}" class="hidden md:flex px-6 py-3 text-white rounded-xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl items-center" style="background-color:#9E1C60" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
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
@if(\App\Models\Member::viewerHasPaidDues())
                    <a href="{{ route('jobs.index') }}" class="block px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-gray-50 rounded-lg transition-colors">
                        <i class="fas fa-briefcase mr-2"></i>Jobs
                    </a>
@endif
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

    <!-- Hero slider: slide 1 is the USTED Connect welcome; further slides come from Website Content > Slider -->
    <section id="hero" class="relative overflow-hidden" style="box-shadow: 0 0 30px rgba(158, 28, 96, 0.6);" aria-roledescription="carousel" aria-label="Featured">
        <div class="relative min-h-[44rem] sm:min-h-[42rem] bg-gradient-to-br from-primary-50 via-white to-secondary-50">
            <div class="hero-slide absolute inset-0 transition-opacity duration-700 opacity-100" data-slide aria-hidden="false">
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

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20">
                    <div class="text-center">
                <div class="inline-flex items-center justify-center mb-6 animate-fade-in">
                    <span class="px-4 py-2 text-white rounded-full text-sm font-semibold" style="background-color: #9E1C60;">
                        🎓 The Exclusive Digital Home for USTED Alumni
                    </span>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-extrabold mb-6 leading-tight animate-fade-in-up delay-100" style="color: #febd0aff;">
                    Welcome to <span class="inline-block px-6 py-2 rounded-2xl text-white animate-gradient" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); background-size: 200% 200%; box-shadow: 0 0 40px rgba(158, 28, 96, 0.6);">USTED Connect</span>
                </h1>
                
                <p class="text-xl lg:text-2xl text-white max-w-4xl mx-auto mb-6 leading-relaxed animate-fade-in-up delay-200">
                    The exclusive digital home for USTED alumni worldwide. Connect with {{ number_format($stats['public_profiles']) }} verified graduates, grow your career, and make a difference together.
                </p>
                
                    </div>
                </div>
            </div>

            @foreach($slides as $slide)
            <div class="hero-slide absolute inset-0 pointer-events-none opacity-0 text-white transition-opacity duration-700" data-slide aria-hidden="true" style="background: linear-gradient(135deg,#9E1C60 0%,#6d1243 55%,#F5AD18 140%);">
                @if($slide->image_url)
                    <img src="{{ $slide->image_url }}" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/45 to-black/65"></div>
                @endif
                <div class="relative mx-auto max-w-4xl px-6 pt-14 text-center sm:pt-20">
                    <h2 class="text-3xl font-extrabold leading-tight drop-shadow sm:text-5xl lg:text-6xl">{{ $slide->title }}</h2>
                    @if($slide->subtitle)<p class="mx-auto mt-4 max-w-2xl text-base text-white/90 sm:text-lg">{{ $slide->subtitle }}</p>@endif
                    @if($slide->link_url && $slide->link_label)
                        <a href="{{ $slide->link_url }}" class="mt-5 inline-block rounded-lg bg-white/15 px-5 py-2 text-sm font-semibold ring-1 ring-white/60 hover:bg-white/25">{{ $slide->link_label }} <i class="fas fa-arrow-right ml-1"></i></a>
                    @endif
                </div>
            </div>
            @endforeach

            <!-- Actions that stay on every slide -->
            <div class="absolute inset-x-0 bottom-14 z-10 px-4">
                <div class="flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('alumni.register') }}" class="w-full rounded-xl px-8 py-3.5 text-center text-base font-bold text-white shadow-xl hover:opacity-90 sm:w-auto" style="background-color:#9E1C60; box-shadow:0 0 30px rgba(158,28,96,.6)"><i class="fas fa-user-plus mr-2"></i>Register now</a>
                    <button type="button" id="statusOpen" class="w-full rounded-xl bg-white px-8 py-3.5 text-base font-bold shadow-lg hover:bg-gray-50 sm:w-auto" style="color:#9E1C60"><i class="fas fa-id-card mr-2"></i>Check your membership status</button>
                    <a href="{{ route('alumni.index') }}" class="w-full rounded-xl bg-white/20 px-8 py-3.5 text-center text-base font-bold text-white ring-2 ring-white/70 backdrop-blur hover:bg-white/30 sm:w-auto"><i class="fas fa-search mr-2"></i>Explore connections</a>
                </div>
            </div>

            @if($slides->isNotEmpty())
                <button type="button" id="heroPrev" class="absolute left-3 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 rounded-full bg-black/30 text-xl text-white hover:bg-black/50 sm:block" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
                <button type="button" id="heroNext" class="absolute right-3 top-1/2 z-10 hidden h-11 w-11 -translate-y-1/2 rounded-full bg-black/30 text-xl text-white hover:bg-black/50 sm:block" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
                <div class="absolute inset-x-0 bottom-4 z-10 flex justify-center gap-2">
                    @for($i = 0; $i <= $slides->count(); $i++)<button type="button" data-dot="{{ $i }}" class="h-2.5 w-2.5 rounded-full {{ $i === 0 ? 'bg-primary-600' : 'bg-gray-400/60' }}" aria-label="Go to slide {{ $i + 1 }}"></button>@endfor
                </div>
            @endif
        </div>

        <div id="statusBox" class="mx-auto -mt-2 mb-6 hidden max-w-md rounded-2xl bg-white p-5 text-left text-gray-900 shadow-2xl">
            <form id="statusForm" class="flex gap-2">
                <input name="student_id" required maxlength="20" autocomplete="off" placeholder="Your index number" class="min-w-0 flex-1 rounded-xl border-2 border-gray-200 px-4 py-2.5 uppercase focus:border-[#9E1C60] focus:outline-none">
                <button class="rounded-xl px-5 py-2.5 font-semibold text-white hover:opacity-90" style="background:#9E1C60">Check</button>
            </form>
            <p id="statusResult" class="mt-3 hidden rounded-xl p-3 text-sm"></p>
        </div>

        <div class="relative bg-gradient-to-br from-primary-50 via-white to-secondary-50 pb-10 pt-2">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
    </section>

    @include('home._sections')

    <!-- Why Join Section -->
    <div id="features" class="py-20 bg-gradient-to-br from-primary-50 via-white to-secondary-50" style="box-shadow: inset 0 0 50px rgba(158, 28, 96, 0.1);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 mb-4">Why Join USTED Connect?</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Discover the exclusive features that make our alumni network the most valuable professional community</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Exclusive Network</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Connect with verified USTED alumni across the globe. Build meaningful relationships with fellow graduates who share your values and experiences.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-briefcase text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Career Growth</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Access exclusive job opportunities, mentorship programs, and professional development resources tailored for USTED alumni.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
                    </div>
                </div>
                
                <div class="feature-card group bg-white p-8 rounded-2xl border-2 border-primary-200 hover:border-primary-400 hover:shadow-2xl shadow-lg transition-all duration-300" style="box-shadow: 0 4px 20px rgba(158, 28, 96, 0.1);">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:rotate-3 transition-all duration-300" style="background-color: #9E1C60; box-shadow: 0 0 20px rgba(158, 28, 96, 0.4);">
                        <i class="fas fa-hands-helping text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-4 transition-colors" style="color: #9E1C60;">Give Back</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Mentor current students, support university initiatives, and contribute to the growth of future generations of USTED graduates.</p>
                    <div class="mt-6 flex items-center font-semibold opacity-0 group-hover:opacity-100 transition-opacity" style="color: #9E1C60;">
                        Learn more <i class="fas fa-arrow-right ml-2"></i>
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
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Hear from fellow graduates about their experience with USTED Connect</p>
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
                    <p class="text-gray-600 italic leading-relaxed">"USTED Connect helped me find a mentor who guided my career transition. The network is invaluable for professional growth."</p>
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

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Logo and Description -->
                <div class="md:col-span-1">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-gradient-to-br from-primary-600 to-primary-800 p-2 shadow-lg">
                            <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    <h3 class="text-xl font-bold mb-2">USTED Alumni</h3>
                    <p class="text-gray-400 text-sm mb-6">
                        The exclusive digital home for USTED alumni worldwide. Connect, grow, and make a difference together.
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
                        &copy; {{ date('Y') }} USTED Alumni Connect. All rights reserved.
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

    <script>
    (function () {
        const slides = [...document.querySelectorAll('[data-slide]')];
        if (slides.length > 1) {
            const dots = [...document.querySelectorAll('[data-dot]')];
            const hero = document.getElementById('hero');
            let cur = 0, timer = null, startX = null;
            const show = n => {
                cur = (n + slides.length) % slides.length;
                slides.forEach((el, i) => { el.classList.toggle('opacity-100', i === cur); el.classList.toggle('opacity-0', i !== cur); el.classList.toggle('pointer-events-none', i !== cur); el.setAttribute('aria-hidden', i === cur ? 'false' : 'true'); });
                dots.forEach((d, i) => { d.classList.toggle('bg-primary-600', i === cur); d.classList.toggle('bg-gray-400/60', i !== cur); });
            };
            const stop = () => { clearInterval(timer); timer = null; };
            const play = () => { stop(); if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show(cur + 1), 6000); };
            document.getElementById('heroNext').onclick = () => { show(cur + 1); play(); };
            document.getElementById('heroPrev').onclick = () => { show(cur - 1); play(); };
            dots.forEach(d => d.onclick = () => { show(+d.dataset.dot); play(); });
            hero.addEventListener('mouseenter', stop); hero.addEventListener('mouseleave', play);
            hero.addEventListener('touchstart', e => { startX = e.touches[0].clientX; stop(); }, { passive: true });
            hero.addEventListener('touchend', e => { if (startX !== null) { const dx = e.changedTouches[0].clientX - startX; if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1)); } startX = null; play(); });
            document.addEventListener('visibilitychange', () => document.hidden ? stop() : play());
            play();
        }

        const box = document.getElementById('statusBox');
        document.getElementById('statusOpen').addEventListener('click', () => { box.classList.toggle('hidden'); box.querySelector('input').focus(); });
        document.getElementById('statusForm').addEventListener('submit', async e => {
            e.preventDefault();
            const out = document.getElementById('statusResult');
            out.className = 'mt-3 rounded-xl bg-gray-50 p-3 text-sm text-gray-700'; out.textContent = 'Checking…';
            try {
                const r = await fetch('{{ route("membership.status") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, Accept: 'application/json' }, body: new FormData(e.target) });
                const d = await r.json();
                const tone = { active: 'bg-green-50 text-green-800', pending: 'bg-amber-50 text-amber-800', inactive: 'bg-red-50 text-red-800', not_found: 'bg-blue-50 text-blue-800' }[d.status] || 'bg-red-50 text-red-800';
                out.className = 'mt-3 rounded-xl p-3 text-sm ' + tone;
                out.textContent = (d.name ? 'Hello ' + d.name + '. ' : '') + (d.message || 'Something went wrong. Please try again.');
            } catch (err) { out.className = 'mt-3 rounded-xl bg-red-50 p-3 text-sm text-red-800'; out.textContent = 'Network error. Please try again.'; }
        });
    })();
    </script>
</body>
</html>
