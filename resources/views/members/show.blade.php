@extends('components.app-layout')

@section('title', 'Alumni Profile')
@section('subtitle', 'View alumni details and academic information')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Alumni Profile Header -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl overflow-hidden border border-white/50">
            <div class="relative">
                <!-- Cover Background -->
                <div class="h-48 relative" style="background: linear-gradient(90deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%);">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-black/50 to-transparent"></div>
                </div>
                
                <!-- Profile Photo -->
                <div class="absolute -bottom-16 left-8">
                    <div class="w-32 h-32 rounded-full border-4 border-white shadow-xl overflow-hidden bg-white">
                        <x-member-photo :member="$member" class="w-full h-full object-cover object-top" />
                    </div>
                </div>

                <!-- Status Badges -->
                <div class="absolute top-4 right-4 flex gap-2">
                    @if($member->is_verified)
                        <span class="px-4 py-2 bg-green-500 text-white rounded-full text-sm font-semibold flex items-center shadow-lg">
                            <i class="fas fa-check-circle mr-2"></i>Verified Alumni
                        </span>
                    @else
                        <span class="px-4 py-2 bg-yellow-500 text-white rounded-full text-sm font-semibold flex items-center shadow-lg">
                            <i class="fas fa-clock mr-2"></i>Pending Verification
                        </span>
                    @endif
                    
                    @if($member->is_active)
                        <span class="px-4 py-2 bg-blue-500 text-white rounded-full text-sm font-semibold flex items-center shadow-lg">
                            <i class="fas fa-user-check mr-2"></i>Active
                        </span>
                    @endif
                </div>
            </div>

            <!-- Profile Info -->
            <div class="pt-20 pb-8 px-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="mb-6 lg:mb-0">
                        <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-1 break-words">
                            {{ $member->full_name }}
                        </h1>
                        <p class="mb-2 text-base text-gray-600">{{ collect([$member->program, $member->department, $member->faculty])->filter()->implode(' · ') }}</p>
                        @if($member->current_position)
                            <p class="text-xl font-semibold mb-2" style="color: #9E1C60;">{{ $member->current_position }}</p>
                        @endif
                        @if($member->employer)
                            <p class="text-lg text-gray-600 mb-2">{{ $member->employer }}</p>
                        @endif
                        <div class="flex items-center gap-4 text-gray-500">
                            @if($member->student_id)
                                <span class="flex items-center">
                                    <i class="fas fa-id-card mr-2"></i>{{ $member->display_student_id }}
                                </span>
                            @endif
                            @if($member->graduation_year)
                                <span class="flex items-center">
                                    <i class="fas fa-graduation-cap mr-2"></i>Class of {{ $member->graduation_year }}
                                </span>
                            @endif
                            @if($member->city && $member->country)
                                <span class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-2"></i>{{ $member->city }}, {{ $member->country }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
