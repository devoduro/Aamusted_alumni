@extends('components.app-layout')

@section('title', 'Edit Profile')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <!-- Header Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);"></div>
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-12">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold text-white mb-2">✏️ Edit Profile</h1>
                        <p class="text-white text-opacity-90 text-lg">Update your personal information and settings</p>
                    </div>
                    <div class="hidden lg:flex items-center space-x-3">
                        <a href="{{ route('profile') }}" class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-4 py-2 rounded-lg hover:bg-opacity-30 transition-all duration-200 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center">
                <i class="fas fa-exclamation-circle mr-3 text-red-600"></i>
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Information -->
            <div class="lg:col-span-2">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-8">
                    <div class="flex items-center mb-6">
                        <div class="p-3 rounded-xl text-white mr-4 shadow-lg" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                            <i class="fas fa-user text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Profile Information</h2>
                            <p class="text-gray-600">Update your personal details and contact information</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Profile Photo -->
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                <div class="w-20 h-20 rounded-full overflow-hidden bg-gray-100 shadow-lg" style="border: 3px solid #F5AD18;">
                                    @if(auth()->guard('member')->check())
                                        @if(auth()->guard('member')->user()->photo_path)
                                            <img src="{{ asset('storage/' . auth()->guard('member')->user()->photo_path) }}" alt="Profile Photo" class="w-full h-full object-cover object-top">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                                <i class="fas fa-user text-white text-2xl"></i>
                                            </div>
                                        @endif
                                    @else
                                        @if(auth()->user()->profile_photo)
                                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                                <i class="fas fa-user text-white text-2xl"></i>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="flex-1">
                                <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-camera mr-2" style="color: #F5AD18;"></i>Profile Photo
                                </label>
                                <input type="file" name="profile_photo" id="profile_photo" accept="image/jpeg,image/png,image/jpg,image/gif" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium hover:file:opacity-90 file:cursor-pointer" style="file:background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%); file:color: #9E1C60;">
                                <p class="mt-1 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>PNG, JPG, GIF up to 2MB
                                </p>
                                @error('profile_photo')
                                    <p class="mt-1 text-sm text-red-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <!-- Name (Read-only) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user mr-2" style="color: #9E1C60;"></i>Full Name
                            </label>
                            <div class="w-full px-4 py-3 rounded-lg font-medium" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%); border: 2px solid rgba(158, 28, 96, 0.2);">
                                @if(auth()->guard('member')->check())
                                    {{ auth()->guard('member')->user()->first_name }} {{ auth()->guard('member')->user()->middle_name }} {{ auth()->guard('member')->user()->last_name }}
                                @else
                                    {{ auth()->user()->name }}
                                @endif
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                <i class="fas fa-lock mr-1"></i>Name cannot be changed. Contact admin if correction is needed.
                            </p>
                        </div>

                        <!-- Student ID (Read-only for members) -->
                        @if(auth()->guard('member')->check())
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-id-card mr-2" style="color: #F5AD18;"></i>Student ID
                            </label>
                            <div class="w-full px-4 py-3 rounded-lg font-medium" style="background: linear-gradient(135deg, rgba(245, 173, 24, 0.05) 0%, rgba(158, 28, 96, 0.05) 100%); border: 2px solid rgba(245, 173, 24, 0.2);">
                                {{ auth()->guard('member')->user()->student_id }}
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                <i class="fas fa-lock mr-1"></i>Student ID is permanent and cannot be modified.
                            </p>
                        </div>
                        @endif

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 transition-colors" style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4">
                            <button type="submit" class="px-6 py-3 text-white rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl flex items-center transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                <i class="fas fa-save mr-2"></i>
                                Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Password Change -->
            <div class="lg:col-span-1">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-8">
                    <div class="flex items-center mb-6">
                        <div class="p-3 rounded-xl text-white mr-4 shadow-lg" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%);">
                            <i class="fas fa-lock text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Change Password</h2>
                            <p class="text-gray-600 text-sm">Update your account password</p>
                        </div>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                            <div class="relative">
                                <input type="password" name="current_password" id="current_password" 
                                       class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 transition-colors" style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;">
                                <button type="button" onclick="togglePassword('current_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye" id="current_password_icon"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="password" 
                                       class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 transition-colors" style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;">
                                <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye" id="password_icon"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                       class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 transition-colors" style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;">
                                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-eye" id="password_confirmation_icon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Password Requirements -->
                        <div class="rounded-lg p-4" style="background-color: rgba(245, 173, 24, 0.1);">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">Password Requirements:</h4>
                            <ul class="text-xs text-gray-600 space-y-1">
                                <li class="flex items-center">
                                    <i class="fas fa-check mr-2" style="color: #F5AD18;"></i>
                                    At least 8 characters long
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check mr-2" style="color: #F5AD18;"></i>
                                    Contains uppercase and lowercase letters
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-check mr-2" style="color: #F5AD18;"></i>
                                    Contains at least one number
                                </li>
                            </ul>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-4">
                            <button type="submit" class="w-full px-4 py-3 text-white rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center transform hover:scale-105" style="background: linear-gradient(135deg, #F5AD18 0%, #9E1C60 100%);">
                                <i class="fas fa-key mr-2"></i>
                                Change Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Account Info -->
                <div class="mt-6 bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Information</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Role:</span>
                            <span class="font-medium text-gray-900 capitalize">{{ auth()->user()->role }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Member Since:</span>
                            <span class="font-medium text-gray-900">{{ auth()->user()->created_at->format('M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Last Updated:</span>
                            <span class="font-medium text-gray-900">{{ auth()->user()->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Password strength indicator
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const requirements = document.querySelectorAll('.password-requirement');
    
    // Check length
    const lengthReq = password.length >= 8;
    // Check uppercase and lowercase
    const caseReq = /[a-z]/.test(password) && /[A-Z]/.test(password);
    // Check number
    const numberReq = /\d/.test(password);
    
    updateRequirement(0, lengthReq);
    updateRequirement(1, caseReq);
    updateRequirement(2, numberReq);
});

function updateRequirement(index, met) {
    const requirements = document.querySelectorAll('.password-requirement i');
    if (requirements[index]) {
        if (met) {
            requirements[index].classList.remove('fa-times', 'text-red-500');
            requirements[index].classList.add('fa-check', 'text-green-500');
        } else {
            requirements[index].classList.remove('fa-check', 'text-green-500');
            requirements[index].classList.add('fa-times', 'text-red-500');
        }
    }
}
</script>
@endsection
