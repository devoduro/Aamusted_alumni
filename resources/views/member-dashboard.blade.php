@extends('components.app-layout')

@section('title', 'My Dashboard')
@section('subtitle', 'Welcome back')

@section('content')
<style>
    .USTED-gradient {
        background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
    }
    .USTED-card {
        transition: all 0.3s ease;
    }
    .USTED-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(158, 28, 96, 0.15);
    }
    .stat-icon {
        background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%);
    }
</style>

<div class="min-h-screen py-8" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="USTED-gradient rounded-3xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold mb-2">Welcome Back, {{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }} 🎓</h1>
                        <p class="text-white text-opacity-90 text-lg mb-4">
                            {{ $member->academicProgram->name ?? $member->program ?? 'Alumni' }} • Class of {{ $member->graduation_year }}
                        </p>
                        <div class="flex items-center gap-4 flex-wrap">
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-id-card mr-2"></i>{{ $member->student_id }}
                            </span>
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-envelope mr-2"></i>{{ $member->email }}
                            </span>
                        </div>
                    </div>
                    <div class="text-center bg-white bg-opacity-10 rounded-2xl p-6 backdrop-blur-sm">
                        <div class="text-sm text-white text-opacity-80 mb-2">Profile Completion</div>
                        <div class="text-5xl font-bold mb-2">{{ $memberStats['profile_completion'] }}%</div>
                        <div class="w-32 h-2 bg-white bg-opacity-20 rounded-full overflow-hidden">
                            <div class="h-full bg-white rounded-full transition-all" style="width: {{ $memberStats['profile_completion'] }}%"></div>
                        </div>
                        @if($memberStats['profile_completion'] < 100)
                            <a href="{{ route('profile') }}" class="text-sm text-white hover:text-yellow-200 underline mt-3 inline-block">
                                Complete Profile →
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @include('partials.activation-banner', ['member' => $member])
        @include('partials.member-dues', ['member' => $member])

        <!-- Quick Actions & Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Make a Contribution Card -->
            <div class="lg:col-span-1 USTED-gradient rounded-2xl shadow-2xl p-6 text-white relative overflow-hidden USTED-card">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3 mr-4">
                            <i class="fas fa-hand-holding-heart text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Make a Contribution</h3>
                            <p class="text-sm text-white text-opacity-80">Support USTED</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="text-3xl font-bold mb-1">GH₵{{ number_format($memberStats['total_donations'], 2) }}</div>
                        <div class="text-sm text-white text-opacity-80">Your total contributions</div>
                        <div class="text-xs text-white text-opacity-70 mt-1">GH₵{{ number_format($memberStats['donations_this_year'], 2) }} this year</div>
                    </div>
                    <a href="#donate-section" class="block w-full bg-white text-center py-3 rounded-lg font-bold hover:bg-opacity-90 transition-all" style="color: #9E1C60;">
                        <i class="fas fa-mobile-alt mr-2"></i>Pay via Mobile Money
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl shadow-lg p-6 USTED-card">
                    <div class="stat-icon rounded-lg p-3 w-fit mb-3">
                        <i class="fas fa-user-friends text-2xl" style="color: #F5AD18;"></i>
                    </div>
                    <div class="text-3xl font-bold mb-1" style="color: #F5AD18;">{{ $activeMentorships }}</div>
                    <h3 class="text-gray-600 font-medium text-sm">Active Mentorships</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $asMentor }} as mentor, {{ $asMentee }} as mentee</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 USTED-card">
                    <div class="stat-icon rounded-lg p-3 w-fit mb-3">
                        <i class="fas fa-users text-2xl" style="color: #9E1C60;"></i>
                    </div>
                    <div class="text-3xl font-bold mb-1" style="color: #9E1C60;">{{ $totalBatchMates ?? $batchMates->count() }}</div>
                    <h3 class="text-gray-600 font-medium text-sm">Batch Mates</h3>
                    <p class="text-xs text-gray-500 mt-1">Class of {{ $member->graduation_year }}</p>
                </div>
            </div>
        </div>

        <!-- Available Jobs Section -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-briefcase text-primary-600 mr-2"></i>Available Jobs
                    </h2>
                    <a href="{{ route('jobs.index') }}" class="text-primary-600 hover:text-primary-800 font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if(! $member->hasPaidDues())
                    <div class="py-8 text-center">
                        <i class="fas fa-lock mb-3 text-4xl" style="color:#9E1C60"></i>
                        <p class="font-semibold text-gray-800">Jobs are for members who are up to date with dues</p>
                        <a href="#donate-section" class="mt-3 inline-block rounded-lg px-5 py-2 text-sm font-semibold text-white" style="background:#9E1C60">Pay dues</a>
                    </div>
                @elseif($availableJobs->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($availableJobs as $job)
                            <div class="border border-gray-200 rounded-xl p-4 hover:border-primary-500 hover:shadow-md transition-all">
                                <h3 class="font-bold text-gray-900 mb-1">{{ $job->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">{{ $job->company }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs bg-primary-100 text-primary-800 px-3 py-1 rounded-full">{{ $job->job_type }}</span>
                                    <a href="{{ route('jobs.show', $job) }}" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-briefcase text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No jobs available at the moment</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Find Mentors Section -->
        <div class="mb-8">
            <div class="USTED-gradient rounded-2xl shadow-2xl p-8 text-white">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <h2 class="text-3xl font-bold mb-3">
                            <i class="fas fa-search mr-3"></i>Looking for a Mentor?
                        </h2>
                        <p class="text-white text-opacity-90 text-lg mb-4">
                            Connect with experienced alumni who can guide you in your career journey
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle mr-2" style="color: #F5AD18;"></i>
                                <span>Get career advice from industry experts</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle mr-2" style="color: #F5AD18;"></i>
                                <span>Expand your professional network</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle mr-2" style="color: #F5AD18;"></i>
                                <span>Learn from real-world experiences</span>
                            </li>
                        </ul>
                        <a href="{{ route('member.find-mentors') }}" class="inline-flex items-center px-8 py-4 bg-white rounded-xl hover:shadow-xl transition-all transform hover:scale-105 font-bold text-lg shadow-lg" style="color: #9E1C60;">
                            <i class="fas fa-users mr-3"></i>Browse Available Mentors
                        </a>
                    </div>
                    <div class="hidden lg:block ml-8">
                        <div class="text-9xl opacity-20">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- My Mentorship Connections -->
        <div class="mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-handshake text-secondary-600 mr-2"></i>My Mentorship Connections
                    </h2>
                </div>

                <!-- Pending Requests -->
                @if($pendingRequests->count() > 0)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>Pending Requests ({{ $pendingRequests->count() }})
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($pendingRequests as $request)
                                <div class="border-2 border-orange-200 bg-orange-50 rounded-xl p-4">
                                    @if($request->mentor_id == $member->id)
                                        <!-- Request from mentee -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                @if($request->mentee->photo_path)
                                                    <img src="{{ asset('storage/' . $request->mentee->photo_path) }}" class="w-12 h-12 rounded-full object-cover object-top">
                                                @else
                                                    <div class="w-12 h-12 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-bold">
                                                        {{ substr($request->mentee->first_name, 0, 1) }}{{ substr($request->mentee->last_name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-900">{{ $request->mentee->full_name }}</h4>
                                                    <p class="text-xs text-gray-600">Wants you as mentor</p>
                                                    <p class="text-xs text-gray-500">Class of {{ $request->mentee->graduation_year }}</p>
                                                </div>
                                            </div>
                                            <div class="flex flex-col gap-2">
                                                <form action="{{ route('member.mentorship.respond', $request) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="accept">
                                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs rounded-lg hover:bg-green-700 w-full">
                                                        <i class="fas fa-check mr-1"></i>Accept
                                                    </button>
                                                </form>
                                                <form action="{{ route('member.mentorship.respond', $request) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="decline">
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded-lg hover:bg-red-700 w-full">
                                                        <i class="fas fa-times mr-1"></i>Decline
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Request to mentor -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center space-x-3">
                                                @if($request->mentor->photo_path)
                                                    <img src="{{ asset('storage/' . $request->mentor->photo_path) }}" class="w-12 h-12 rounded-full object-cover object-top">
                                                @else
                                                    <div class="w-12 h-12 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white font-bold">
                                                        {{ substr($request->mentor->first_name, 0, 1) }}{{ substr($request->mentor->last_name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-gray-900">{{ $request->mentor->full_name }}</h4>
                                                    <p class="text-xs text-gray-600">Pending mentor request</p>
                                                    <p class="text-xs text-gray-500">Class of {{ $request->mentor->graduation_year }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs text-orange-600 font-medium">
                                                <i class="fas fa-hourglass-half mr-1"></i>Waiting
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- My Mentors -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-user-graduate text-primary-600 mr-2"></i>My Mentors ({{ $myMentors->count() }})
                        </h3>
                        @if($myMentors->count() > 0)
                            <div class="space-y-3">
                                @foreach($myMentors as $mentorship)
                                    <a href="{{ route('members.show', $mentorship->mentor) }}" class="flex items-center p-4 border-2 border-primary-200 bg-primary-50 rounded-xl hover:shadow-md transition-all">
                                        @if($mentorship->mentor->photo_path)
                                            <img src="{{ asset('storage/' . $mentorship->mentor->photo_path) }}" class="w-14 h-14 rounded-full object-cover object-top mr-4">
                                        @else
                                            <div class="w-14 h-14 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full flex items-center justify-center text-white text-lg font-bold mr-4">
                                                {{ substr($mentorship->mentor->first_name, 0, 1) }}{{ substr($mentorship->mentor->last_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900">{{ $mentorship->mentor->full_name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $mentorship->mentor->current_position ?? 'Alumni' }}</p>
                                            <p class="text-xs text-gray-500">Class of {{ $mentorship->mentor->graduation_year }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                                <i class="fas fa-check-circle mr-1"></i>Active
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 bg-gray-50 rounded-xl">
                                <i class="fas fa-user-graduate text-gray-300 text-4xl mb-3"></i>
                                <p class="text-gray-500 text-sm">No active mentors yet</p>
                            </div>
                        @endif
                    </div>

                    <!-- My Mentees -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fas fa-users text-secondary-600 mr-2"></i>My Mentees ({{ $myMentees->count() }})
                        </h3>
                        @if($myMentees->count() > 0)
                            <div class="space-y-3">
                                @foreach($myMentees as $mentorship)
                                    <a href="{{ route('members.show', $mentorship->mentee) }}" class="flex items-center p-4 border-2 border-secondary-200 bg-secondary-50 rounded-xl hover:shadow-md transition-all">
                                        @if($mentorship->mentee->photo_path)
                                            <img src="{{ asset('storage/' . $mentorship->mentee->photo_path) }}" class="w-14 h-14 rounded-full object-cover object-top mr-4">
                                        @else
                                            <div class="w-14 h-14 bg-gradient-to-br from-secondary-400 to-secondary-600 rounded-full flex items-center justify-center text-white text-lg font-bold mr-4">
                                                {{ substr($mentorship->mentee->first_name, 0, 1) }}{{ substr($mentorship->mentee->last_name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="flex-1">
                                            <h4 class="font-bold text-gray-900">{{ $mentorship->mentee->full_name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $mentorship->mentee->current_position ?? 'Student' }}</p>
                                            <p class="text-xs text-gray-500">Class of {{ $mentorship->mentee->graduation_year }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                                <i class="fas fa-check-circle mr-1"></i>Active
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl border-2 border-purple-200">
                                <i class="fas fa-user-tie text-purple-400 text-5xl mb-4"></i>
                                <p class="text-gray-900 font-semibold text-lg mb-1">No mentees yet</p>
                                @if(!$member->willing_to_mentor)
                                    <p class="text-gray-600 text-sm mb-4">Enable mentoring in your profile to help others</p>
                                    <form action="{{ route('member.enable-mentoring') }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105 font-semibold">
                                            <i class="fas fa-user-tie mr-2"></i>Become a Mentor
                                        </button>
                                    </form>
                                @else
                                    <p class="text-gray-600 text-sm">You're available as a mentor! Mentees can request your guidance.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Donation Section -->
        <div id="donate-section" class="mb-8">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="USTED-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl font-bold mb-2">
                                <i class="fas fa-hand-holding-heart mr-3"></i>Make a Contribution
                            </h2>
                            <p class="text-white text-opacity-90">Support USTED Alumni initiatives and development projects</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="text-5xl opacity-20">
                                <i class="fas fa-university"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Donation Form -->
                        <div>
                            <h3 class="text-xl font-bold mb-4" style="color: #9E1C60;">
                                <i class="fas fa-mobile-alt mr-2"></i>Mobile Money Payment
                            </h3>
                            
                            <form id="donationForm" class="space-y-4">
                                @csrf
                                <!-- Hidden fields for Paystack -->
                                <input type="hidden" name="is_member" value="yes">
                                <input type="hidden" name="member_id" value="{{ $member->id }}">
                                <input type="hidden" name="donation_type" value="other">
                                <input type="hidden" name="payment_method" value="mobile_money">
                                
                                <!-- Amount -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount (GH₵)</label>
                                    <div class="grid grid-cols-3 gap-2 mb-3">
                                        <button type="button" onclick="setAmount(50)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵50
                                        </button>
                                        <button type="button" onclick="setAmount(100)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵100
                                        </button>
                                        <button type="button" onclick="setAmount(200)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵200
                                        </button>
                                    </div>
                                    <input type="number" id="amount" name="amount" min="1" step="0.01" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                           style="focus:ring-color: #9E1C60;"
                                           placeholder="Enter custom amount">
                                </div>

                                <!-- Mobile Money Provider -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Money Provider</label>
                                    <select name="provider" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2" style="focus:ring-color: #9E1C60;">
                                        <option value="">Select Provider</option>
                                        <option value="mtn">MTN Mobile Money</option>
                                        <option value="vodafone">Vodafone Cash</option>
                                        <option value="airteltigo">AirtelTigo Money</option>
                                    </select>
                                </div>

                                <!-- Phone Number -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Money Number</label>
                                    <input type="tel" name="donor_phone" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2"
                                           style="focus:ring-color: #9E1C60;"
                                           placeholder="0XX XXX XXXX"
                                           value="{{ $member->phone }}">
                                </div>

                                <!-- Purpose -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Purpose (Optional)</label>
                                    <select name="purpose" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2" style="focus:ring-color: #9E1C60;">
                                        <option value="dues">Alumni Dues (pay now or in advance)</option>
                                        <option value="general">General Contribution</option>
                                        <option value="scholarship">Scholarship Fund</option>
                                        <option value="infrastructure">Infrastructure Development</option>
                                        <option value="events">Alumni Events</option>
                                        <option value="welfare">Welfare Support</option>
                                    </select>
                                </div>

                                <!-- Dues credit info (shown when Purpose = Alumni Dues) -->
                                @php $myOutstanding = $member->outstandingDues()->get(); @endphp
                                <div id="duesBox" class="hidden rounded-lg p-4 text-sm" style="background-color: rgba(158, 28, 96, 0.06); border: 1px solid rgba(158, 28, 96, 0.25);">
                                    <p class="font-semibold" style="color:#9E1C60"><i class="fas fa-wallet mr-1"></i>Your dues credit: GH₵<span id="duesCreditAmt">{{ number_format((float) $member->dues_credit, 2) }}</span></p>
                                    <p class="mt-1 text-gray-600">Pay any amount towards your dues. It is applied to your dues when they are billed, and anything left over carries forward to the next billing.</p>
                                    @foreach($myOutstanding as $inv)
                                        <p class="mt-2 text-gray-700">Billed: {{ $inv->period_label }} &middot; GH₵{{ number_format($inv->payable, 2) }} due
                                            <a href="{{ $inv->payUrl() }}" class="ml-1 font-semibold underline" style="color:#9E1C60">Pay this invoice</a></p>
                                    @endforeach
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" id="donateBtn" class="w-full USTED-gradient text-white font-bold py-4 px-6 rounded-lg hover:shadow-xl transform hover:scale-105 transition-all">
                                    <i class="fas fa-lock mr-2"></i>Proceed to Payment
                                </button>
                            </form>

                            <div class="mt-4 p-4 rounded-lg" style="background-color: rgba(245, 173, 24, 0.1);">
                                <p class="text-xs text-gray-600">
                                    <i class="fas fa-shield-alt mr-2" style="color: #9E1C60;"></i>
                                    Your payment is secure and encrypted. You'll receive a prompt on your phone to complete the transaction.
                                </p>
                            </div>
                        </div>

                        <!-- Contribution History & Impact -->
                        <div>
                            <h3 class="text-xl font-bold mb-4" style="color: #9E1C60;">
                                <i class="fas fa-history mr-2"></i>Your Contribution History
                            </h3>

                            <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-xl p-6 mb-6">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div>
                                        <div class="text-3xl font-bold" style="color: #9E1C60;">GH₵{{ number_format($memberStats['total_donations'], 2) }}</div>
                                        <div class="text-sm text-gray-600 mt-1">Lifetime Total</div>
                                    </div>
                                    <div>
                                        <div class="text-3xl font-bold" style="color: #F5AD18;">GH₵{{ number_format($memberStats['donations_this_year'], 2) }}</div>
                                        <div class="text-sm text-gray-600 mt-1">This Year</div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 max-h-64 overflow-y-auto">
                                @if($recentDonations->count() > 0)
                                    @foreach($recentDonations as $donation)
                                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200 hover:border-purple-300 transition-colors">
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900">GH₵{{ number_format($donation->amount, 2) }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ ucfirst(str_replace('_', ' ', $donation->donation_type)) }}
                                                    @if($donation->purpose)
                                                        • {{ $donation->purpose }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-xs text-gray-500">{{ $donation->donation_date->format('M d, Y') }}</div>
                                                <div class="text-xs">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i>Confirmed
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-sm text-gray-500 italic">
                                        <i class="fas fa-info-circle mr-2"></i>Your recent contributions will appear here
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 p-4 border-2 rounded-xl" style="border-color: #F5AD18;">
                                <h4 class="font-bold mb-2" style="color: #9E1C60;">
                                    <i class="fas fa-star mr-2"></i>Impact of Your Contributions
                                </h4>
                                <ul class="text-sm text-gray-600 space-y-2">
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Supporting student scholarships</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Funding alumni networking events</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Improving campus facilities</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Empowering mentorship programs</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function setAmount(value) {
                document.getElementById('amount').value = value;
            }

            // Handle donation form submission
            document.getElementById('donationForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const submitBtn = document.getElementById('donateBtn');
                const originalBtnText = submitBtn.innerHTML;
                
                // Validate amount
                const amount = document.getElementById('amount').value;
                if (!amount || amount < 1) {
                    alert('Please enter a valid amount');
                    return;
                }
                
                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                
                try {
                    const formData = new FormData(this);
                    if (formData.get('purpose') === 'dues') {
                        const networks = { mtn: 'MTN', vodafone: 'VOD', airteltigo: 'ATL' };
                        const r = await fetch('{{ route("member.dues.topup") }}', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json' },
                            body: JSON.stringify({ amount: formData.get('amount'), network: networks[formData.get('provider')], momo_number: formData.get('donor_phone') })
                        });
                        const d = await r.json();
                        if (!r.ok) {
                            alert(d.message || (d.errors ? Object.values(d.errors)[0][0] : 'Could not start the payment.'));
                            submitBtn.disabled = false; submitBtn.innerHTML = originalBtnText; return;
                        }
                        submitBtn.innerHTML = '<i class="fas fa-mobile-alt mr-2"></i>Approve the prompt on your phone...';
                        let tries = 0;
                        const poll = setInterval(async () => {
                            tries++;
                            const sr = await fetch('{{ url("member/dues/topup") }}/' + d.reference, { headers: { 'Accept': 'application/json' } });
                            const sd = await sr.json();
                            if (sd.state === 'completed') {
                                clearInterval(poll);
                                document.getElementById('duesCreditAmt').textContent = sd.credit;
                                alert('Payment received. Thank you!');
                                location.reload();
                            } else if (sd.state === 'failed' || tries > 40) {
                                clearInterval(poll);
                                alert(sd.state === 'failed' ? 'The payment was not completed.' : 'We have not received the payment yet. If you approved it, it will be credited shortly.');
                                submitBtn.disabled = false; submitBtn.innerHTML = originalBtnText;
                            }
                        }, 4000);
                        return;
                    }
                    const payload = {
                        amount: formData.get('amount'),
                        donation_type: formData.get('donation_type'),
                        is_member: formData.get('is_member'),
                        member_id: formData.get('member_id'),
                        donor_phone: formData.get('donor_phone'),
                        purpose: formData.get('purpose'),
                        payment_method: formData.get('payment_method'),
                        is_anonymous: false
                    };
                    
                    console.log('Sending donation request:', payload);
                    
                    // Send request to initialize payment
                    const response = await fetch('{{ route("donations.initialize") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    
                    console.log('Response status:', response.status);
                    const data = await response.json();
                    console.log('Response data:', data);
                    
                    if (data.status && data.authorization_url) {
                        // Redirect to Paystack payment page
                        console.log('Redirecting to:', data.authorization_url);
                        window.location.href = data.authorization_url;
                    } else {
                        throw new Error(data.message || 'Payment initialization failed');
                    }
                    
                } catch (error) {
                    console.error('Donation error:', error);
                    let errorMessage = 'Failed to process donation. Please try again.';
                    
                    if (error.message) {
                        errorMessage = error.message;
                    }
                    
                    alert('Error: ' + errorMessage);
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            });
        </script>
        <script>
            (function () {
                const sel = document.querySelector('#donationForm select[name="purpose"]');
                const box = document.getElementById('duesBox');
                if (!sel || !box) return;
                const toggle = () => box.classList.toggle('hidden', sel.value !== 'dues');
                sel.addEventListener('change', toggle);
                toggle();
            })();
        </script>

        <!-- Batch Mates & Mentors -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Batch Mates -->
            <div class="bg-white rounded-2xl shadow-lg p-6 USTED-card">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold" style="color: #9E1C60;">
                            <i class="fas fa-users mr-2"></i>Your Batch Mates
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-graduation-cap mr-1" style="color: #F5AD18;"></i>
                            {{ $totalBatchMates }} classmates from {{ $member->graduation_year }}
                        </p>
                    </div>
                    <a href="{{ route('members.index') }}" class="px-4 py-2 rounded-lg font-medium transition-all hover:shadow-lg" style="background-color: rgba(245, 173, 24, 0.1); color: #9E1C60;">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if($batchMates->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($batchMates as $mate)
                            <a href="{{ route('members.show', $mate) }}" class="border-2 border-gray-100 rounded-xl p-3 text-center hover:shadow-md transition-all block hover:border-secondary-400">
                                @if($mate->photo_path)
                                    <img src="{{ asset('storage/' . $mate->photo_path) }}" alt="{{ $mate->first_name }}" class="w-14 h-14 rounded-full mx-auto mb-2 object-cover object-top">
                                @else
                                    <div class="w-14 h-14 USTED-gradient rounded-full mx-auto mb-2 flex items-center justify-center text-white text-lg font-bold shadow-lg">
                                        {{ substr($mate->first_name, 0, 1) }}{{ substr($mate->last_name, 0, 1) }}
                                    </div>
                                @endif
                                <h3 class="font-bold text-gray-900 text-xs mb-1 truncate">{{ $mate->first_name }} {{ $mate->last_name }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $mate->current_position ?? 'Alumni' }}</p>
                            </a>
                        @endforeach
                    </div>
                    
                    @if($totalBatchMates > 12)
                        <div class="mt-4 text-center">
                            <a href="{{ route('members.index') }}" class="inline-block px-6 py-2 rounded-lg font-medium transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); color: white;">
                                <i class="fas fa-users mr-2"></i>See All {{ $totalBatchMates }} Batch Mates
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No batch mates found</p>
                    </div>
                @endif
            </div>

            <!-- Potential Mentors -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-user-tie text-primary-600 mr-2"></i>Potential Mentors
                    </h2>
                    <a href="{{ route('members.index') }}" class="text-primary-600 hover:text-primary-800 font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if($potentialMentors->count() > 0)
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($potentialMentors as $mentor)
                            <div class="border border-gray-200 rounded-xl p-4 text-center hover:border-primary-500 hover:shadow-md transition-all">
                                <a href="{{ route('members.show', $mentor) }}" class="block">
                                    @if($mentor->photo_path)
                                        <img src="{{ asset('storage/' . $mentor->photo_path) }}" alt="{{ $mentor->first_name }}" class="w-16 h-16 rounded-full mx-auto mb-3 object-cover object-top">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white text-xl font-bold">
                                            {{ substr($mentor->first_name, 0, 1) }}{{ substr($mentor->last_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <h3 class="font-bold text-gray-900 text-sm mb-1">{{ $mentor->first_name }} {{ $mentor->last_name }}</h3>
                                    <p class="text-xs text-gray-600 mb-2">Class of {{ $mentor->graduation_year }}</p>
                                    <p class="text-xs text-gray-500 mb-3">{{ $mentor->current_position ?? 'Alumni' }}</p>
                                </a>
                                <button onclick="openMentorshipRequestModal({{ $mentor->id }}, '{{ $mentor->full_name }}')" class="w-full px-3 py-2 bg-gradient-to-r from-primary-600 to-primary-800 text-white text-xs font-semibold rounded-lg hover:from-primary-700 hover:to-primary-900 transition-all">
                                    <i class="fas fa-user-plus mr-1"></i>Request Mentorship
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-user-tie text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No mentors available</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

<!-- Mentorship Request Modal -->
<div id="mentorshipRequestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-8 relative">
        <button onclick="closeMentorshipRequestModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <i class="fas fa-times text-2xl"></i>
        </button>
        
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-primary-600 to-primary-800 rounded-full mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-handshake text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Request Mentorship</h3>
            <p class="text-gray-600" id="mentorName"></p>
        </div>

        <form id="mentorshipRequestForm" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Why do you want this mentor?</label>
                <textarea name="message" rows="4" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Explain your goals and what you hope to learn..." required></textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Your Goals (Select at least one)</label>
                <div class="space-y-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="goals[]" value="Career Guidance" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-700">Career Guidance</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="goals[]" value="Skill Development" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-700">Skill Development</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="goals[]" value="Networking" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-700">Networking</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="goals[]" value="Industry Insights" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-700">Industry Insights</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="goals[]" value="Personal Development" class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                        <span class="ml-2 text-sm text-gray-700">Personal Development</span>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="closeMentorshipRequestModal()" class="flex-1 px-6 py-3 border-2 border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-800 text-white font-bold rounded-xl hover:from-primary-700 hover:to-primary-900 transition-all">
                    <i class="fas fa-paper-plane mr-2"></i>Send Request
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openMentorshipRequestModal(mentorId, mentorName) {
    document.getElementById('mentorName').textContent = 'Request mentorship from ' + mentorName;
    document.getElementById('mentorshipRequestForm').action = '/mentorship/request/' + mentorId;
    document.getElementById('mentorshipRequestModal').classList.remove('hidden');
}

function closeMentorshipRequestModal() {
    document.getElementById('mentorshipRequestModal').classList.add('hidden');
    document.getElementById('mentorshipRequestForm').reset();
}

// Close modal on outside click
document.getElementById('mentorshipRequestModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeMentorshipRequestModal();
    }
});
</script>

@endsection