@if((auth()->guard('web')->check() && auth()->guard('web')->user()->role === 'admin') || (auth()->guard('member')->check() && auth()->guard('member')->id() === $member->id))
                        <a href="{{ route('members.statement', $member) }}" target="_blank" rel="noopener" class="px-6 py-3 font-semibold rounded-xl border-2 transition-all duration-200 hover:bg-gray-50" style="border-color:#9E1C60;color:#9E1C60;">
                            <i class="fas fa-print mr-2"></i>Account Statement
                        </a>
                        @endif
                        <a href="{{ route('members.edit', $member) }}" class="px-6 py-3 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                            <i class="fas fa-edit mr-2"></i>Edit Alumni
                        </a>
                        <a href="{{ route('members.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Directory
                        </a>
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
                        @if($member->graduation_year)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(255, 154, 0, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #FF9A00;">
                                    <i class="fas fa-calendar text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Graduation Year</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->graduation_year }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->faculty)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(245, 173, 24, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #F5AD18;">
                                    <i class="fas fa-university text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Faculty</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->faculty }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->department)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(245, 173, 24, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #F5AD18;">
                                    <i class="fas fa-building text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Department</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->department }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->hall_residence)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(245, 173, 24, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #F5AD18;">
                                    <i class="fas fa-home text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Hall of Residence</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->hall_residence }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->campus)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #9E1C60;">
                                    <i class="fas fa-building text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Campus</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->campus }} Campus</p>
                                </div>
                            </div>
                        @endif

                        @if($member->academicProgram)
                            <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #9E1C60;">
                                    <i class="fas fa-book text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Programme</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->academicProgram->name }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Professional Information -->
                @if($member->current_position || $member->employer || $member->industry)
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-briefcase mr-3" style="color: #9E1C60;"></i>
                            Professional Information
                        </h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if($member->current_position)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #9E1C60;">
                                        <i class="fas fa-user-tie text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Current Position</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $member->current_position }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($member->employer)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #9E1C60;">
                                        <i class="fas fa-building text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Employer</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $member->employer }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($member->industry)
                                <div class="flex items-center p-4 rounded-2xl" style="background-color: rgba(34, 139, 34, 0.1);">
                                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mr-4" style="background-color: #228B22;">
                                        <i class="fas fa-industry text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Industry</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $member->industry }}</p>
                                    </div>
                                </div>
                            @endif

                            @if($member->work_address)
                                <div class="flex items-center p-4 bg-gray-50 rounded-2xl">
                                    <div class="w-12 h-12 bg-gray-600 rounded-xl flex items-center justify-center mr-4">
                                        <i class="fas fa-map-marker-alt text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Work Address</p>
                                        <p class="text-lg font-semibold text-gray-900">{{ $member->work_address }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Skills & Interests -->
                @if($member->skills_talents && count($member->skills_talents) > 0)
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-lightbulb mr-3" style="color: #F5AD18;"></i>
                            Skills & Talents
                        </h2>
                        
                        <div class="flex flex-wrap gap-3">
                            @foreach($member->skills_talents as $skill)
                                <span class="px-4 py-2 rounded-xl font-medium border" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(129, 24, 68, 0.1) 100%); color: #9E1C60; border-color: rgba(158, 28, 96, 0.2);">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Personal Information -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-user mr-3 text-indigo-600"></i>
                        Personal Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($member->date_of_birth)
                            <div class="flex items-center p-4 bg-pink-50 rounded-2xl">
                                <div class="w-12 h-12 bg-pink-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-birthday-cake text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Date of Birth</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->date_of_birth->format('F j, Y') }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->gender)
                            <div class="flex items-center p-4 bg-cyan-50 rounded-2xl">
                                <div class="w-12 h-12 bg-cyan-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Gender</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($member->gender) }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->marital_status)
                            <div class="flex items-center p-4 bg-rose-50 rounded-2xl">
                                <div class="w-12 h-12 bg-rose-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-heart text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Marital Status</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ ucfirst($member->marital_status) }}</p>
                                </div>
                            </div>
                        @endif

                        @if($member->city && $member->country)
                            <div class="flex items-center p-4 bg-emerald-50 rounded-2xl">
                                <div class="w-12 h-12 bg-emerald-600 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-globe text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Location</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $member->city }}, {{ $member->country }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                
                <!-- Contact Information -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-address-card mr-3" style="color: #9E1C60;"></i>
                        Contact Information
                    </h3>
                    
                    <div class="space-y-4">
                        @unless($member->email || $member->phone || $member->whatsapp_phone || $member->linkedin_profile)
                            <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500">No contact details on file yet.</p>
                        @endunless
                        @if($member->email)
                            <div class="flex items-center p-3 rounded-xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                <i class="fas fa-envelope w-5 mr-3" style="color: #9E1C60;"></i>
                                <div>
                                    <p class="text-sm text-gray-600">Email</p>
                                    <a href="mailto:{{ $member->email }}" class="font-medium transition-colors" style="color: #9E1C60;" onmouseover="this.style.color='#8B1854'" onmouseout="this.style.color='#9E1C60'">{{ $member->email }}</a>
                                </div>
                            </div>
                        @endif

                        @if($member->phone)
                            <div class="flex items-center p-3 rounded-xl" style="background-color: rgba(34, 139, 34, 0.1);">
                                <i class="fas fa-phone w-5 mr-3" style="color: #228B22;"></i>
                                <div>
                                    <p class="text-sm text-gray-600">Phone</p>
                                    <span class="text-gray-900 font-medium">{{ $member->phone }}</span>
                                </div>
                            </div>
                        @endif

                        @if($member->whatsapp_phone)
                            <div class="flex items-center p-3 rounded-xl" style="background-color: rgba(34, 139, 34, 0.1);">
                                <i class="fab fa-whatsapp w-5 mr-3" style="color: #228B22;"></i>
                                <div>
                                    <p class="text-sm text-gray-600">WhatsApp</p>
                                    <span class="text-gray-900 font-medium">{{ $member->whatsapp_phone }}</span>
                                </div>
                            </div>
                        @endif

                        @if($member->linkedin_profile)
                            <div class="flex items-center p-3 rounded-xl" style="background-color: rgba(158, 28, 96, 0.1);">
                                <i class="fab fa-linkedin w-5 mr-3" style="color: #9E1C60;"></i>
                                <div>
                                    <p class="text-sm text-gray-600">LinkedIn</p>
                                    <a href="{{ $member->linkedin_profile }}" target="_blank" class="font-medium transition-colors" style="color: #9E1C60;" onmouseover="this.style.color='#8B1854'" onmouseout="this.style.color='#9E1C60'">View Profile</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Alumni Contributions -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-hand-holding-usd mr-3" style="color: #228B22;"></i>
                        Alumni Contributions
                    </h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-green-50 rounded-xl">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-coins text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Total Contributions</p>
                                    <p class="text-lg font-bold text-green-600">
                                        ${{ number_format($member->total_donations ?? 0, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">This Year ({{ date('Y') }})</p>
                                    <p class="text-lg font-bold text-blue-600">
                                        ${{ number_format($member->yearly_donations ?? 0, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($member->last_donation_date)
                            <div class="flex items-center justify-between p-4 bg-purple-50 rounded-xl">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-clock text-white"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Last Contribution</p>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $member->last_donation_date->format('M j, Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-center justify-between p-4 bg-orange-50 rounded-xl">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-trophy text-white"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Contribution Rank</p>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $member->donation_rank ?? 'Not ranked' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mentorship -->
                @if($member->willing_to_mentor || $member->seeking_mentorship)
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-hands-helping mr-3 text-green-600"></i>
                            Mentorship
                        </h3>
                        
                        <div class="space-y-4">
                            @if($member->willing_to_mentor)
                                <div class="flex items-center p-4 bg-green-50 rounded-xl">
                                    <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                    <span class="text-green-800 font-medium">Available for Mentoring</span>
                                </div>
                            @endif

                            @if($member->seeking_mentorship)
                                <div class="flex items-center p-4 bg-yellow-50 rounded-xl">
                                    <i class="fas fa-user-graduate text-yellow-600 mr-3"></i>
                                    <span class="text-yellow-800 font-medium">Seeking Mentorship</span>
                                </div>
                            @endif

                            @if($member->mentorship_areas && count($member->mentorship_areas) > 0)
                                <div>
                                    <p class="text-sm text-gray-600 mb-3">Mentorship Areas:</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($member->mentorship_areas as $area)
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg text-sm font-medium">{{ $area }}</span>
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
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                            <span class="text-gray-600">Verification Status</span>
                            @if($member->is_verified)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                                    <i class="fas fa-check-circle mr-1"></i>Verified
                                </span>
                            @else
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                                    <i class="fas fa-clock mr-1"></i>Pending
                                </span>
                            @endif
                        </div>

                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                            <span class="text-gray-600">Profile Status</span>
                            @if($member->profile_public)
                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                                    <i class="fas fa-globe mr-1"></i>Public
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">
                                    <i class="fas fa-lock mr-1"></i>Private
                                </span>
                            @endif
                        </div>

                        @if($member->alumni_registration_date)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-gray-600">Alumni Since</span>
                                <span class="text-gray-900 font-medium">{{ $member->alumni_registration_date->format('M Y') }}</span>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- Alumni Preferences -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-cog mr-3" style="color: #9E1C60;"></i>
                        Preferences
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Newsletter</span>
                            <span class="text-sm" style="color: {{ $member->receive_newsletter ? '#228B22' : '#DC2626' }}">
                                <i class="fas fa-{{ $member->receive_newsletter ? 'check' : 'times' }} mr-1"></i>
                                {{ $member->receive_newsletter ? 'Subscribed' : 'Unsubscribed' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Job Alerts</span>
                            <span class="text-sm" style="color: {{ $member->receive_job_alerts ? '#228B22' : '#DC2626' }}">
                                <i class="fas fa-{{ $member->receive_job_alerts ? 'check' : 'times' }} mr-1"></i>
                                {{ $member->receive_job_alerts ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Event Invites</span>
                            <span class="text-sm" style="color: {{ $member->receive_event_invites ? '#228B22' : '#DC2626' }}">
                                <i class="fas fa-{{ $member->receive_event_invites ? 'check' : 'times' }} mr-1"></i>
                                {{ $member->receive_event_invites ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Networking</span>
                            <span class="text-sm" style="color: {{ $member->allow_networking ? '#228B22' : '#DC2626' }}">
                                <i class="fas fa-{{ $member->allow_networking ? 'check' : 'times' }} mr-1"></i>
                                {{ $member->allow_networking ? 'Allowed' : 'Restricted' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
