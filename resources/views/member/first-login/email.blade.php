<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Set Your Email - USTED Alumni</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .USTED-gradient {
            background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%);">
    <div class="max-w-md w-full">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 USTED-gradient rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg">
                    <i class="fas fa-envelope text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold mb-2" style="color: #9E1C60;">Welcome, {{ $member->first_name }}!</h1>
                <p class="text-gray-600">Please set your email and phone number to continue</p>
            </div>

            <!-- Info Alert -->
            <div class="border-l-4 p-4 mb-6 rounded" style="background-color: rgba(245, 173, 24, 0.1); border-color: #F5AD18;">
                <div class="flex items-start">
                    <i class="fas fa-info-circle mt-1 mr-3" style="color: #F5AD18;"></i>
                    <div class="text-sm" style="color: #9E1C60;">
                        <p class="font-semibold mb-1">First Time Login</p>
                        <p>You're signing in for the first time. We don't hold your contact details yet, so please give us your email address and phone number. We use them for your payment receipts, notifications and password reset. After this you will set your own password and can activate your account by paying the annual dues.</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('member.first-login.email.update') }}" class="space-y-6">
                @csrf

                <!-- Student ID Display -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-id-card mr-2"></i>Student ID
                    </label>
                    <div class="bg-gray-50 border border-gray-300 rounded-lg px-4 py-3 text-gray-700">
                        {{ $member->student_id }}
                    </div>
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-2"></i>Email Address *
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 transition-all @error('email') border-red-500 @enderror"
                        style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;"
                        placeholder="your.email@example.com"
                        autofocus
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-lock mr-1"></i>Your email will be kept private and secure
                    </p>
                </div>

                <!-- Phone Number Input -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-phone mr-2"></i>Phone Number *
                    </label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone', $member->phone) }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 transition-all @error('phone') border-red-500 @enderror"
                        style="focus:ring-color: #9E1C60; focus:border-color: #9E1C60;"
                        placeholder="+233 24 123 4567"
                    >
                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-sms mr-1"></i>You'll receive a welcome SMS with your login details
                    </p>
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="w-full USTED-gradient text-white font-bold py-3 px-6 rounded-lg transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl"
                >
                    <i class="fas fa-arrow-right mr-2"></i>Continue
                </button>
            </form>

            <!-- Help Text -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>
                    <i class="fas fa-question-circle mr-1"></i>
                    Need help? Contact 
                    <a href="mailto:support@USTED.edu.gh" class="hover:underline" style="color: #9E1C60;">support@USTED.edu.gh</a>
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
</body>
</html>
