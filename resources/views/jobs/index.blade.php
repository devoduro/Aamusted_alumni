@extends('components.app-layout')

@section('title', 'Alumni Job Board')
@section('subtitle', 'Discover career opportunities within the AAMUSTED alumni network')

@section('content')
<!-- Alumni Job Board with Glass Morphism -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 via-secondary-600/5 to-accent-600/5"></div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            
            <!-- Job Board Header -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary-600 to-primary-800 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                        <i class="fas fa-briefcase text-white text-3xl"></i>
                    </div>
                    <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Alumni Job Board
                    </h1>
                    <p class="text-gray-600 text-xl max-w-3xl mx-auto leading-relaxed">
                        Connect with career opportunities shared by fellow AAMUSTED alumni. Find your next role or help others advance their careers.
                    </p>
                </div>

                <!-- Job Statistics -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="text-center p-6 bg-primary-50 rounded-2xl border border-primary-200">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-briefcase text-primary-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-primary-600">{{ number_format($stats['total_jobs']) }}</div>
                        <div class="text-sm text-gray-600 font-medium">Total Jobs</div>
                    </div>
                    <div class="text-center p-6 bg-secondary-50 rounded-2xl border border-secondary-200">
                        <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-star text-secondary-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-secondary-600">{{ number_format($stats['featured_jobs']) }}</div>
                        <div class="text-sm text-gray-600 font-medium">Featured</div>
                    </div>
                    <div class="text-center p-6 bg-accent-50 rounded-2xl border border-accent-200">
                        <div class="w-12 h-12 bg-accent-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-home text-accent-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-accent-600">{{ number_format($stats['remote_jobs']) }}</div>
                        <div class="text-sm text-gray-600 font-medium">Remote</div>
                    </div>
                    <div class="text-center p-6 bg-primary-50 rounded-2xl border border-primary-200">
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-building text-primary-600 text-xl"></i>
                        </div>
                        <div class="text-2xl font-bold text-primary-600">{{ number_format($stats['companies']) }}</div>
                        <div class="text-sm text-gray-600 font-medium">Companies</div>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <form method="GET" action="{{ route('jobs.index') }}" class="space-y-6">
                    <!-- Main Search -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 text-xl"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="block w-full pl-16 pr-6 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl text-lg" 
                               placeholder="Search jobs, companies, or keywords...">
                    </div>

                    <!-- Filter Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <!-- Job Type Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Job Type</label>
                            <select name="job_type" class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold">
                                <option value="">All Types</option>
                                <option value="full-time" {{ request('job_type') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part-time" {{ request('job_type') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                                <option value="contract" {{ request('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ request('job_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                <option value="internship" {{ request('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                            </select>
                        </div>

                        <!-- Industry Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Industry</label>
                            <select name="industry" class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold">
                                <option value="">All Industries</option>
                                @foreach($industries as $industry)
                                    <option value="{{ $industry }}" {{ request('industry') == $industry ? 'selected' : '' }}>
                                        {{ $industry }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Experience Level -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Experience</label>
                            <select name="experience_level" class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold">
                                <option value="">All Levels</option>
                                <option value="entry" {{ request('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                <option value="mid" {{ request('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                <option value="senior" {{ request('experience_level') == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                <option value="executive" {{ request('experience_level') == 'executive' ? 'selected' : '' }}>Executive</option>
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Location</label>
                            <input type="text" name="location" value="{{ request('location') }}" 
                                   class="block w-full px-4 py-3 bg-white border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 font-semibold" 
                                   placeholder="City or Country">
                        </div>

                        <!-- Filter Actions -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-800 text-white font-bold rounded-xl hover:from-primary-700 hover:to-primary-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                                <i class="fas fa-search mr-2"></i>Search
                            </button>
                            <a href="{{ route('jobs.index') }}" class="px-4 py-3 bg-gray-100 text-gray-700 font-bold rounded-xl hover:bg-gray-200 transition-colors">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Remote Jobs Toggle -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remote" value="1" {{ request('remote') ? 'checked' : '' }} 
                                   class="mr-3 text-primary-600 focus:ring-primary-500 rounded w-5 h-5">
                            <span class="text-gray-900 font-semibold">Remote jobs only</span>
                        </label>
                        
                        @auth('web')
                            @if(auth()->guard('web')->user()->isAdmin())
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-bold rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        <i class="fas fa-plus mr-2"></i>Post a Job
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>
                </form>
            </div>

            <!-- Jobs Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                @forelse($jobs as $job)
                    <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <!-- Job Flyer (if exists) -->
                        @if($job->job_flyer)
                            <div class="w-full">
                                <img src="{{ asset('storage/' . $job->job_flyer) }}" alt="{{ $job->title }} Flyer" class="w-full h-64 object-cover">
                            </div>
                        @endif

                        <!-- Job Content -->
                        <div class="p-8">
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex items-center space-x-4">
                                    @if($job->company_logo)
                                        <img src="{{ asset('storage/' . $job->company_logo) }}" alt="{{ $job->company }}" class="w-16 h-16 rounded-2xl object-cover shadow-lg">
                                    @else
                                        <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-building text-white text-xl"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $job->title }}</h3>
                                        <p class="text-gray-600 font-semibold">{{ $job->company }}</p>
                                    </div>
                                </div>
                                @if($job->is_featured)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-secondary-100 text-secondary-800">
                                        <i class="fas fa-star mr-1"></i>Featured
                                    </span>
                                @endif
                            </div>

                            <!-- Job Details -->
                            <div class="space-y-4 mb-6">
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-3 text-primary-500"></i>
                                    <span class="font-medium">{{ $job->location }}</span>
                                    @if($job->is_remote)
                                        <span class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-accent-100 text-accent-800">
                                            Remote
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-clock mr-3 text-secondary-500"></i>
                                    <span class="font-medium">{{ ucfirst(str_replace('-', ' ', $job->job_type)) }}</span>
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-dollar-sign mr-3 text-accent-500"></i>
                                    <span class="font-medium">{{ $job->formatted_salary }}</span>
                                </div>
                                
                                <div class="flex items-center text-gray-600">
                                    <i class="fas fa-industry mr-3 text-secondary-500"></i>
                                    <span class="font-medium">{{ $job->industry }}</span>
                                </div>
                            </div>

                            <!-- Job Description Excerpt -->
                            <p class="text-gray-700 mb-6 leading-relaxed">{{ $job->excerpt }}</p>

                            <!-- Skills Tags -->
                            @if($job->skills_required && count($job->skills_required) > 0)
                                <div class="flex flex-wrap gap-2 mb-6">
                                    @foreach(array_slice($job->skills_required, 0, 3) as $skill)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-800">
                                            {{ $skill }}
                                        </span>
                                    @endforeach
                                    @if(count($job->skills_required) > 3)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                            +{{ count($job->skills_required) - 3 }} more
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Job Footer -->
                            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <span class="flex items-center">
                                        <i class="fas fa-eye mr-1"></i>{{ $job->views_count }}
                                    </span>
                                    <span class="flex items-center">
                                        <i class="fas fa-users mr-1"></i>{{ $job->applications_count }}
                                    </span>
                                    <span>{{ $job->created_at->diffForHumans() }}</span>
                                </div>
                                
                                @if($job->application_deadline)
                                    <div class="text-sm">
                                        @if($job->is_expired)
                                            <span class="text-red-600 font-semibold">Expired</span>
                                        @else
                                            <span class="text-orange-600 font-semibold">{{ $job->days_remaining }} days left</span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <!-- Action Button -->
                            <div class="mt-6">
                                <a href="{{ route('jobs.show', $job) }}" class="block w-full text-center px-6 py-3 bg-gradient-to-r from-primary-600 to-primary-800 text-white font-bold rounded-2xl hover:from-primary-700 hover:to-primary-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-16 text-center border border-white/50">
                            <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                <i class="fas fa-briefcase text-gray-400 text-4xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">No Jobs Found</h3>
                            <p class="text-gray-600 mb-8 max-w-md mx-auto">
                                We couldn't find any jobs matching your criteria. Try adjusting your filters or check back later for new opportunities.
                            </p>
                            @auth('web')
                                @if(auth()->guard('web')->user()->isAdmin())
                                    <a href="{{ route('jobs.create') }}" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-bold rounded-2xl hover:from-accent-700 hover:to-accent-900 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        <i class="fas fa-plus mr-3"></i>Post the First Job
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($jobs->hasPages())
                <div class="flex justify-center">
                    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg p-4">
                        {{ $jobs->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
