<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Change Password - AAMUSTED Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .aamusted-gradient {
            background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
        }
        .aamusted-maroon {
            background-color: #9E1C60;
        }
        .aamusted-gold {
            background-color: #F5AD18;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%);">
    <div class="max-w-md w-full">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 aamusted-gradient rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                    <i class="fas fa-lock text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold mb-2" style="color: #9E1C60;">Change Your Password</h1>
                <p class="text-gray-600">Create a strong password for your account</p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-sm text-green-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Security Alert -->
            <div class="border-l-4 p-4 mb-6 rounded" style="background-color: rgba(158, 28, 96, 0.05); border-color: #9E1C60;">
                <div class="flex items-start">
                    <i class="fas fa-shield-alt mt-1 mr-3" style="color: #9E1C60;"></i>
                    <div class="text-sm" style="color: #9E1C60;">
                        <p class="font-semibold mb-1">Security Requirement</p>
                        <p>For your security, you must change your password before accessing the portal.</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('member.first-login.password.update') }}" class="space-y-6" x-data="{ showCurrent: false, showNew: false, showConfirm: false }">
                @csrf

                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-key mr-2"></i>Current Password *
                    </label>
                    <div class="relative">
                        <input 
                            :type="showCurrent ? 'text' : 'password'"
                            id="current_password" 
                            name="current_password" 
                            required
                            class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 transition-all @error('current_password') border-red-500 @enderror"
                            style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;"
                            placeholder="Enter your current password"
                        >
                        <button 
                            type="button"
                            @click="showCurrent = !showCurrent"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                        >
                            <i :class="showCurrent ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="mt-2 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2"></i>New Password *
                    </label>
                    <div class="relative">
                        <input 
                            :type="showNew ? 'text' : 'password'"
                            id="password" 
                            name="password" 
                            required
                            class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 transition-all @error('password') border-red-500 @enderror"
                            style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;"
                            placeholder="Create a strong password"
                        >
                        <button 
                            type="button"
                            @click="showNew = !showNew"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                        >
                            <i :class="showNew ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-check-double mr-2"></i>Confirm New Password *
                    </label>
                    <div class="relative">
                        <input 
                            :type="showConfirm ? 'text' : 'password'"
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 transition-all"
                            style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;"
                            placeholder="Confirm your new password"
                        >
                        <button 
                            type="button"
                            @click="showConfirm = !showConfirm"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
                        >
                            <i :class="showConfirm ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
                        </button>
                    </div>
                </div>

                <!-- Password Requirements -->
                <div class="rounded-lg p-4" style="background-color: rgba(245, 173, 24, 0.1);">
                    <p class="text-sm font-medium mb-2" style="color: #9E1C60;">
                        <i class="fas fa-info-circle mr-2"></i>Password Requirements:
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1">
                        <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>At least 8 characters long</li>
                        <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Contains uppercase and lowercase letters</li>
                        <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Contains at least one number</li>
                    </ul>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="w-full aamusted-gradient text-white font-bold py-3 px-6 rounded-lg transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl"
                >
                    <i class="fas fa-shield-alt mr-2"></i>Change Password & Continue
                </button>
            </form>

            <!-- Help Text -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>
                    <i class="fas fa-question-circle mr-1"></i>
                    Need help? Contact 
                    <a href="mailto:support@aamusted.edu.gh" class="hover:underline" style="color: #9E1C60;">support@aamusted.edu.gh</a>
                </p>
            </div>
        </div>

        <!-- Logout Link -->
        <div class="text-center mt-6">
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-gray-600 hover:text-gray-900 text-sm">
                    <i class="fas fa-sign-out-alt mr-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Alpine.js for password visibility toggle -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
