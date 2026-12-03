@extends('components.app-layout')

@section('title', 'My Profile')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);"></div>
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-12">
                <h1 class="text-4xl font-bold text-white mb-2">👤 My Profile</h1>
                <p class="text-white text-opacity-90 text-lg">View and manage your profile information</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden">
            <div class="p-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Profile Photo and Basic Info -->
                    <div class="md:w-1/3 flex flex-col items-center">
                        <div class="w-32 h-32 rounded-full overflow-hidden mb-4 shadow-2xl" style="border: 4px solid #F5AD18;">
                            @if(auth()->guard('member')->check())
                                @if(auth()->guard('member')->user()->photo_path)
                                    <img src="{{ asset('storage/' . auth()->guard('member')->user()->photo_path) }}" alt="Profile Photo" class="w-full h-full object-cover object-top">
                                @else
                                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                        <i class="fas fa-user text-white text-4xl"></i>
                                    </div>
                                @endif
                            @else
                                @if($user->profile_photo)
                                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                        <i class="fas fa-user text-white text-4xl"></i>
                                    </div>
                                @endif
                            @endif
                        </div>
                        
                        <h3 class="text-2xl font-bold mb-1" style="color: #9E1C60;">
                            @if(auth()->guard('member')->check())
                                {{ auth()->guard('member')->user()->first_name }} {{ auth()->guard('member')->user()->last_name }}
                            @else
                                {{ $user->name }}
                            @endif
                        </h3>
                        
                        <p class="text-sm text-gray-600 mb-3">
                            <i class="fas fa-envelope mr-1" style="color: #F5AD18;"></i>
                            @if(auth()->guard('member')->check())
                                {{ auth()->guard('member')->user()->email }}
                            @else
                                {{ $user->email }}
                            @endif
                        </p>
                        
                        @if(auth()->guard('member')->check())
                            <div class="flex items-center mb-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full text-white shadow-md" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                    <i class="fas fa-graduation-cap mr-1"></i>Alumni Member
                                </span>
                            </div>
                        @else
                            <div class="flex items-center mb-4">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: rgba(158, 28, 96, 0.1); color: #9E1C60;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Profile Details -->
                    <div class="md:w-2/3">
                        <div class="space-y-6">
                            @if(auth()->guard('member')->check())
                                <!-- Member Information -->
                                <div>
                                    <h4 class="text-lg font-bold mb-4" style="color: #9E1C60;">
                                        <i class="fas fa-info-circle mr-2"></i>Alumni Information
                                    </h4>
                                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div class="p-4 rounded-lg" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);">
                                            <dt class="text-xs font-medium text-gray-500 uppercase">Student ID</dt>
                                            <dd class="mt-1 text-sm font-semibold" style="color: #9E1C60;">{{ auth()->guard('member')->user()->student_id }}</dd>
                                        </div>
                                        <div class="p-4 rounded-lg" style="background: linear-gradient(135deg, rgba(245, 173, 24, 0.05) 0%, rgba(158, 28, 96, 0.05) 100%);">
                                            <dt class="text-xs font-medium text-gray-500 uppercase">Graduation Year</dt>
                                            <dd class="mt-1 text-sm font-semibold" style="color: #F5AD18;">{{ auth()->guard('member')->user()->graduation_year }}</dd>
                                        </div>
                                        @if(auth()->guard('member')->user()->academicProgram)
                                        <div class="p-4 rounded-lg col-span-2" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);">
                                            <dt class="text-xs font-medium text-gray-500 uppercase">Programme</dt>
                                            <dd class="mt-1 text-sm font-semibold text-gray-900">{{ auth()->guard('member')->user()->academicProgram->name }}</dd>
                                        </div>
                                        @endif
                                        @if(auth()->guard('member')->user()->phone)
                                        <div class="p-4 rounded-lg" style="background: linear-gradient(135deg, rgba(245, 173, 24, 0.05) 0%, rgba(158, 28, 96, 0.05) 100%);">
                                            <dt class="text-xs font-medium text-gray-500 uppercase">Phone</dt>
                                            <dd class="mt-1 text-sm font-semibold text-gray-900">{{ auth()->guard('member')->user()->phone }}</dd>
                                        </div>
                                        @endif
                                        @if(auth()->guard('member')->user()->current_position)
                                        <div class="p-4 rounded-lg" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);">
                                            <dt class="text-xs font-medium text-gray-500 uppercase">Current Position</dt>
                                            <dd class="mt-1 text-sm font-semibold text-gray-900">{{ auth()->guard('member')->user()->current_position }}</dd>
                                        </div>
                                        @endif
                                    </dl>
                                </div>
                            @endif

                            <div class="flex items-center justify-end mt-6">
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-6 py-3 text-white rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
