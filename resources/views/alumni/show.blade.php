<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $alumni->first_name }} {{ $alumni->middle_name }} {{ $alumni->last_name }} - USTED Alumni Profile</title>
    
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
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-pink-50 to-purple-50">
    
    <!-- Navigation Header -->
    <nav class="bg-white/90 backdrop-blur-sm shadow-lg border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-white p-1">
                        <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">USTED Alumni</h1>
                        <p class="text-xs text-gray-500">Alumni Profile</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-600 font-medium transition-colors" style="color: #6B7280;" onmouseover="this.style.color='#9E1C60'" onmouseout="this.style.color='#6B7280'">Home</a>
                    <a href="/alumni" class="text-gray-600 font-medium transition-colors" style="color: #6B7280;" onmouseover="this.style.color='#9E1C60'" onmouseout="this.style.color='#6B7280'">Alumni Directory</a>
                    <a href="/alumni/register" class="text-gray-600 font-medium transition-colors" style="color: #6B7280;" onmouseover="this.style.color='#9E1C60'" onmouseout="this.style.color='#6B7280'">Join Alumni</a>
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-white rounded-lg transition-colors" style="background-color: #9E1C60;" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 font-medium transition-colors" style="color: #6B7280;" onmouseover="this.style.color='#9E1C60'" onmouseout="this.style.color='#6B7280'">
                                Log in
                            </a>
                            <a href="/alumni/register" class="px-4 py-2 text-white rounded-lg transition-colors" style="background-color: #9E1C60;" onmouseover="this.style.backgroundColor='#8B1854'" onmouseout="this.style.backgroundColor='#9E1C60'">
                                Join Alumni
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Back Button -->
            <div class="mb-8">
                <a href="/alumni" class="inline-flex items-center px-4 py-2 bg-white/80 backdrop-blur-sm text-gray-700 rounded-xl hover:bg-white transition-all duration-200 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Directory
                </a>
            </div>

            @if(auth()->guard('member')->id() === $alumni->id)
                @include('partials.activation-banner', ['member' => $alumni])
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow">
                    <p class="text-sm text-gray-600"><i class="fas fa-user-edit mr-2" style="color:#9E1C60"></i>This is how others see your profile. Add or change your email, phone number and other details any time.</p>
                    <a href="{{ route('member.profile') }}" class="rounded-xl px-5 py-2.5 text-sm font-bold text-white" style="background:#9E1C60"><i class="fas fa-edit mr-2"></i>Edit my profile</a>
                </div>
            @endif

            @unless(auth()->guard('member')->id() === $alumni->id)
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow">
                    <p class="text-sm text-gray-600"><i class="fas fa-user-check mr-2" style="color:#9E1C60"></i><strong>Is this your profile?</strong> Sign in with your <strong>index number</strong> (use it as your password too the first time). You will then be asked to add your email and phone number and choose your own password, and you can activate your membership by paying the annual dues.</p>
                    <a href="{{ route('login') }}" class="rounded-xl px-5 py-2.5 text-sm font-bold text-white" style="background:#9E1C60"><i class="fas fa-sign-in-alt mr-2"></i>Sign in</a>
                </div>
            @endunless

            <!-- Profile Header -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden mb-8 border border-white/50">
                <div class="relative">
                    <!-- Cover Background -->
                    <div class="h-48 relative" style="background: linear-gradient(90deg, #9E1C60 0%, #811844 50%, #9E1C60 100%);">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-black/50 to-transparent"></div>
                    </div>
                    
                    <!-- Profile Photo -->
                    <div class="absolute -bottom-16 left-8">
                        <div class="w-32 h-32 rounded-full border-4 border-white shadow-xl overflow-hidden" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);">
                            @if($alumni->photo_path)
                                <img src="{{ asset('storage/' . $alumni->photo_path) }}" alt="{{ $alumni->first_name }}" class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span class="text-white text-4xl font-bold">{{ substr($alumni->first_name, 0, 1) }}{{ substr($alumni->last_name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Verification Badge -->
                    @if($alumni->is_verified)
                        <div class="absolute top-4 right-4">
                            <span class="px-4 py-2 bg-green-500 text-white rounded-full text-sm font-semibold flex items-center shadow-lg">
                                <i class="fas fa-check-circle mr-2"></i>Verified Alumni
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Profile Info -->
                <div class="pt-20 pb-8 px-8">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="mb-6 lg:mb-0">
                            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                                {{ $alumni->first_name }} {{ $alumni->middle_name }} {{ $alumni->last_name }}
                            </h1>
                            @if($alumni->current_position)
                                <p class="text-xl font-semibold mb-2" style="color: #9E1C60;">{{ $alumni->current_position }}</p>
                            @endif
                            @if($alumni->employer)
                                <p class="text-lg text-gray-600 mb-2">{{ $alumni->employer }}</p>
                            @endif
                            @if($alumni->city && $alumni->country)
                                <p class="text-gray-500 flex items-center">
                                    <i class="fas fa-map-marker-alt mr-2"></i>
                                    {{ $alumni->city }}, {{ $alumni->country }}
                                </p>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4">
                            @if($alumni->allow_networking && $alumni->email)
                                <a href="mailto:{{ $alumni->email }}" class="px-6 py-3 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                                    <i class="fas fa-envelope mr-2"></i>Contact
                                </a>
                            @endif
                            @if($alumni->linkedin_profile)
                                <a href="{{ $alumni->linkedin_profile }}" target="_blank" class="px-6 py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition-all duration-200 shadow-lg hover:shadow-xl">
                                    <i class="fab fa-linkedin mr-2"></i>LinkedIn
                                </a>
                            @endif
                            @if($alumni->willing_to_mentor)
                                <span class="px-6 py-3 bg-green-100 text-green-800 font-semibold rounded-xl border border-green-200">
                                    <i class="fas fa-hands-helping mr-2"></i>Available for Mentoring
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Academic Information -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-graduation-cap mr-3" style="color: #9E1C60;"></i>
                            Academic Background
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($alumni->graduation_year)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(255, 154, 0, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #FF9A00;">
                                        <i class="fas fa-calendar text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Graduation Year</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $alumni->graduation_year }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->faculty)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(245, 173, 24, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #F5AD18;">
                                        <i class="fas fa-university text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Faculty</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $alumni->faculty }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->department)
                                <div class="flex items-center p-4 bg-green-50 rounded-2xl">
                                    <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-building text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Department</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $alumni->department }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->hall_residence)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(245, 173, 24, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #F5AD18;">
                                        <i class="fas fa-home text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Hall of Residence</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $alumni->hall_residence }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->student_id)
                                <div class="flex items-center p-4 bg-indigo-50 rounded-2xl">
                                    <div class="w-12 h-12 bg-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-id-card text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Student ID</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ (auth()->guard('member')->id() === $alumni->id || auth()->guard('web')->check()) ? $alumni->student_id : $alumni->masked_student_id }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($alumni->academicProgram)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #9E1C60;">
                                        <i class="fas fa-book text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Programme</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $alumni->academicProgram->name }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Professional Information -->
                    @if($alumni->current_position || $alumni->employer || $alumni->industry)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-briefcase mr-3 text-green-600"></i>
                                Professional Information
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($alumni->current_position)
                                    <div class="flex items-center p-4 bg-green-50 rounded-2xl">
                                        <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-user-tie text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Current Position</p>
                                            <p class="text-lg font-semibold text-gray-900">{{ $alumni->current_position }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($alumni->employer)
                                    <div class="flex items-center p-4 bg-blue-50 rounded-2xl">
                                        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-building text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Employer</p>
                                            <p class="text-lg font-semibold text-gray-900">{{ $alumni->employer }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($alumni->industry)
                                    <div class="flex items-center p-4 bg-purple-50 rounded-2xl">
                                        <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mr-4">
                                            <i class="fas fa-industry text-white"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Industry</p>
                                            <p class="text-lg font-semibold text-gray-900">{{ $alumni->industry }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Skills & Interests -->
                    @if($alumni->skills_talents && count($alumni->skills_talents) > 0)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-lightbulb mr-3 text-yellow-600"></i>
                                Skills & Talents
                            </h2>
                            
                            <div class="flex flex-wrap gap-3">
                                @foreach($alumni->skills_talents as $skill)
                                    <span class="px-4 py-2 rounded-xl font-medium border" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(129, 24, 68, 0.1) 100%); color: #9E1C60; border-color: rgba(158, 28, 96, 0.2);">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Batch Mates -->
                    @if($batchMates && $batchMates->count() > 0)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-users mr-3 text-purple-600"></i>
                                 Class of {{ $alumni->graduation_year }} Batch Mates
                            </h2>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($batchMates as $batchMate)
                                    <div class="flex items-center p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                                        <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);">
                                            @if($batchMate->photo_path)
                                                <img src="{{ asset('storage/' . $batchMate->photo_path) }}" alt="{{ $batchMate->first_name }}" class="w-12 h-12 rounded-full object-cover object-top">
                                            @else
                                                <span class="text-white font-semibold text-sm">{{ substr($batchMate->first_name, 0, 1) }}{{ substr($batchMate->last_name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $batchMate->first_name }} {{ $batchMate->middle_name }} {{ $batchMate->last_name }}</p>
                                            @if($batchMate->current_position)
                                                <p class="text-sm text-gray-600">{{ $batchMate->current_position }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    
                    <!-- Contact Information -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-address-card mr-3 text-blue-600"></i>
                            Contact Information
                        </h3>
                        
                        <div class="space-y-4">
                            @if($alumni->email && $alumni->allow_networking)
                                <div class="flex items-center">
                                    <i class="fas fa-envelope w-5 mr-3" style="color: #9E1C60;"></i>
                                    <a href="mailto:{{ $alumni->email }}" class="transition-colors" style="color: #9E1C60;" onmouseover="this.style.color='#8B1854'" onmouseout="this.style.color='#9E1C60'">{{ $alumni->email }}</a>
                                </div>
                            @endif

                            @if($alumni->phone && $alumni->allow_networking)
                                <div class="flex items-center">
                                    <i class="fas fa-phone w-5 text-green-600 mr-3"></i>
                                    <span class="text-gray-700">{{ $alumni->phone }}</span>
                                </div>
                            @endif

                            @if($alumni->linkedin_profile)
                                <div class="flex items-center">
                                    <i class="fab fa-linkedin w-5 text-blue-700 mr-3"></i>
                                    <a href="{{ $alumni->linkedin_profile }}" target="_blank" class="transition-colors" style="color: #9E1C60;" onmouseover="this.style.color='#8B1854'" onmouseout="this.style.color='#9E1C60'">LinkedIn Profile</a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Mentorship -->
                    @if($alumni->willing_to_mentor || $alumni->seeking_mentorship)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-hands-helping mr-3 text-green-600"></i>
                                Mentorship
                            </h3>
                            
                            <div class="space-y-4">
                                @if($alumni->willing_to_mentor)
                                    <div class="flex items-center p-3 bg-green-50 rounded-xl">
                                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                        <span class="text-green-800 font-medium">Available for Mentoring</span>
                                    </div>
                                @endif

                                @if($alumni->seeking_mentorship)
                                    <div class="flex items-center p-3 bg-yellow-50 rounded-xl">
                                        <i class="fas fa-user-graduate text-yellow-600 mr-3"></i>
                                        <span class="text-yellow-800 font-medium">Seeking Mentorship</span>
                                    </div>
                                @endif

                                @if($alumni->mentorship_areas && count($alumni->mentorship_areas) > 0)
                                    <div>
                                        <p class="text-sm text-gray-600 mb-2">Mentorship Areas:</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($alumni->mentorship_areas as $area)
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg text-sm">{{ $area }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Alumni Status -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-info-circle mr-3 text-indigo-600"></i>
                            Alumni Status
                        </h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">Verification Status</span>
                                @if($alumni->is_verified)
                                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Verified
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    </span>
                                @endif
                            </div>

                            @if($alumni->alumni_registration_date)
                                <div class="flex items-center justify-between">
                                    <span class="text-gray-600">Member Since</span>
                                    <span class="text-gray-900 font-medium">{{ $alumni->alumni_registration_date->format('M Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Logo and Description -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-white p-1">
                            <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold">USTED Alumni</h3>
                            <p class="text-gray-400 text-sm">Old Students Association</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-6 max-w-md">
                        Connecting generations of USTED graduates through our comprehensive alumni network and career development platform.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                        <li><a href="/alumni" class="text-gray-400 hover:text-white transition-colors">Alumni Directory</a></li>
                        <li><a href="/alumni/register" class="text-gray-400 hover:text-white transition-colors">Join Alumni</a></li>
                        <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors">Login</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i>alumni@USTED.edu.gh</li>
                        <li><i class="fas fa-phone mr-2"></i>+233 XX XXX XXXX</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>USTED Campus, Ghana</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} USTED Old Students Association. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
