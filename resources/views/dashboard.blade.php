@extends('components.app-layout')

@section('title', 'USTED Alumni Dashboard')
@section('subtitle', 'Welcome to USTED Alumni Association Management System')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 space-y-8">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-800 rounded-3xl shadow-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="absolute inset-0">
            <div class="absolute top-10 right-10 w-32 h-32 bg-white opacity-5 rounded-full"></div>
            <div class="absolute bottom-10 left-10 w-20 h-20 bg-white opacity-10 rounded-full"></div>
            <div class="absolute top-1/2 right-1/4 w-16 h-16 bg-white opacity-5 rounded-full"></div>
            <div class="absolute top-20 left-1/3 w-24 h-24 bg-white opacity-5 rounded-full"></div>
        </div>
        <div class="relative px-4 py-8 sm:px-8 sm:py-12">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center">
                <div class="text-white">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-xl flex items-center justify-center mr-4 backdrop-blur-sm p-2">
                            <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h1 class="text-2xl sm:text-4xl font-bold">🎓 USTED Alumni Dashboard</h1>
                            <p class="text-lg opacity-90">Old Students Association Management System</p>
                        </div>
                    </div>
                    <p class="text-base sm:text-xl opacity-90 mb-8 max-w-3xl">Connecting generations of USTED graduates through innovative alumni network management and engagement</p>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        <div class="glass-effect rounded-xl px-4 py-3 text-center transition-all duration-300 transform hover:scale-105 border border-white/20" style="background: linear-gradient(135deg, rgba(220, 26, 126, 0.8) 0%, rgba(201, 32, 102, 0.7) 100%);">
                            <div class="text-2xl font-bold text-white">{{ $alumniStats['total_alumni'] ?? 0 }}</div>
                            <div class="text-sm opacity-90 font-medium">Total Alumni</div>
                        </div>
                        <div class="glass-effect rounded-xl px-4 py-3 text-center transition-all duration-300 transform hover:scale-105 border border-white/20" style="background: linear-gradient(135deg, rgba(34, 139, 34, 0.8) 0%, rgba(30, 122, 30, 0.7) 100%);">
                            <div class="text-2xl font-bold text-white">{{ $alumniStats['verified_alumni'] ?? 0 }}</div>
                            <div class="text-sm opacity-90 font-medium">Verified Alumni</div>
                        </div>
                        <div class="glass-effect rounded-xl px-4 py-3 text-center transition-all duration-300 transform hover:scale-105 border border-white/20" style="background: linear-gradient(135deg, rgb(184, 7, 133) 0%, rgba(111, 27, 116, 0.99) 100%);">
                            <div class="text-2xl font-bold text-white">{{ $alumniStats['active_mentorships'] ?? 0 }}</div>
                            <div class="text-sm opacity-90 font-medium">Active Mentorships</div>
                        </div>
                        <div class="glass-effect rounded-xl px-4 py-3 text-center transition-all duration-300 transform hover:scale-105 border border-white/20" style="background: linear-gradient(135deg, rgba(13, 109, 252, 0.7) 0%, rgba(13, 116, 201, 0.6) 100%);">
                            <div class="text-2xl font-bold text-white">{{ $alumniStats['active_jobs'] ?? 0 }}</div>
                            <div class="text-sm opacity-90 font-medium">Active Jobs</div>
                        </div>
                        <div class="glass-effect rounded-xl px-4 py-3 text-center transition-all duration-300 transform hover:scale-105 border border-white/20" style="background: linear-gradient(135deg, rgba(4, 136, 198, 0.7) 0%, rgb(88, 227, 252) 100%);">
                            <div class="text-2xl font-bold text-white">{{ $alumniStats['total_contributions'] ?? 0 }}</div>
                            <div class="text-sm opacity-90 font-medium">Contributions</div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="mt-8 lg:mt-0 flex flex-col space-y-3">
                    <a href="/alumni/register" class="px-6 py-3 bg-white bg-opacity-20 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-opacity-30 transition-all duration-200 text-center">
                        <i class="fas fa-user-plus mr-2"></i>Add Alumni
                    </a>
                    <a href="/alumni" class="px-6 py-3 bg-white bg-opacity-20 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-opacity-30 transition-all duration-200 text-center">
                        <i class="fas fa-users mr-2"></i>View Directory
                    </a>
                    <a href="{{ route('analytics.index') }}" class="px-6 py-3 bg-white bg-opacity-20 backdrop-blur-sm text-white font-semibold rounded-xl hover:bg-opacity-30 transition-all duration-200 text-center">
                        <i class="fas fa-chart-bar mr-2"></i>Analytics
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Dues collection -->
    @if(isset($duesStats) && auth()->guard('web')->check())
    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-lg font-semibold text-gray-800"><i class="fas fa-file-invoice-dollar mr-2 text-primary-600"></i>Dues collection</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dues.report') }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm hover:bg-gray-50"><i class="fas fa-print mr-1"></i>Report</a>
                <a href="{{ route('admin.dues.index') }}" class="rounded-lg bg-primary-600 px-3 py-1.5 text-sm text-white hover:bg-primary-700">Manage</a>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl bg-green-50 p-3"><p class="text-xs text-gray-500">This month</p><p class="break-words text-lg font-bold text-green-700">GH₵ {{ number_format($duesStats['collected_month'], 2) }}</p></div>
            <div class="rounded-xl bg-pink-50 p-3"><p class="text-xs text-gray-500">This year</p><p class="break-words text-lg font-bold text-primary-600">GH₵ {{ number_format($duesStats['collected_year'], 2) }}</p></div>
            <div class="rounded-xl bg-amber-50 p-3"><p class="text-xs text-gray-500">Outstanding ({{ $duesStats['outstanding_count'] }})</p><p class="break-words text-lg font-bold text-amber-700">GH₵ {{ number_format($duesStats['outstanding'], 2) }}</p></div>
            <div class="rounded-xl bg-blue-50 p-3"><p class="text-xs text-gray-500">Collection rate</p><p class="text-lg font-bold text-blue-700">{{ $duesStats['rate'] }}%</p></div>
        </div>
        @if($recentDues->isNotEmpty())
        <ul class="mt-4 divide-y text-sm">@foreach($recentDues as $d)<li class="flex justify-between gap-2 py-2"><span class="truncate">{{ $d->member?->first_name }} {{ $d->member?->last_name }}</span><span class="whitespace-nowrap text-gray-600">GH₵ {{ number_format((float) $d->amount, 2) }} · {{ $d->paid_at?->diffForHumans() }}</span></li>@endforeach</ul>
        @endif
    </div>
    @endif

    <!-- Alumni Analytics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Alumni -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Active Alumni</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $alumniStats['active_alumni'] ?? 0 }}</p>
                    <div class="flex items-center mt-2 space-x-3">
                        <span class="text-xs text-primary-600 font-medium">{{ $alumniStats['verified_alumni'] ?? 0 }} verified</span>
                        <span class="text-xs text-gray-500">{{ ($alumniStats['total_alumni'] ?? 0) - ($alumniStats['active_alumni'] ?? 0) }} inactive</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-graduate text-white text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Job Board Statistics -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Job Board</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $alumniStats['total_jobs'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-accent-600 font-medium">{{ $alumniStats['active_jobs'] ?? 0 }} active</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-briefcase text-white text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Mentorship Programs -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Active Mentorships</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $alumniStats['active_mentorships'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-secondary-600 font-medium">{{ $alumniStats['willing_mentors'] ?? 0 }} mentors available</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-hands-helping text-white text-lg"></i>
                </div>
            </div>
        </div>

        <!-- Alumni Contributions -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100 transform hover:scale-105 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 mb-1">Contributions {{ date('Y') }}</p>
                    <p class="text-3xl font-bold text-gray-900">GHS {{ number_format($alumniStats['contributions_this_year'] ?? 0) }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-secondary-600 font-medium">{{ $alumniStats['active_contributors'] ?? 0 }} contributors</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-secondary-400 to-secondary-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-white text-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Alumni Engagement and Career Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Recent Registrations -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Recent Registrations</h3>
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-plus text-white text-sm"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">This Month</span>
                    <span class="text-lg font-bold text-primary-600">{{ $alumniStats['new_alumni_this_month'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Verified Alumni</span>
                    <span class="text-lg font-bold text-accent-600">{{ $alumniStats['verified_alumni'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Unverified</span>
                    <span class="text-lg font-bold text-secondary-600">{{ ($alumniStats['total_alumni'] ?? 0) - ($alumniStats['verified_alumni'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        <!-- Job Board Activity -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Job Board Activity</h3>
                <div class="w-10 h-10 bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-briefcase text-white text-sm"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Active Job Postings</span>
                    <span class="text-lg font-bold text-accent-600">{{ $alumniStats['active_jobs'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Applications This Month</span>
                    <span class="text-lg font-bold text-primary-600">{{ $alumniStats['applications_this_month'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Shortlisted</span>
                    <span class="text-lg font-bold text-secondary-600">{{ $alumniStats['shortlisted_applications'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Graduation Year Distribution -->
        <div class="card-hover bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Alumni by Decade</h3>
                <div class="w-10 h-10 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-pie text-white text-sm"></i>
                </div>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">2020s</span>
                    <span class="text-lg font-bold text-primary-600">{{ $alumniStats['alumni_2020s'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">2010s</span>
                    <span class="text-lg font-bold text-accent-600">{{ $alumniStats['alumni_2010s'] ?? 0 }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">2000s & Earlier</span>
                    <span class="text-lg font-bold text-secondary-600">{{ $alumniStats['alumni_2000s'] ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>

    
    <!-- Alumni Activity Feed and Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Alumni Activities -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100">
            <div class="px-6 py-5 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-white text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Recent Alumni Activities</h3>
                    </div>
                    <span class="text-sm text-gray-500">Latest updates</span>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4 max-h-80 overflow-y-auto">
                    @if(isset($recentAlumni) && $recentAlumni->count() > 0)
                        @foreach($recentAlumni as $alumni)
                            <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-primary-50 transition-colors border border-transparent hover:border-primary-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                        <i class="fas fa-user-graduate text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">New alumni registered</p>
                                    <p class="text-sm text-gray-600">{{ $alumni->first_name }} {{ $alumni->last_name }} - {{ $alumni->program }} ({{ $alumni->graduation_year }})</p>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <span class="text-xs text-primary-600 font-medium">Student ID: {{ $alumni->student_id }}</span>
                                        <span class="text-xs text-gray-400">•</span>
                                        <span class="text-xs text-gray-500">{{ $alumni->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    @if(isset($recentJobPostings) && $recentJobPostings->count() > 0)
                        @foreach($recentJobPostings->take(3) as $job)
                            <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-accent-50 transition-colors border border-transparent hover:border-accent-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-accent-500 to-accent-700 flex items-center justify-center">
                                        <i class="fas fa-briefcase text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">New job posting</p>
                                    <p class="text-sm text-gray-600">{{ $job->title }} at {{ $job->company }}</p>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <span class="text-xs text-accent-600 font-medium">{{ $job->job_type }} - {{ $job->location }}</span>
                                        <span class="text-xs text-gray-400">•</span>
                                        <span class="text-xs text-gray-500">{{ $job->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if(isset($recentMentorships) && $recentMentorships->count() > 0)
                        @foreach($recentMentorships->take(2) as $mentorship)
                            <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-secondary-50 transition-colors border border-transparent hover:border-secondary-200">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-secondary-500 to-secondary-700 flex items-center justify-center">
                                        <i class="fas fa-hands-helping text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900">New mentorship match</p>
                                    <p class="text-sm text-gray-600">{{ $mentorship->mentor->first_name }} mentoring {{ $mentorship->mentee->first_name }}</p>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <span class="text-xs text-secondary-600 font-medium">{{ $mentorship->focus_area }}</span>
                                        <span class="text-xs text-gray-400">•</span>
                                        <span class="text-xs text-gray-500">{{ $mentorship->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    @if((!isset($recentAlumni) || $recentAlumni->count() == 0) && (!isset($recentJobPostings) || $recentJobPostings->count() == 0) && (!isset($recentMentorships) || $recentMentorships->count() == 0))
                        <div class="text-center py-12">
                            <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-graduation-cap text-2xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium">No recent alumni activities</p>
                            <p class="text-sm text-gray-400 mt-1">Activities will appear here as they happen</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Alumni Quick Actions & Upcoming Events -->
        <div class="space-y-6">
            <!-- Alumni Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-accent-500 to-accent-700 rounded-lg flex items-center justify-center">
                            <i class="fas fa-plus text-white text-sm"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    </div>
                </div>
                <div class="p-6 space-y-3">
                    <a href="/alumni/register" class="flex items-center p-4 rounded-xl hover:bg-primary-50 transition-all duration-200 group border border-transparent hover:border-primary-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-user-graduate text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Register Alumni</p>
                            <p class="text-xs text-gray-500">Add new USTED graduate</p>
                        </div>
                    </a>
                    <a href="{{ route('jobs.create') }}" class="flex items-center p-4 rounded-xl hover:bg-secondary-50 transition-all duration-200 group border border-transparent hover:border-secondary-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-briefcase text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Post Job</p>
                            <p class="text-xs text-gray-500">Create job opportunity</p>
                        </div>
                    </a>
                    <a href="{{ route('mentorship.index') }}" class="flex items-center p-4 rounded-xl hover:bg-accent-50 transition-all duration-200 group border border-transparent hover:border-accent-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-hands-helping text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Mentorship</p>
                            <p class="text-xs text-gray-500">View mentorship program</p>
                        </div>
                    </a>
                    <a href="{{ route('create.event') }}" class="flex items-center p-4 rounded-xl hover:bg-primary-50 transition-all duration-200 group border border-transparent hover:border-primary-200">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-calendar-plus text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Create Event</p>
                            <p class="text-xs text-gray-500">Schedule alumni event</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center p-4 rounded-xl hover:bg-secondary-50 transition-all duration-200 group border border-transparent hover:border-secondary-200 opacity-50 cursor-not-allowed" title="Coming Soon">
                        <div class="w-10 h-10 bg-gradient-to-br from-secondary-400 to-secondary-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i class="fas fa-id-card text-white"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900">Generate ID Cards</p>
                            <p class="text-xs text-gray-500">Create digital alumni IDs</p>
                        </div>
                        <span class="text-xs bg-gray-200 text-gray-600 px-2 py-1 rounded-full ml-auto">Soon</span>
                    </a>
                </div>
            </div>

            <!-- Alumni Verification Queue -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-check text-white text-sm"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">Pending Verifications</h3>
                        </div>
                        <span class="px-2 py-1 bg-secondary-100 text-secondary-800 text-xs font-medium rounded-full">{{ $alumniStats['pending_verification'] ?? 0 }}</span>
                    </div>
                </div>
                <div class="p-6">
                    @if(isset($pendingVerifications) && $pendingVerifications->count() > 0)
                        <div class="space-y-4">
                            @foreach($pendingVerifications as $alumni)
                                <div class="flex items-start space-x-4 p-4 rounded-xl hover:bg-secondary-50 transition-colors border border-transparent hover:border-secondary-200">
                                    <div class="flex-shrink-0">
                                        <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-xl flex items-center justify-center">
                                            <i class="fas fa-user-clock text-white"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900">{{ $alumni->first_name }} {{ $alumni->last_name }}</p>
                                        <p class="text-xs text-gray-600 mt-1">{{ $alumni->program }} ({{ $alumni->graduation_year }})</p>
                                        <div class="flex items-center mt-2 space-x-2">
                                            <span class="text-xs text-secondary-600 font-medium">ID: {{ $alumni->student_id }}</span>
                                            <span class="text-xs text-gray-400">•</span>
                                            <span class="text-xs text-gray-500">{{ $alumni->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('members.show', $alumni) }}" class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors">Review</a>
                                        <form action="{{ route('alumni.verify', $alumni) }}" method="POST" onsubmit="return confirm('Verify {{ addslashes($alumni->first_name) }} {{ addslashes($alumni->last_name) }} as a member?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1 bg-green-600 text-white text-xs font-semibold rounded-lg hover:bg-green-700 transition-colors"><i class="fas fa-check mr-1"></i>Verify</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if(($alumniStats['pending_verification'] ?? 0) > $pendingVerifications->count())
                            <a href="{{ route('members.index', ['verification' => 'pending']) }}" class="mt-4 block text-center text-sm font-semibold hover:underline" style="color:#9E1C60">View all {{ $alumniStats['pending_verification'] }} pending &rarr;</a>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gradient-to-br from-accent-100 to-accent-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-check-circle text-2xl text-accent-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium">All caught up!</p>
                            <p class="text-sm text-gray-400 mt-1">No pending verifications</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Alumni Analytics Dashboard -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Alumni Registration Growth -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Alumni Registration Growth</h3>
                        <p class="text-sm text-gray-500">{{ date('Y') }} Overview</p>
                    </div>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-area text-white text-xl"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Alumni Growth Analytics</p>
                    <p class="text-sm text-gray-500 mt-1">Chart visualization coming soon</p>
                </div>
            </div>
        </div>

        <!-- Career Distribution -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-accent-500 to-accent-700 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-pie text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Career Distribution</h3>
                        <p class="text-sm text-gray-500">Industry Overview</p>
                    </div>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-accent-50 to-accent-100 rounded-xl">
                <div class="text-center">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent-500 to-accent-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-briefcase text-white text-xl"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Career Analytics</p>
                    <p class="text-sm text-gray-500 mt-1">Chart visualization coming soon</p>
                </div>
            </div>
        </div>
    </div>

    <!-- USTED Alumni Success Stories -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trophy text-white text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">🎓 USTED Alumni Excellence</h3>
            <p class="text-gray-600 max-w-2xl mx-auto">Celebrating the achievements and contributions of our distinguished graduates across various industries and sectors worldwide.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-primary-50 to-primary-100 border border-primary-100">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-building text-white"></i>
                </div>
                <div class="text-2xl font-bold text-primary-600">{{ $alumniStats['ceo_founders'] ?? 0 }}</div>
                <div class="text-sm text-primary-600 font-medium">CEOs & Founders</div>
                <div class="text-xs text-gray-500 mt-1">Leading organizations</div>
            </div>
            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-accent-50 to-accent-100 border border-accent-100">
                <div class="w-12 h-12 bg-gradient-to-br from-accent-500 to-accent-700 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-globe text-white"></i>
                </div>
                <div class="text-2xl font-bold text-accent-600">{{ $alumniStats['international_alumni'] ?? 0 }}</div>
                <div class="text-sm text-accent-600 font-medium">International</div>
                <div class="text-xs text-gray-500 mt-1">Global presence</div>
            </div>
            <div class="text-center p-6 rounded-xl bg-gradient-to-br from-secondary-50 to-secondary-100 border border-secondary-100">
                <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-700 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-award text-white"></i>
                </div>
                <div class="text-2xl font-bold text-secondary-600">{{ $alumniStats['award_winners'] ?? 0 }}</div>
                <div class="text-sm text-secondary-600 font-medium">Award Winners</div>
                <div class="text-xs text-gray-500 mt-1">Recognition received</div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Alumni Dashboard Interactive Features
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-refresh stats every 5 minutes
        setInterval(function() {
            // You can add AJAX calls here to refresh stats
            console.log('Alumni stats refreshed');
        }, 300000);
        
        // Add click handlers for verification buttons
        document.querySelectorAll('.verify-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Handle verification logic
                console.log('Verify alumni:', this.dataset.alumniId);
            });
        });
        
        // Add click handlers for rejection buttons
        document.querySelectorAll('.reject-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Handle rejection logic
                console.log('Reject alumni:', this.dataset.alumniId);
            });
        });
    });
</script>
@endpush