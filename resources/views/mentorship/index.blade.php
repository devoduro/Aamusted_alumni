@extends('components.app-layout')

@section('title', 'Alumni Mentorship')
@section('subtitle', 'Connect, learn, and grow with the USTED alumni community')

@section('content')
<!-- Alumni Mentorship Platform with Glass Morphism -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 via-secondary-600/5 to-accent-600/5"></div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Mentorship Header -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                        <i class="fas fa-hands-helping text-white text-3xl"></i>
                    </div>
                    <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Alumni Mentorship Platform
                    </h1>
                    <p class="text-gray-600 text-xl max-w-3xl mx-auto leading-relaxed">
                        Connect with experienced alumni mentors or share your expertise with fellow graduates. Build meaningful relationships that drive career growth and personal development.
                    </p>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="{{ route('mentorship.mentors') }}" class="group p-6 bg-gradient-to-br from-primary-50 to-primary-100 rounded-2xl border-2 border-primary-200 hover:border-primary-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-primary-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-search text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Find a Mentor</h3>
                        <p class="text-gray-600">Browse experienced alumni ready to guide your career journey</p>
                    </a>
                    
                    <a href="{{ route('members.edit', auth()->user()) }}" class="group p-6 bg-gradient-to-br from-secondary-50 to-secondary-100 rounded-2xl border-2 border-secondary-200 hover:border-secondary-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-secondary-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-tie text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Become a Mentor</h3>
                        <p class="text-gray-600">Share your expertise and help fellow alumni succeed</p>
                    </a>
                    
                    <a href="{{ route('mentorship.statistics') }}" class="group p-6 bg-gradient-to-br from-accent-50 to-accent-100 rounded-2xl border-2 border-accent-200 hover:border-accent-400 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="w-12 h-12 bg-accent-500 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-line text-white text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">View Statistics</h3>
                        <p class="text-gray-600">Explore mentorship trends and success stories</p>
                    </a>
                </div>
            </div>

            <!-- My Mentorships Dashboard -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- As Mentee -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <i class="fas fa-graduation-cap mr-3 text-primary-600"></i>My Mentors
                            </h2>
                            <p class="text-gray-600 mt-1">Mentorships where you are the mentee</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-primary-100 text-primary-800">
                            {{ $asMentee->count() }} Active
                        </span>
                    </div>

                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @forelse($asMentee as $mentorship)
                            <div class="p-6 bg-gradient-to-r from-primary-50 to-primary-100 rounded-2xl border border-primary-200 hover:shadow-lg transition-all duration-300">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-4">
                                        @if($mentorship->mentor->photo_path)
                                            <img src="{{ asset('storage/' . $mentorship->mentor->photo_path) }}" alt="{{ $mentorship->mentor->full_name }}" class="w-12 h-12 rounded-xl object-cover object-top shadow-lg">
                                        @else
                                            <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-lg">
                                                <i class="fas fa-user-tie text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $mentorship->mentor->full_name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $mentorship->mentor->current_position ?? 'Alumni Mentor' }}</p>
                                            @if($mentorship->mentor->graduation_year)
                                                <p class="text-xs text-gray-500">Class of {{ $mentorship->mentor->graduation_year }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold 
                                            @if($mentorship->status === 'active') bg-accent-100 text-accent-800
                                            @elseif($mentorship->status === 'pending') bg-secondary-100 text-secondary-800
                                            @elseif($mentorship->status === 'completed') bg-primary-100 text-primary-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($mentorship->status) }}
                                        </span>
                                        @if($mentorship->start_date)
                                            <p class="text-xs text-gray-500 mt-1">{{ $mentorship->getDurationInMonths() }} months</p>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($mentorship->hasGoals())
                                    <div class="mt-4 pt-4 border-t border-primary-200">
                                        <p class="text-sm font-medium text-gray-700 mb-2">Goals:</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach(array_slice($mentorship->getGoalsArray(), 0, 2) as $goal)
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-medium bg-primary-100 text-primary-700">
                                                    {{ $goal }}
                                                </span>
                                            @endforeach
                                            @if(count($mentorship->getGoalsArray()) > 2)
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-600">
                                                    +{{ count($mentorship->getGoalsArray()) - 2 }} more
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4 flex space-x-3">
                                    <a href="{{ route('mentorship.show', $mentorship) }}" class="flex-1 px-4 py-2 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition-colors text-center">
                                        View Details
                                    </a>
                                    @if($mentorship->status === 'active')
                                        <button onclick="openFeedbackModal({{ $mentorship->id }}, 'mentee')" class="px-4 py-2 bg-accent-600 text-white text-sm font-semibold rounded-xl hover:bg-accent-700 transition-colors">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-200 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-graduation-cap text-3xl text-primary-600"></i>
                                </div>
                                <p class="text-gray-900 font-semibold text-lg">No mentors yet</p>
                                <p class="text-gray-500 mt-2">Find experienced alumni to guide your career</p>
                                <a href="{{ route('mentorship.mentors') }}" class="inline-flex items-center mt-4 px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors font-semibold">
                                    <i class="fas fa-search mr-2"></i>Find a Mentor
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- As Mentor -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <i class="fas fa-user-tie mr-3 text-secondary-600"></i>My Mentees
                            </h2>
                            <p class="text-gray-600 mt-1">Alumni you are mentoring</p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-secondary-100 text-secondary-800">
                            {{ $asMentor->count() }} Active
                        </span>
                    </div>

                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @forelse($asMentor as $mentorship)
                            <div class="p-6 bg-gradient-to-r from-secondary-50 to-secondary-100 rounded-2xl border border-secondary-200 hover:shadow-lg transition-all duration-300">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-4">
                                        @if($mentorship->mentee->photo_path)
                                            <img src="{{ asset('storage/' . $mentorship->mentee->photo_path) }}" alt="{{ $mentorship->mentee->full_name }}" class="w-12 h-12 rounded-xl object-cover object-top shadow-lg">
                                        @else
                                            <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg">
                                                <i class="fas fa-user-graduate text-white"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $mentorship->mentee->full_name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $mentorship->mentee->current_position ?? 'Alumni' }}</p>
                                            @if($mentorship->mentee->graduation_year)
                                                <p class="text-xs text-gray-500">Class of {{ $mentorship->mentee->graduation_year }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold 
                                            @if($mentorship->status === 'active') bg-green-100 text-green-800
                                            @elseif($mentorship->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($mentorship->status === 'completed') bg-blue-100 text-blue-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($mentorship->status) }}
                                        </span>
                                        @if($mentorship->start_date)
                                            <p class="text-xs text-gray-500 mt-1">{{ $mentorship->getDurationInMonths() }} months</p>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($mentorship->hasGoals())
                                    <div class="mt-4 pt-4 border-t border-purple-200">
                                        <p class="text-sm font-medium text-gray-700 mb-2">Mentee Goals:</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach(array_slice($mentorship->getGoalsArray(), 0, 2) as $goal)
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-700">
                                                    {{ $goal }}
                                                </span>
                                            @endforeach
                                            @if(count($mentorship->getGoalsArray()) > 2)
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-medium bg-gray-100 text-gray-600">
                                                    +{{ count($mentorship->getGoalsArray()) - 2 }} more
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4 flex space-x-3">
                                    <a href="{{ route('mentorship.show', $mentorship) }}" class="flex-1 px-4 py-2 bg-purple-600 text-white text-sm font-semibold rounded-xl hover:bg-purple-700 transition-colors text-center">
                                        View Details
                                    </a>
                                    @if($mentorship->status === 'pending')
                                        <button onclick="openResponseModal({{ $mentorship->id }})" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition-colors">
                                            <i class="fas fa-reply"></i>
                                        </button>
                                    @elseif($mentorship->status === 'active')
                                        <button onclick="openFeedbackModal({{ $mentorship->id }}, 'mentor')" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition-colors">
                                            <i class="fas fa-star"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-gradient-to-br from-purple-100 to-pink-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-user-tie text-3xl text-purple-600"></i>
                                </div>
                                <p class="text-gray-900 font-semibold text-lg">No mentees yet</p>
                                <p class="text-gray-500 mt-2">Enable mentoring in your profile to help others</p>
                                <a href="{{ route('members.edit', auth()->user()) }}" class="inline-flex items-center mt-4 px-6 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors font-semibold">
                                    <i class="fas fa-user-tie mr-2"></i>Become a Mentor
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Potential Matches -->
            @if(auth()->user()->seeking_mentorship && $potentialMentors->count() > 0)
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <i class="fas fa-lightbulb mr-3 text-yellow-500"></i>Recommended Mentors
                            </h2>
                            <p class="text-gray-600 mt-1">Alumni who match your interests and goals</p>
                        </div>
                        <a href="{{ route('mentorship.mentors') }}" class="text-blue-600 hover:text-blue-700 font-semibold">
                            View All →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($potentialMentors as $mentor)
                            <div class="p-6 bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl border border-yellow-200 hover:shadow-lg transition-all duration-300">
                                <div class="text-center">
                                    @if($mentor->photo_path)
                                        <img src="{{ asset('storage/' . $mentor->photo_path) }}" alt="{{ $mentor->full_name }}" class="w-16 h-16 rounded-2xl object-cover object-top shadow-lg mx-auto mb-4">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg mx-auto mb-4">
                                            <i class="fas fa-user-tie text-white text-xl"></i>
                                        </div>
                                    @endif
                                    <h3 class="font-bold text-gray-900 mb-1">{{ $mentor->full_name }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">{{ $mentor->current_position ?? 'Alumni' }}</p>
                                    @if($mentor->graduation_year)
                                        <p class="text-xs text-gray-500 mb-4">Class of {{ $mentor->graduation_year }}</p>
                                    @endif
                                    <a href="{{ route('members.show', $mentor) }}" class="block w-full px-4 py-2 bg-yellow-600 text-white text-sm font-semibold rounded-xl hover:bg-yellow-700 transition-colors">
                                        View Profile
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(auth()->user()->willing_to_mentor && $potentialMentees->count() > 0)
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <i class="fas fa-seedling mr-3 text-green-500"></i>Alumni Seeking Mentorship
                            </h2>
                            <p class="text-gray-600 mt-1">Connect with alumni who could benefit from your expertise</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($potentialMentees as $mentee)
                            <div class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl border border-green-200 hover:shadow-lg transition-all duration-300">
                                <div class="text-center">
                                    @if($mentee->photo_path)
                                        <img src="{{ asset('storage/' . $mentee->photo_path) }}" alt="{{ $mentee->full_name }}" class="w-16 h-16 rounded-2xl object-cover object-top shadow-lg mx-auto mb-4">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg mx-auto mb-4">
                                            <i class="fas fa-user-graduate text-white text-xl"></i>
                                        </div>
                                    @endif
                                    <h3 class="font-bold text-gray-900 mb-1">{{ $mentee->full_name }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">{{ $mentee->current_position ?? 'Alumni' }}</p>
                                    @if($mentee->graduation_year)
                                        <p class="text-xs text-gray-500 mb-4">Class of {{ $mentee->graduation_year }}</p>
                                    @endif
                                    <a href="{{ route('members.show', $mentee) }}" class="block w-full px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-xl hover:bg-green-700 transition-colors">
                                        View Profile
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modals would go here for feedback and responses -->
@endsection
