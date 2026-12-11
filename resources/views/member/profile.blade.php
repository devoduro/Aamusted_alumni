@extends('member.layouts.app')

@section('title', 'My Profile')
@section('subtitle', 'Your details, photo and password')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @include('partials.activation-banner', ['member' => $member])

        <!-- Profile header -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 mb-10 overflow-hidden">
            <div class="relative p-8" style="background:linear-gradient(135deg,#9E1C60 0%,#7d1650 55%,#F5AD18 140%)">
                <div class="flex flex-col md:flex-row items-center gap-6 md:gap-8">
                    <div class="relative">
                        <div class="w-32 h-32 rounded-full ring-4 ring-white/40 shadow-2xl overflow-hidden bg-white">
                            <x-member-photo :member="$member" class="w-full h-full object-cover object-top" />
                        </div>
                        <span class="absolute bottom-1 right-1 flex h-9 w-9 items-center justify-center rounded-full text-white shadow-lg" style="background:#F5AD18" title="Change your photo in Profile settings"><i class="fas fa-camera text-sm"></i></span>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <p class="text-xs font-bold uppercase tracking-widest text-white/70">USTED Alumni Association</p>
                        <h1 class="mt-1 text-3xl md:text-4xl font-extrabold text-white">{{ $member->full_name }}</h1>
                        <p class="mt-1 text-white/90 font-medium">{{ $member->program ?: 'Alumnus' }}@if($member->graduation_year) &middot; Class of {{ $member->graduation_year }}@endif</p>
                        <div class="mt-4 flex flex-wrap items-center justify-center md:justify-start gap-3">
                            <span class="inline-flex items-center rounded-full bg-white/15 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/30">
                                @if($member->is_verified)<i class="fas fa-check-circle mr-2" style="color:#F5AD18"></i>Verified member @else<i class="fas fa-clock mr-2" style="color:#F5AD18"></i>Pending verification @endif
                            </span>
                            @if($member->student_id)<span class="inline-flex items-center rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-white/90"><i class="fas fa-id-card mr-2"></i>{{ $member->student_id }}</span>@endif
                            @if($member->faculty)<span class="inline-flex items-center rounded-full bg-white/10 px-4 py-1.5 text-sm font-medium text-white/90"><i class="fas fa-university mr-2"></i>{{ \Illuminate\Support\Str::limit($member->faculty, 40) }}</span>@endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y md:divide-y-0 divide-gray-100 text-center">
                <div class="p-6"><div class="text-2xl font-extrabold" style="color:#9E1C60">{{ $member->graduation_year ?: '—' }}</div><div class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Graduation year</div></div>
                <div class="p-6"><div class="text-2xl font-extrabold" style="color:#9E1C60">GH₵{{ number_format((float) $member->total_dues_paid, 0) }}</div><div class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Dues paid</div></div>
                <div class="p-6"><div class="text-2xl font-extrabold" style="color:#F5AD18">GH₵{{ number_format((float) $member->dues_credit, 2) }}</div><div class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Dues credit</div></div>
                <div class="p-6"><div class="text-2xl font-extrabold" style="color:#9E1C60">{{ $member->created_at ? (int) $member->created_at->diffInYears(now()) : 0 }}</div><div class="mt-1 text-xs font-semibold uppercase tracking-wide text-gray-500">Years a member</div></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Enhanced Main Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 overflow-hidden">
                    <div class="p-8 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <i class="fas fa-user-edit text-white text-xl"></i>
                            </div>
                            Personal Information
                        </h2>
                        <p class="text-gray-600 mt-2">Update your personal details and preferences</p>
                    </div>
                    <form method="POST" action="{{ route('member.profile.update') }}" class="p-8">
                    @csrf
                    @method('PUT')

                    <div class="space-y-8">
                        <!-- Personal Details Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-user text-indigo-600 mr-3"></i>Basic Information
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- First Name -->
                                <div class="group">
                                    <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-user-tag text-indigo-500 mr-2"></i>First Name *
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" required
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300 @error('first_name') border-red-500 @enderror">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-check text-green-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </div>
                                    </div>
                                    @error('first_name')
                                        <p class="text-red-500 text-sm mt-2 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Last Name -->
                                <div class="group">
                                    <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-user-tag text-indigo-500 mr-2"></i>Last Name *
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" required
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300 @error('last_name') border-red-500 @enderror">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-check text-green-500 opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                        </div>
                                    </div>
                                    @error('last_name')
                                        <p class="text-red-500 text-sm mt-2 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Middle Name -->
                                <div class="group">
                                    <label for="middle_name" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-user-tag text-gray-500 mr-2"></i>Middle Name
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $member->middle_name) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <span class="text-xs text-gray-400">Optional</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="group">
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-envelope text-blue-500 mr-2"></i>Email Address *
                                    </label>
                                    <div class="relative">
                                        <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" required
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300 @error('email') border-red-500 @enderror">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-at text-blue-400"></i>
                                        </div>
                                    </div>
                                    @error('email')
                                        <p class="text-red-500 text-sm mt-2 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-phone text-green-600 mr-3"></i>Contact Information
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Phone -->
                                <div class="group">
                                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-phone text-green-500 mr-2"></i>Phone Number
                                    </label>
                                    <div class="relative">
                                        <input type="tel" id="phone" name="phone" inputmode="tel" autocomplete="tel" placeholder="0241234567" value="{{ old('phone', $member->phone) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-mobile-alt text-green-400"></i>
                                        </div>
                                    </div>
                                    @error('phone')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                                </div>

                                <!-- WhatsApp Phone -->
                                <div class="group">
                                    <label for="whatsapp_phone" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fab fa-whatsapp text-green-500 mr-2"></i>WhatsApp Number
                                    </label>
                                    <div class="relative">
                                        <input type="tel" id="whatsapp_phone" name="whatsapp_phone" value="{{ old('whatsapp_phone', $member->whatsapp_phone) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fab fa-whatsapp text-green-400"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-briefcase text-purple-600 mr-3"></i>Professional Information
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Occupation -->
                                <div class="group">
                                    <label for="occupation" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-user-tie text-purple-500 mr-2"></i>Occupation
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="occupation" name="occupation" value="{{ old('occupation', $member->occupation) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-briefcase text-purple-400"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Employer -->
                                <div class="group">
                                    <label for="employer" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-building text-purple-500 mr-2"></i>Employer
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="employer" name="employer" value="{{ old('employer', $member->employer) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-purple-500/20 focus:border-purple-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-building text-purple-400"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information Section -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-map-marker-alt text-red-600 mr-3"></i>Address Information
                        </h3>
                        <div class="space-y-6">
                            <!-- Address -->
                            <div class="group">
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-home text-red-500 mr-2"></i>Street Address
                                </label>
                                <div class="relative">
                                    <textarea id="address" name="address" rows="4"
                                              class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-red-500/20 focus:border-red-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300 resize-none"
                                              placeholder="Enter your complete address...">{{ old('address', $member->address) }}</textarea>
                                    <div class="absolute bottom-3 right-3 text-xs text-gray-400">
                                        <i class="fas fa-map text-red-400 mr-1"></i>Optional
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- City -->
                                <div class="group">
                                    <label for="city" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-city text-red-500 mr-2"></i>City
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="city" name="city" value="{{ old('city', $member->city) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-red-500/20 focus:border-red-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-city text-red-400"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- State -->
                                <div class="group">
                                    <label for="state" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-flag text-red-500 mr-2"></i>State/Region
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="state" name="state" value="{{ old('state', $member->state) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-red-500/20 focus:border-red-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-flag text-red-400"></i>
                                        </div>
                                    </div>
                                </div>

                                <!-- Postal Code -->
                                <div class="group">
                                    <label for="postal_code" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                        <i class="fas fa-mail-bulk text-red-500 mr-2"></i>Postal Code
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $member->postal_code) }}"
                                               class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-red-500/20 focus:border-red-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                            <i class="fas fa-mail-bulk text-red-400"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact Section -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-exclamation-triangle text-orange-600 mr-3"></i>Emergency Contact
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="group">
                                <label for="emergency_contact_name" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-user-shield text-orange-500 mr-2"></i>Contact Name
                                </label>
                                <div class="relative">
                                    <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}"
                                           class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-orange-500/20 focus:border-orange-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                        <i class="fas fa-user-shield text-orange-400"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="group">
                                <label for="emergency_contact_phone" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                    <i class="fas fa-phone-alt text-orange-500 mr-2"></i>Contact Phone
                                </label>
                                <div class="relative">
                                    <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}"
                                           class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-orange-500/20 focus:border-orange-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                        <i class="fas fa-phone-alt text-orange-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Communication Preferences Section -->
                    <div class="rounded-2xl border-2 border-amber-200 bg-amber-50 p-5">
                        <label for="current_password_contact" class="mb-2 block text-sm font-semibold text-gray-800"><i class="fas fa-shield-alt mr-2 text-amber-600"></i>Current password <span class="font-normal text-gray-600">(only needed if you change your email or phone number)</span></label>
                        <input type="password" id="current_password_contact" name="current_password" autocomplete="current-password"
                               class="w-full rounded-2xl border-2 border-amber-200 bg-white px-4 py-3 focus:border-amber-500 focus:outline-none focus:ring-4 focus:ring-amber-500/20">
                        @error('current_password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        <p class="mt-2 text-xs text-gray-600">Your email and phone receive password-reset links and dues payment links, so we confirm it is you before they change.</p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-bell text-yellow-600 mr-3"></i>Communication Preferences
                        </h3>
                        <div class="space-y-4">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border-2 border-blue-100">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center">
                                        <div class="relative">
                                            <input type="checkbox" name="receive_newsletter" value="1" {{ old('receive_newsletter', $member->receive_newsletter) ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <div class="w-6 h-6 border-2 border-blue-300 rounded-lg flex items-center justify-center peer-checked:border-blue-600 peer-checked:bg-blue-600 transition-all duration-200">
                                                <i class="fas fa-check text-white text-sm opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-semibold text-gray-900">Email Newsletter</div>
                                            <div class="text-sm text-gray-600">Receive newsletter and email updates</div>
                                        </div>
                                    </div>
                                    <div class="text-blue-600">
                                        <i class="fas fa-envelope text-2xl"></i>
                                    </div>
                                </label>
                            </div>
                            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-100">
                                <label class="flex items-center justify-between cursor-pointer">
                                    <div class="flex items-center">
                                        <div class="relative">
                                            <input type="checkbox" name="receive_sms" value="1" {{ old('receive_sms', $member->receive_sms) ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <div class="w-6 h-6 border-2 border-green-300 rounded-lg flex items-center justify-center peer-checked:border-green-600 peer-checked:bg-green-600 transition-all duration-200">
                                                <i class="fas fa-check text-white text-sm opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="font-semibold text-gray-900">SMS Notifications</div>
                                            <div class="text-sm text-gray-600">Receive SMS notifications and alerts</div>
                                        </div>
                                    </div>
                                    <div class="text-green-600">
                                        <i class="fas fa-sms text-2xl"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Submit Button -->
                    <div class="pt-8 border-t-2 border-gray-100">
                        <button type="submit" class="group relative w-full bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 text-white py-6 px-8 rounded-2xl font-bold text-xl transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative flex items-center justify-center">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-save text-white"></i>
                                </div>
                                <span>Update Profile</span>
                                <i class="fas fa-arrow-right ml-4 group-hover:translate-x-1 transition-transform duration-200"></i>
                            </div>
                        </button>
                        <div class="text-center mt-4">
                            <p class="text-sm text-gray-500 flex items-center justify-center">
                                <i class="fas fa-shield-alt text-indigo-500 mr-2"></i>
                                Your information is secure and encrypted
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Enhanced Sidebar -->
        <div class="space-y-8">
            <!-- Change Password Card -->
            <div class="bg-gradient-to-br from-white via-gray-50 to-indigo-50 rounded-3xl shadow-xl border-2 border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 p-6">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-lock text-white"></i>
                        </div>
                        Change Password
                    </h3>
                    <p class="text-indigo-100 mt-2">Keep your account secure with a strong password</p>
                </div>
                <form method="POST" action="{{ route('member.password.change') }}" class="p-8">
                    @csrf
                    <div class="space-y-6">
                        <div class="group">
                            <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-shield-alt text-gray-500 mr-2"></i>Current Password
                            </label>
                            <div class="relative">
                                <input type="password" id="current_password" name="current_password" required
                                       class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i class="fas fa-eye-slash text-gray-400 cursor-pointer hover:text-indigo-500 transition-colors" onclick="togglePassword('current_password')"></i>
                                </div>
                            </div>
                        </div>
                        <div class="group">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-key text-green-500 mr-2"></i>New Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                       class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-green-500/20 focus:border-green-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i class="fas fa-eye-slash text-gray-400 cursor-pointer hover:text-green-500 transition-colors" onclick="togglePassword('password')"></i>
                                </div>
                            </div>
                        </div>
                        <div class="group">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-3 flex items-center">
                                <i class="fas fa-check-double text-blue-500 mr-2"></i>Confirm Password
                            </label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                       class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 bg-gradient-to-r from-gray-50 to-white shadow-inner transition-all duration-300">
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i class="fas fa-eye-slash text-gray-400 cursor-pointer hover:text-blue-500 transition-colors" onclick="togglePassword('password_confirmation')"></i>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="group w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white py-4 px-6 rounded-2xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <div class="flex items-center justify-center">
                                <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-key text-white text-sm"></i>
                                </div>
                                <span>Update Password</span>
                                <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform duration-200"></i>
                            </div>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Membership card -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6" style="background:linear-gradient(135deg,#9E1C60,#7d1650)">
                    <h3 class="text-lg font-bold text-white flex items-center"><i class="fas fa-id-badge mr-3" style="color:#F5AD18"></i>My Membership</h3>
                </div>
                <div class="p-6 space-y-4 text-sm">
                    <div class="flex items-center justify-between"><span class="text-gray-500">Member since</span><span class="font-bold text-gray-900">{{ $member->created_at->format('M Y') }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-gray-500">Status</span>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $member->is_verified ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">{{ $member->is_verified ? 'Verified' : 'Pending verification' }}</span></div>
                    @if($member->department)<div class="flex items-center justify-between gap-4"><span class="text-gray-500">Department</span><span class="text-right font-semibold text-gray-900">{{ \Illuminate\Support\Str::limit($member->department, 34) }}</span></div>@endif
                    @if($member->campus)<div class="flex items-center justify-between"><span class="text-gray-500">Campus</span><span class="font-semibold text-gray-900">{{ $member->campus }}</span></div>@endif
                </div>
            </div>

            <!-- Quick links -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6" style="background:linear-gradient(135deg,#F5AD18,#db9410)">
                    <h3 class="text-lg font-bold text-white flex items-center"><i class="fas fa-link mr-3"></i>Quick Links</h3>
                </div>
                <div class="p-4 space-y-2">
                    @foreach([
                        [route('member.dashboard').'#donate-section', 'fa-credit-card', 'Pay dues', 'Now or in advance'],
                        [route('member.find-mentors'), 'fa-user-friends', 'Find mentors', 'Connect with fellow alumni'],
                        [route('member.events.index'), 'fa-calendar-alt', 'Events', 'Programmes and gatherings'],
                    ] as [$href, $icon, $title, $sub])
                        <a href="{{ $href }}" class="group flex items-center rounded-2xl p-3 transition hover:bg-gray-50">
                            <span class="mr-4 flex h-11 w-11 items-center justify-center rounded-full text-white" style="background:#9E1C60"><i class="fas {{ $icon }}"></i></span>
                            <span class="flex-1"><span class="block font-semibold text-gray-900">{{ $title }}</span><span class="block text-xs text-gray-500">{{ $sub }}</span></span>
                            <i class="fas fa-arrow-right text-gray-300 transition group-hover:translate-x-1" style="color:#9E1C60"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.nextElementSibling.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    }
}

// Add smooth animations and interactions
document.addEventListener('DOMContentLoaded', function() {
    // Add floating animation to background elements
    const floatingElements = document.querySelectorAll('.floating-element');
    floatingElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.5}s`;
    });
    
    // Add form validation feedback
    const inputs = document.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('border-red-300');
                this.classList.remove('border-gray-200');
            } else {
                this.classList.remove('border-red-300');
                this.classList.add('border-green-300');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('border-red-300');
                this.classList.add('border-green-300');
            }
        });
    });
    
    // Add password strength indicator
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            const strength = calculatePasswordStrength(this.value);
            updatePasswordStrengthIndicator(strength);
        });
    }
});

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[0-9]/.test(password)) strength++;
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    return strength;
}

function updatePasswordStrengthIndicator(strength) {
    const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500'];
    const labels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    
    // This would update a strength indicator if we had one in the UI
    console.log(`Password strength: ${labels[strength - 1] || 'Very Weak'}`);
}
</script>

@endsection
