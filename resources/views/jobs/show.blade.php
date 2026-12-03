@extends('components.app-layout')

@section('title', $job->title . ' at ' . $job->company)
@section('subtitle', 'Job Details - USTED Alumni Job Board')

@section('content')
<!-- Job Details with Glass Morphism -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 via-secondary-600/5 to-accent-600/5"></div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Back Navigation -->
            <div class="mb-8">
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center px-6 py-3 bg-white/80 backdrop-blur-sm text-gray-700 font-semibold rounded-2xl hover:bg-white transition-all duration-300 shadow-lg hover:shadow-xl">
                    <i class="fas fa-arrow-left mr-3"></i>Back to Job Board
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Main Job Content -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Job Flyer (if exists) -->
                    @if($job->job_flyer)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl overflow-hidden border border-white/50">
                            <img src="{{ asset('storage/' . $job->job_flyer) }}" alt="{{ $job->title }} Flyer" class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <!-- Job Header -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                        <div class="flex items-start justify-between mb-8">
                            <div class="flex items-center space-x-6">
                                @if($job->company_logo)
                                    <img src="{{ asset('storage/' . $job->company_logo) }}" alt="{{ $job->company }}" class="w-20 h-20 rounded-3xl object-cover shadow-xl">
                                @else
                                    <div class="w-20 h-20 bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl flex items-center justify-center shadow-xl">
                                        <i class="fas fa-building text-white text-2xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $job->title }}</h1>
                                    <p class="text-xl text-gray-600 font-semibold mb-2">{{ $job->company }}</p>
                                    <div class="flex items-center space-x-4 text-gray-500">
                                        <span class="flex items-center">
                                            <i class="fas fa-eye mr-2"></i>{{ $job->views_count }} views
                                        </span>
                                        <span class="flex items-center">
                                            <i class="fas fa-users mr-2"></i>{{ $job->applications_count }} applications
                                        </span>
                                        <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end space-y-2">
                                @if($job->is_featured)
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-secondary-100 text-secondary-800">
                                        <i class="fas fa-star mr-2"></i>Featured Job
                                    </span>
                                @endif
                                @if($job->application_deadline)
                                    <div class="text-sm text-right">
                                        @if($job->is_expired)
                                            <span class="text-red-600 font-bold">Application Expired</span>
                                        @else
                                            <span class="text-orange-600 font-bold">{{ $job->days_remaining }} days remaining</span>
                                        @endif
                                        <div class="text-gray-500">Deadline: {{ $job->application_deadline->format('M j, Y') }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Job Quick Info -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                            <div class="text-center p-4 bg-primary-50 rounded-2xl border border-primary-200">
                                <i class="fas fa-map-marker-alt text-primary-600 text-xl mb-2"></i>
                                <div class="font-semibold text-gray-900">{{ $job->location }}</div>
                                @if($job->is_remote)
                                    <div class="text-sm text-green-600 font-medium">Remote Available</div>
                                @endif
                            </div>
                            <div class="text-center p-4 bg-secondary-50 rounded-2xl border border-secondary-200">
                                <i class="fas fa-clock text-secondary-600 text-xl mb-2"></i>
                                <div class="font-semibold text-gray-900">{{ ucfirst(str_replace('-', ' ', $job->job_type)) }}</div>
                                <div class="text-sm text-gray-600">{{ ucfirst($job->employment_type) }}</div>
                            </div>
                            <div class="text-center p-4 bg-accent-50 rounded-2xl border border-accent-200">
                                <i class="fas fa-dollar-sign text-accent-600 text-xl mb-2"></i>
                                <div class="font-semibold text-gray-900">{{ $job->formatted_salary }}</div>
                                <div class="text-sm text-gray-600">Salary Range</div>
                            </div>
                            <div class="text-center p-4 bg-primary-50 rounded-2xl border border-primary-200">
                                <i class="fas fa-chart-line text-primary-600 text-xl mb-2"></i>
                                <div class="font-semibold text-gray-900">{{ ucfirst($job->experience_level) }}</div>
                                <div class="text-sm text-gray-600">Experience Level</div>
                            </div>
                        </div>

                        <!-- Skills Required -->
                        @if($job->skills_required && count($job->skills_required) > 0)
                            <div class="mb-8">
                                <h3 class="text-lg font-bold text-gray-900 mb-4">Required Skills</h3>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($job->skills_required as $skill)
                                        <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-primary-100 text-primary-800 border border-primary-200">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Job Description -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-10 border border-white/50">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-file-alt mr-3 text-primary-600"></i>Job Description
                        </h2>
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-10 border border-white/50">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-list-check mr-3 text-primary-600"></i>Requirements
                        </h2>
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            @if(is_array($job->requirements))
                                <ul class="space-y-3">
                                    @foreach($job->requirements as $requirement)
                                        <li class="flex items-start">
                                            <i class="fas fa-check-circle text-green-600 mt-1 mr-3"></i>
                                            <span>{{ $requirement }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                {!! nl2br(e($job->requirements)) !!}
                            @endif
                        </div>
                    </div>

                    <!-- Benefits -->
                    @if($job->benefits && count($job->benefits) > 0)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-10 border border-white/50">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-gift mr-3 text-secondary-600"></i>Benefits & Perks
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($job->benefits as $benefit)
                                    <div class="flex items-center p-4 bg-green-50 rounded-2xl border border-green-200">
                                        <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                        <span class="font-medium text-gray-900">{{ $benefit }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Posted By -->
                    @if($job->postedBy)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-10 border border-white/50">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-user-tie mr-3 text-primary-600"></i>Posted By
                            </h2>
                            <div class="flex items-center space-x-4">
                                @if($job->postedBy->photo_path)
                                    <img src="{{ asset('storage/' . $job->postedBy->photo_path) }}" alt="{{ $job->postedBy->full_name }}" class="w-16 h-16 rounded-2xl object-cover object-top shadow-lg">
                                @else
                                    <div class="w-16 h-16 bg-gradient-to-br from-primary-600 to-primary-800 rounded-2xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-user-graduate text-white text-xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $job->postedBy->full_name }}</h3>
                                    <p class="text-gray-600">{{ $job->postedBy->current_position ?? 'USTED Alumni' }}</p>
                                    @if($job->postedBy->graduation_year)
                                        <p class="text-sm text-gray-500">Class of {{ $job->postedBy->graduation_year }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    
                    <!-- Application Card -->
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50 sticky top-8">
                        @if($job->is_expired)
                            <div class="text-center p-6 bg-red-50 rounded-2xl border border-red-200 mb-6">
                                <i class="fas fa-clock text-red-600 text-3xl mb-4"></i>
                                <h3 class="text-lg font-bold text-red-800 mb-2">Application Closed</h3>
                                <p class="text-red-600">The application deadline for this job has passed.</p>
                            </div>
                        @else
                            <div class="text-center mb-6">
                                <div class="bg-gradient-to-br from-primary-50 to-secondary-50 rounded-2xl p-6 border-2 border-primary-200">
                                    <i class="fas fa-info-circle text-primary-600 text-3xl mb-4"></i>
                                    <h3 class="text-xl font-bold text-gray-900 mb-3">How to Apply</h3>
                                    <p class="text-gray-700 leading-relaxed">
                                        Please use the contact information provided below to submit your application directly to the employer. 
                                        Review the job flyer and requirements carefully before applying.
                                    </p>
                                </div>
                            </div>
                        @endif

                        <!-- Contact Information -->
                        <div class="space-y-4">
                            <h4 class="font-bold text-gray-900 text-lg mb-4 flex items-center">
                                <i class="fas fa-address-card mr-2 text-primary-600"></i>
                                Contact Information
                            </h4>
                            
                            @if($job->contact_email)
                                <a href="mailto:{{ $job->contact_email }}" class="flex items-center p-4 bg-primary-50 rounded-xl hover:bg-primary-100 transition-all group border border-primary-200">
                                    <div class="w-12 h-12 bg-primary-600 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-envelope text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-600 font-medium">Email</div>
                                        <div class="text-primary-700 font-semibold">{{ $job->contact_email }}</div>
                                    </div>
                                </a>
                            @endif
                            
                            @if($job->contact_phone)
                                <a href="tel:{{ $job->contact_phone }}" class="flex items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-all group border border-green-200">
                                    <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-phone text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-600 font-medium">Phone</div>
                                        <div class="text-green-700 font-semibold">{{ $job->contact_phone }}</div>
                                    </div>
                                </a>
                            @endif
                            
                            @if($job->application_url)
                                <a href="{{ $job->application_url }}" target="_blank" class="flex items-center p-4 bg-secondary-50 rounded-xl hover:bg-secondary-100 transition-all group border border-secondary-200">
                                    <div class="w-12 h-12 bg-secondary-600 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                                        <i class="fas fa-external-link-alt text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-xs text-gray-600 font-medium">Apply Online</div>
                                        <div class="text-secondary-700 font-semibold">External Application Portal</div>
                                    </div>
                                </a>
                            @endif
                        </div>

                        <!-- Share Job -->
                        <div class="pt-6 border-t border-gray-200">
                            <h4 class="font-bold text-gray-900 mb-4">Share this Job</h4>
                            <div class="flex space-x-3">
                                <a href="https://twitter.com/intent/tweet?text={{ urlencode($job->title . ' at ' . $job->company) }}&url={{ urlencode(request()->url()) }}" 
                                   target="_blank" class="flex-1 px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition-colors text-center">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                                   target="_blank" class="flex-1 px-4 py-2 bg-blue-700 text-white rounded-xl hover:bg-blue-800 transition-colors text-center">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <button onclick="copyJobLink()" class="flex-1 px-4 py-2 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition-colors">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Related Jobs -->
                    @if($relatedJobs->count() > 0)
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-lightbulb mr-3 text-secondary-500"></i>Related Jobs
                            </h3>
                            <div class="space-y-4">
                                @foreach($relatedJobs as $relatedJob)
                                    <div class="p-4 bg-gray-50 rounded-2xl hover:bg-gray-100 transition-colors">
                                        <h4 class="font-semibold text-gray-900 mb-1">
                                            <a href="{{ route('jobs.show', $relatedJob) }}" class="hover:text-primary-600 transition-colors">
                                                {{ $relatedJob->title }}
                                            </a>
                                        </h4>
                                        <p class="text-gray-600 text-sm mb-2">{{ $relatedJob->company }}</p>
                                        <div class="flex items-center justify-between text-xs text-gray-500">
                                            <span>{{ $relatedJob->location }}</span>
                                            <span>{{ $relatedJob->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->guard('web')->check() && auth()->guard('web')->user()->role === 'admin')
<div class="max-w-3xl mx-auto px-4 mb-8">
    <form method="POST" action="{{ route('jobs.broadcast', $job) }}" class="rounded-2xl border border-green-200 bg-green-50 p-4" onsubmit="return confirm('Send this job opportunity to all active alumni?')">
        @csrf
        <p class="mb-2 font-semibold text-gray-800"><i class="fas fa-paper-plane mr-2"></i>Send this opportunity to alumni</p>
        <div class="flex flex-wrap items-center gap-4 text-sm">
            <label class="flex items-center gap-2"><input type="checkbox" name="email" value="1" checked> Email</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="sms" value="1" checked> SMS</label>
            <button class="rounded-lg bg-green-600 px-4 py-2 font-semibold text-white hover:bg-green-700">Send</button>
        </div>
    </form>
</div>
@endif

<!-- Application Modal -->
@auth
<div id="applicationModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-bold text-gray-900">Apply for {{ $job->title }}</h2>
                <button type="button" onclick="closeApplicationModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <div class="space-y-6">
                <!-- Cover Letter -->
                <div>
                    <label for="cover_letter" class="block text-sm font-bold text-gray-700 mb-3">Cover Letter *</label>
                    <textarea name="cover_letter" id="cover_letter" rows="8" required
                              class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300 resize-none"
                              placeholder="Tell us why you're the perfect fit for this role..."></textarea>
                </div>

                <!-- Resume Upload -->
                <div>
                    <label for="resume" class="block text-sm font-bold text-gray-700 mb-3">Resume/CV *</label>
                    <div class="relative">
                        <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" required
                               class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 transition-all duration-300">
                        <p class="text-sm text-gray-500 mt-2">Accepted formats: PDF, DOC, DOCX (Max: 5MB)</p>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex space-x-4 pt-6">
                    <button type="button" onclick="closeApplicationModal()" 
                            class="flex-1 px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-2xl hover:bg-gray-200 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-2xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Application
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endauth

<script>
function openApplicationModal() {
    document.getElementById('applicationModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeApplicationModal() {
    document.getElementById('applicationModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function copyJobLink() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        // You could show a toast notification here
        alert('Job link copied to clipboard!');
    });
}

// Close modal when clicking outside
document.getElementById('applicationModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeApplicationModal();
    }
});
</script>
@endsection
