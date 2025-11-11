@extends('components.app-layout')

@section('title', 'Find Alumni Mentors')
@section('subtitle', 'Connect with experienced AAMUSTED alumni ready to guide your career')

@section('content')
<!-- Alumni Mentors Directory with Glass Morphism -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 via-secondary-600/5 to-accent-600/5"></div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Mentors Directory Header -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-700 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                        <i class="fas fa-users text-white text-3xl"></i>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-800 bg-clip-text text-transparent mb-4">
                        Find Your Mentor
                    </h1>
                    <p class="text-gray-600 text-xl max-w-3xl mx-auto leading-relaxed">
                        Browse our directory of experienced AAMUSTED alumni who are ready to share their knowledge and guide you on your career journey.
                    </p>
                </div>

                <!-- Search and Filters -->
                <form method="GET" action="{{ route('mentorship.mentors') }}" class="space-y-6">
                    <!-- Main Search -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 text-xl"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="block w-full pl-16 pr-6 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl text-lg" 
                               placeholder="Search mentors by name, position, or company...">
                    </div>

                    <!-- Filter Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <!-- Department Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Department</label>
                            <select name="department" class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold">
                                <option value="">All Departments</option>
                                <option value="Computer Science" {{ request('department') == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Engineering" {{ request('department') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                <option value="Business" {{ request('department') == 'Business' ? 'selected' : '' }}>Business</option>
                                <option value="Medicine" {{ request('department') == 'Medicine' ? 'selected' : '' }}>Medicine</option>
                                <option value="Education" {{ request('department') == 'Education' ? 'selected' : '' }}>Education</option>
                            </select>
                        </div>

                        <!-- Industry Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Industry</label>
                            <input type="text" name="industry" value="{{ request('industry') }}" 
                                   class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold" 
                                   placeholder="e.g., Technology, Finance">
                        </div>

                        <!-- Graduation Year From -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Grad Year From</label>
                            <input type="number" name="graduation_year_from" value="{{ request('graduation_year_from') }}" 
                                   class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold" 
                                   placeholder="2000" min="1950" max="{{ date('Y') }}">
                        </div>

                        <!-- Graduation Year To -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Grad Year To</label>
                            <input type="number" name="graduation_year_to" value="{{ request('graduation_year_to') }}" 
                                   class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold" 
                                   placeholder="2020" min="1950" max="{{ date('Y') }}">
                        </div>

                        <!-- Filter Actions -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-700 text-white font-bold rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                            <a href="{{ route('mentorship.mentors') }}" class="px-4 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Mentors Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @forelse($mentors as $mentor)
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <!-- Mentor Header -->
                        <div class="relative">
                            <!-- Cover Background -->
                            <div class="h-24 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                            
                            <!-- Profile Photo -->
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2">
                                @if($mentor->photo_path)
                                    <img src="{{ asset('storage/' . $mentor->photo_path) }}" alt="{{ $mentor->full_name }}" class="w-16 h-16 rounded-2xl object-cover shadow-xl border-4 border-white">
                                @else
                                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-xl border-4 border-white">
                                        <i class="fas fa-user-tie text-white text-xl"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Mentor Info -->
                        <div class="pt-12 pb-8 px-6">
                            <div class="text-center mb-6">
                                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $mentor->full_name }}</h3>
                                <p class="text-gray-600 font-semibold mb-1">{{ $mentor->current_position ?? 'Alumni' }}</p>
                                @if($mentor->employer)
                                    <p class="text-sm text-gray-500 mb-2">{{ $mentor->employer }}</p>
                                @endif
                                @if($mentor->graduation_year)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800">
                                        Class of {{ $mentor->graduation_year }}
                                    </span>
                                @endif
                            </div>

                            <!-- Academic Info -->
                            <div class="space-y-3 mb-6">
                                @if($mentor->department)
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-graduation-cap mr-3 text-indigo-500 w-4"></i>
                                        <span class="text-sm font-medium">{{ $mentor->department }}</span>
                                    </div>
                                @endif
                                
                                @if($mentor->industry)
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-industry mr-3 text-purple-500 w-4"></i>
                                        <span class="text-sm font-medium">{{ $mentor->industry }}</span>
                                    </div>
                                @endif
                                
                                @if($mentor->location)
                                    <div class="flex items-center text-gray-600">
                                        <i class="fas fa-map-marker-alt mr-3 text-pink-500 w-4"></i>
                                        <span class="text-sm font-medium">{{ $mentor->location }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Skills/Expertise -->
                            @if($mentor->skills && count($mentor->skills) > 0)
                                <div class="mb-6">
                                    <p class="text-sm font-bold text-gray-700 mb-3">Expertise</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach(array_slice($mentor->skills, 0, 3) as $skill)
                                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-gradient-to-r from-indigo-100 to-purple-100 text-indigo-700">
                                                {{ $skill }}
                                            </span>
                                        @endforeach
                                        @if(count($mentor->skills) > 3)
                                            <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-600">
                                                +{{ count($mentor->skills) - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Mentorship Stats -->
                            <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200">
                                <div class="text-center">
                                    <div class="text-lg font-bold text-indigo-600">{{ $mentor->mentorships_as_mentor_count ?? 0 }}</div>
                                    <div class="text-xs text-gray-600">Mentees</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-lg font-bold text-purple-600">{{ $mentor->years_experience ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-600">Years Exp.</div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="space-y-3">
                                <a href="{{ route('members.show', $mentor) }}" class="block w-full px-4 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-2xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl text-center">
                                    View Profile
                                </a>
                                
                                @auth
                                    @if(auth()->user()->seeking_mentorship)
                                        <button onclick="openMentorshipRequestModal({{ $mentor->id }})" class="w-full px-4 py-3 bg-white border-2 border-indigo-300 text-indigo-600 font-bold rounded-2xl hover:bg-indigo-50 transition-all duration-300">
                                            <i class="fas fa-handshake mr-2"></i>Request Mentorship
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="block w-full px-4 py-3 bg-white border-2 border-indigo-300 text-indigo-600 font-bold rounded-2xl hover:bg-indigo-50 transition-all duration-300 text-center">
                                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Connect
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-16 text-center border border-white/50">
                            <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-users text-gray-400 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Mentors Found</h3>
                            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                                We couldn't find any mentors matching your criteria. Try adjusting your filters or check back later.
                            </p>
                            <a href="{{ route('mentorship.mentors') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-2xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-refresh mr-3"></i>View All Mentors
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($mentors->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg p-4">
                        {{ $mentors->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Mentorship Request Modal -->
@auth
@if(auth()->user()->seeking_mentorship)
<div id="mentorshipRequestModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <form id="mentorshipRequestForm" method="POST" class="p-8">
            @csrf
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Request Mentorship</h2>
                <button type="button" onclick="closeMentorshipRequestModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <div class="space-y-6">
                <!-- Goals -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-3">What are your mentorship goals? *</label>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="goals[]" value="Career Guidance" class="mr-3 text-indigo-600 focus:ring-indigo-500 rounded">
                            <span class="text-gray-700">Career Guidance & Planning</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="goals[]" value="Skill Development" class="mr-3 text-indigo-600 focus:ring-indigo-500 rounded">
                            <span class="text-gray-700">Skill Development</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="goals[]" value="Industry Insights" class="mr-3 text-indigo-600 focus:ring-indigo-500 rounded">
                            <span class="text-gray-700">Industry Insights</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="goals[]" value="Networking" class="mr-3 text-indigo-600 focus:ring-indigo-500 rounded">
                            <span class="text-gray-700">Professional Networking</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="goals[]" value="Leadership Development" class="mr-3 text-indigo-600 focus:ring-indigo-500 rounded">
                            <span class="text-gray-700">Leadership Development</span>
                        </label>
                    </div>
                </div>

                <!-- Personal Message -->
                <div>
                    <label for="message" class="block text-sm font-bold text-gray-700 mb-3">Personal Message (Optional)</label>
                    <textarea name="message" id="message" rows="6"
                              class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all duration-300 resize-none"
                              placeholder="Tell the mentor about yourself, your background, and why you'd like their guidance..."></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex space-x-4 pt-6">
                    <button type="button" onclick="closeMentorshipRequestModal()" 
                            class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-2xl hover:bg-gray-200 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-2xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-handshake mr-2"></i>Send Request
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endauth

<script>
let selectedMentorId = null;

function openMentorshipRequestModal(mentorId) {
    selectedMentorId = mentorId;
    document.getElementById('mentorshipRequestModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeMentorshipRequestModal() {
    document.getElementById('mentorshipRequestModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    selectedMentorId = null;
}

// Handle form submission
document.getElementById('mentorshipRequestForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!selectedMentorId) return;
    
    // Update form action
    this.action = `/mentorship/request/${selectedMentorId}`;
    
    // Submit the form
    this.submit();
});

// Close modal when clicking outside
document.getElementById('mentorshipRequestModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeMentorshipRequestModal();
    }
});
</script>
@endsection
