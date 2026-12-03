@extends('components.app-layout')

@section('title', 'Find a Mentor')
@section('subtitle', 'Connect with experienced alumni')

@section('content')
<style>
    .USTED-gradient {
        background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
    }
</style>

<div class="py-8">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-4 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>

        @if(!empty($duesLocked))
            <div class="rounded-2xl bg-white p-12 text-center shadow-lg">
                <i class="fas fa-lock mb-4 text-6xl" style="color:#9E1C60"></i>
                <h3 class="mb-2 text-2xl font-bold text-gray-900">Mentors are for members who are up to date with dues</h3>
                <p class="mx-auto mb-6 max-w-xl text-gray-600">Pay your alumni dues to unlock the mentor directory. You can also pay in advance, and it will be used for your next dues.</p>
                <a href="{{ route('member.dashboard') }}#donationForm" class="inline-flex items-center rounded-lg px-6 py-3 font-semibold text-white shadow-lg" style="background:#9E1C60"><i class="fas fa-credit-card mr-2"></i>Pay dues</a>
            </div>
        @else
        <!-- Search and Filter -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
            <form method="GET" action="{{ route('member.find-mentors') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, position, company..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Industry</label>
                    <select name="industry" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">All Industries</option>
                        <option value="Technology" {{ request('industry') == 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Finance" {{ request('industry') == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Healthcare" {{ request('industry') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                        <option value="Education" {{ request('industry') == 'Education' ? 'selected' : '' }}>Education</option>
                        <option value="Engineering" {{ request('industry') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                        <option value="Business" {{ request('industry') == 'Business' ? 'selected' : '' }}>Business</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                    <select name="year" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="">All Years</option>
                        @for($year = date('Y'); $year >= 1990; $year--)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-6 py-2 USTED-gradient text-white rounded-lg hover:opacity-90 transition-all font-semibold shadow-lg">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Available Mentors -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($mentors as $mentor)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all overflow-hidden">
                    <!-- Profile Header -->
                    <div class="USTED-gradient p-6 text-white">
                        <div class="flex items-center space-x-4">
                            @if($mentor->photo_path)
                                <img src="{{ asset('storage/' . $mentor->photo_path) }}" class="w-20 h-20 rounded-full border-4 border-white object-cover object-top">
                            @else
                                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-2xl font-bold border-4 border-white" style="color: #9E1C60;">
                                    {{ substr($mentor->first_name, 0, 1) }}{{ substr($mentor->last_name, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-bold text-xl">{{ $mentor->first_name }} {{ $mentor->last_name }}</h3>
                                <p class="text-white text-opacity-90 text-sm">Class of {{ $mentor->graduation_year }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Body -->
                    <div class="p-6">
                        <div class="space-y-3 mb-4">
                            @if($mentor->current_position)
                                <div class="flex items-start">
                                    <i class="fas fa-briefcase mt-1 mr-3" style="color: #9E1C60;"></i>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $mentor->current_position }}</p>
                                        @if($mentor->employer)
                                            <p class="text-sm text-gray-600">{{ $mentor->employer }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if($mentor->industry)
                                <div class="flex items-center">
                                    <i class="fas fa-industry mr-3" style="color: #9E1C60;"></i>
                                    <span class="text-gray-700">{{ $mentor->industry }}</span>
                                </div>
                            @endif

                            @if($mentor->academic_program_id && $mentor->academicProgram)
                                <div class="flex items-center">
                                    <i class="fas fa-graduation-cap mr-3" style="color: #9E1C60;"></i>
                                    <span class="text-gray-700 text-sm">{{ $mentor->academicProgram->name }}</span>
                                </div>
                            @endif

                            @if($mentor->city || $mentor->country)
                                <div class="flex items-center">
                                    <i class="fas fa-map-marker-alt mr-3" style="color: #9E1C60;"></i>
                                    <span class="text-gray-700">{{ $mentor->city }}{{ $mentor->city && $mentor->country ? ', ' : '' }}{{ $mentor->country }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Skills -->
                        @if($mentor->skills && count($mentor->skills) > 0)
                            <div class="mb-4">
                                <p class="text-sm font-semibold text-gray-700 mb-2">Skills:</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_slice($mentor->skills, 0, 3) as $skill)
                                        <span class="px-3 py-1 text-xs rounded-full" style="background-color: rgba(158, 28, 96, 0.1); color: #9E1C60;">{{ $skill }}</span>
                                    @endforeach
                                    @if(count($mentor->skills) > 3)
                                        <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">+{{ count($mentor->skills) - 3 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2">
                            <a href="{{ route('members.show', $mentor) }}" class="flex-1 text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-semibold">
                                <i class="fas fa-eye mr-2"></i>View Profile
                            </a>
                            <form action="{{ route('member.request-mentor', $mentor) }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 USTED-gradient text-white rounded-lg hover:opacity-90 transition-all font-semibold shadow-lg">
                                    <i class="fas fa-paper-plane mr-2"></i>Request
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                        <i class="fas fa-user-friends text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">No Mentors Found</h3>
                        <p class="text-gray-600 mb-6">Try adjusting your search filters or check back later</p>
                        <a href="{{ route('member.find-mentors') }}" class="inline-flex items-center px-6 py-3 USTED-gradient text-white rounded-lg hover:opacity-90 transition-all font-semibold shadow-lg">
                            <i class="fas fa-redo mr-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @endif

        <!-- Pagination -->
        @if($mentors->hasPages())
            <div class="mt-8">
                {{ $mentors->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
