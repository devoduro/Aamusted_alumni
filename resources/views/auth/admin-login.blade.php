<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AAMUSTED Alumni - Admin Login</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fdf2f8',
                            100: '#fce7f3',
                            200: '#fbcfe8',
                            300: '#f9a8d4',
                            400: '#f472b6',
                            500: '#9E1C60',
                            600: '#8B1854',
                            700: '#781448',
                            800: '#65103C',
                            900: '#520C30',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
        
        .gradient-bg {
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
        }
    </style>
</head>
<body class="font-sans antialiased gradient-bg min-h-screen relative overflow-hidden">
    
    <div class="min-h-screen flex items-center justify-center px-4 py-8 relative z-10">
        <div class="w-full max-w-md">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-white/20 backdrop-blur-sm rounded-2xl mb-6 p-2">
                    <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">Admin Portal</h1>
                <p class="text-white/80 text-lg">AAMUSTED Alumni System</p>
                <div class="mt-4 inline-flex items-center px-4 py-2 bg-yellow-500/20 border border-yellow-500/50 rounded-xl">
                    <i class="fas fa-shield-alt text-yellow-300 mr-2"></i>
                    <span class="text-yellow-100 text-sm font-semibold">Administrator Access Only</span>
                </div>
            </div>
            
            <!-- Login Card -->
            <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/20">
                @if (session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3"></i>
                            <p class="text-green-800 font-medium">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-2xl">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3 mt-0.5"></i>
                            <div>
                                <p class="text-red-800 font-medium mb-2">{{ __('Authentication Failed') }}</p>
                                <ul class="text-red-700 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="flex items-center">
                                            <i class="fas fa-dot-circle text-xs mr-2"></i>
                                            {{ $error }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6" x-data="{ showPassword: false }">
                    @csrf
                    
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-envelope mr-2" style="color: #9E1C60;"></i>Admin Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-user-shield text-gray-400"></i>
                            </div>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus 
                                   autocomplete="username" autocapitalize="off" autocorrect="off" spellcheck="false"
                                   class="block w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-2xl bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 text-gray-900 placeholder-gray-500 transition-all duration-300"
                                   placeholder="admin@aamusted-alumni.org"
                                   onpaste="setTimeout(() => this.value = this.value.trim(), 0)"
                                   onchange="this.value = this.value.trim()">
                        </div>
                    </div>
                    
                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-key mr-2" style="color: #9E1C60;"></i>Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required 
                                   autocomplete="current-password"
                                   class="block w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-2xl bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 text-gray-900 placeholder-gray-500 transition-all duration-300"
                                   placeholder="Enter your password">
                            <button type="button" @click="showPassword = !showPassword" 
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors">
                                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" 
                               class="h-5 w-5 text-primary-600 focus:ring-primary-500 border-gray-300 rounded-lg">
                        <label for="remember_me" class="ml-3 text-sm font-medium text-gray-700">Remember me for 30 days</label>
                    </div>
                    
                    <!-- Sign In Button -->
                    <button type="submit" class="w-full py-4 px-6 text-white font-bold rounded-2xl focus:outline-none focus:ring-4 focus:ring-primary-500/20 transition-all duration-300 shadow-lg hover:shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                        <span class="flex items-center justify-center">
                            <i class="fas fa-sign-in-alt mr-3"></i>
                            Sign In as Administrator
                        </span>
                    </button>
                </form>
                
                <!-- Help Text -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-2xl">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mr-3 mt-0.5"></i>
                        <div class="text-sm text-blue-800">
                            <p class="font-semibold mb-1">Administrator Login Only</p>
                            <p>This portal is restricted to system administrators. Alumni and members should use the <a href="{{ route('login') }}" class="underline font-semibold">regular login page</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-white/80 text-sm">
                    &copy; {{ date('Y') }} AAMUSTED Alumni Association. All rights reserved.
                </p>
                <div class="mt-4">
                    <a href="{{ route('login') }}" class="text-white/90 hover:text-white text-sm font-semibold transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Regular Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
