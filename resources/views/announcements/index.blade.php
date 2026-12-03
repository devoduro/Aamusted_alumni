@extends('components.app-layout')

@section('title', 'Announcements')
@section('subtitle', 'Manage church announcements and communications')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Enhanced Header -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-8 border border-white/50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-6 lg:mb-0">
                    <div class="flex items-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                            <i class="fas fa-bullhorn text-white text-2xl"></i>
                        </div>
                        <div>
                            <h1 class="text-4xl font-bold mb-2" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Alumni Announcements</h1>
                            <p class="text-gray-600 text-lg">Keep the alumni community informed with important updates and news</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('announcements.create') }}" class="px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-semibold rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-bullhorn mr-2"></i>
                        New Announcement
                    </a>
                    <button class="px-6 py-3 bg-secondary-600 text-white font-semibold rounded-xl hover:bg-secondary-700 transition-colors duration-200 shadow-lg">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Newsletter
                    </button>
                </div>
            </div>
        </div>

        <!-- Enhanced Filters and Search -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50 p-8 mb-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-r from-secondary-500 to-secondary-700 rounded-xl flex items-center justify-center mr-3">
                    <i class="fas fa-filter text-white"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Filter & Search</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-search mr-2 text-primary-500"></i>
                        Search Announcements
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition-all duration-200 bg-white/80 backdrop-blur-sm" placeholder="Search announcements...">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-tags mr-2 text-secondary-500"></i>
                        Category
                    </label>
                    <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-secondary-100 focus:border-secondary-500 transition-all duration-200 bg-white/80 backdrop-blur-sm">
                        <option value="">All Categories</option>
                        <option value="general">General Updates</option>
                        <option value="events">Alumni Events</option>
                        <option value="career">Career Opportunities</option>
                        <option value="achievements">Alumni Achievements</option>
                        <option value="urgent">Urgent Notice</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-circle mr-2 text-accent-500"></i>
                        Status
                    </label>
                    <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-accent-100 focus:border-accent-500 transition-all duration-200 bg-white/80 backdrop-blur-sm">
                        <option value="">All Status</option>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="w-full px-6 py-3 bg-gradient-to-r from-primary-600 to-secondary-600 text-white font-semibold rounded-xl hover:from-primary-700 hover:to-secondary-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-filter mr-2"></i>
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Enhanced Announcements List -->
        <div class="space-y-6">
            @forelse($announcements ?? [] as $announcement)
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50 p-8 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                        <!-- Enhanced Announcement Content -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-bullhorn text-white text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $announcement->title ?? 'Welcome New Alumni Members' }}</h3>
                                        <div class="flex flex-wrap items-center gap-3">
                                            @php
                                                $category = $announcement->category ?? 'general';
                                                $categoryColors = [
                                                    'urgent' => 'bg-red-100 text-red-800 border-red-200',
                                                    'events' => 'bg-secondary-100 text-secondary-800 border-secondary-200',
                                                    'career' => 'bg-accent-100 text-accent-800 border-accent-200',
                                                    'achievements' => 'bg-primary-100 text-primary-800 border-primary-200',
                                                    'general' => 'bg-gray-100 text-gray-800 border-gray-200'
                                                ];
                                                $status = $announcement->status ?? 'published';
                                                $statusColors = [
                                                    'published' => 'bg-accent-100 text-accent-800 border-accent-200',
                                                    'draft' => 'bg-secondary-100 text-secondary-800 border-secondary-200',
                                                    'scheduled' => 'bg-primary-100 text-primary-800 border-primary-200',
                                                    'archived' => 'bg-gray-100 text-gray-800 border-gray-200'
                                                ];
                                            @endphp
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-sm font-semibold border {{ $categoryColors[$category] ?? $categoryColors['general'] }}">
                                                <i class="fas fa-tag mr-2 text-xs"></i>
                                                {{ ucfirst($announcement->category ?? 'General Updates') }}
                                            </span>
                                            <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-sm font-semibold border {{ $statusColors[$status] ?? $statusColors['published'] }}">
                                                <i class="fas fa-circle mr-2 text-xs"></i>
                                                {{ ucfirst($announcement->status ?? 'Published') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gray-50 rounded-2xl p-6 mb-6">
                                <p class="text-gray-700 text-lg leading-relaxed">
                                    {{ $announcement->content ?? 'We are excited to welcome our new alumni members who joined our community this month. Please take a moment to connect with them and help them feel at home in our alumni network. Together, we continue to strengthen the bonds that unite us as proud graduates of USTED.' }}
                                </p>
                            </div>

                            <!-- Enhanced Announcement Meta -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div class="flex items-center p-4 bg-primary-50 rounded-2xl">
                                    <div class="w-10 h-10 bg-primary-100 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-primary-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Published by</p>
                                        <p class="font-semibold text-gray-900">{{ $announcement->author->full_name ?? 'Alumni Relations Office' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center p-4 bg-secondary-50 rounded-2xl">
                                    <div class="w-10 h-10 bg-secondary-100 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-calendar text-secondary-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Published on</p>
                                        <p class="font-semibold text-gray-900">{{ $announcement->published_at ? $announcement->published_at->format('M j, Y g:i A') : 'Jan 15, 2025 10:00 AM' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center p-4 bg-accent-50 rounded-2xl">
                                    <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center mr-3">
                                        <i class="fas fa-eye text-accent-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Total views</p>
                                        <p class="font-semibold text-gray-900">{{ $announcement->views_count ?? 156 }} views</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Enhanced Announcement Targets -->
                            @if($announcement->target_groups ?? true)
                                <div class="bg-gradient-to-r from-primary-50 to-secondary-50 rounded-2xl p-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-users text-primary-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Targeted audience</p>
                                            <p class="font-semibold text-gray-900">{{ implode(', ', $announcement->target_groups ?? ['All Alumni Members', 'Recent Graduates', 'Faculty Alumni']) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Enhanced Action Buttons -->
                        <div class="flex flex-wrap lg:flex-col gap-3 lg:w-40">
                            <a href="{{ route('announcements.show', $announcement->id ?? 1) }}" class="flex items-center justify-center px-4 py-3 text-sm font-semibold text-primary-600 bg-primary-50 border border-primary-200 rounded-xl hover:bg-primary-100 hover:shadow-lg transition-all duration-200">
                                <i class="fas fa-eye mr-2"></i>
                                View Details
                            </a>
                            <a href="{{ route('announcements.edit', $announcement->id ?? 1) }}" class="flex items-center justify-center px-4 py-3 text-sm font-semibold text-secondary-600 bg-secondary-50 border border-secondary-200 rounded-xl hover:bg-secondary-100 hover:shadow-lg transition-all duration-200">
                                <i class="fas fa-edit mr-2"></i>
                                Edit
                            </a>
                            <form method="POST" action="{{ route('announcements.send', $announcement) }}" class="w-full rounded-xl border border-green-200 bg-green-50 p-3 text-sm" onsubmit="return confirm('Send this announcement to all active alumni?')">
                                @csrf
                                <div class="mb-2 flex gap-3"><label class="flex items-center gap-1"><input type="checkbox" name="email" value="1" checked> Email</label><label class="flex items-center gap-1"><input type="checkbox" name="sms" value="1" checked> SMS</label></div>
                                <button class="w-full rounded-lg bg-green-600 px-3 py-2 font-semibold text-white hover:bg-green-700"><i class="fas fa-paper-plane mr-2"></i>Send to alumni</button>
                            </form>
                            <button class="flex items-center justify-center px-4 py-3 text-sm font-semibold text-gray-600 bg-gray-50 border border-gray-200 rounded-xl hover:bg-gray-100 hover:shadow-lg transition-all duration-200">
                                <i class="fas fa-archive mr-2"></i>
                                Archive
                            </button>
                        </div>
                </div>
            </div>
            @empty
                <div class="text-center py-16 bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-bullhorn text-3xl text-primary-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-3">No announcements found</h3>
                    <p class="text-gray-600 mb-8 text-lg max-w-md mx-auto">Start engaging with the alumni community by creating your first announcement. Share important updates, events, and news.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('announcements.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-semibold rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-200 shadow-lg hover:shadow-xl">
                            <i class="fas fa-bullhorn mr-2"></i>
                            Create First Announcement
                        </a>
                        <button class="inline-flex items-center px-6 py-3 bg-secondary-600 text-white font-semibold rounded-xl hover:bg-secondary-700 transition-colors duration-200 shadow-lg">
                            <i class="fas fa-file-import mr-2"></i>
                            Import Templates
                        </button>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Enhanced Pagination -->
        @if(isset($announcements) && $announcements->hasPages())
            <div class="flex justify-center mt-8">
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-white/50 p-4">
                    {{ $announcements->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
