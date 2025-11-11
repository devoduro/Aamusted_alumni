@extends('components.app-layout')

@section('title', 'Create Announcement')
@section('subtitle', 'Create a new announcement for the alumni community')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Enhanced Header -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-8 border border-white/50">
            <div class="text-center">
                <div class="relative inline-block">
                    <div class="w-20 h-20 bg-gradient-to-r from-primary-600 to-primary-800 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                        <i class="fas fa-bullhorn text-white text-3xl"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-accent-500 to-accent-600 rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-plus text-white text-sm"></i>
                    </div>
                </div>
                <h1 class="text-4xl font-bold mb-3" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Create Announcement</h1>
                <p class="text-gray-600 text-xl font-medium">Share important updates with the alumni community</p>
                <div class="flex items-center justify-center mt-4 space-x-6">
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-users mr-2 text-primary-500"></i>
                        Reach all alumni
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-paper-plane mr-2 text-secondary-500"></i>
                        Auto-send notifications
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-chart-line mr-2 text-accent-500"></i>
                        Track engagement
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl border border-white/50 p-10 relative overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full -translate-y-16 translate-x-16 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-secondary-100 to-accent-200 rounded-full translate-y-12 -translate-x-12 opacity-50"></div>
            
            <form method="POST" action="{{ route('announcements.store') }}" class="space-y-8" enctype="multipart/form-data">
                @csrf

                <!-- Title and Category Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Announcement Title -->
                    <div class="relative">
                        <label for="title" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-heading text-white text-sm"></i>
                                </div>
                                Announcement Title *
                            </div>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required 
                               class="w-full rounded-2xl border-2 border-slate-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm @error('title') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                               placeholder="Enter announcement title...">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="relative">
                        <label for="category" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tags text-white text-sm"></i>
                                </div>
                                Category *
                            </div>
                        </label>
                        <select name="category" id="category" required 
                                class="w-full rounded-2xl border-2 border-slate-200 focus:border-secondary-500 focus:ring-4 focus:ring-secondary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm @error('category') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror">
                            <option value="">Select category...</option>
                            <option value="general" {{ old('category') === 'general' ? 'selected' : '' }}>General Updates</option>
                            <option value="events" {{ old('category') === 'events' ? 'selected' : '' }}>Alumni Events</option>
                            <option value="career" {{ old('category') === 'career' ? 'selected' : '' }}>Career Opportunities</option>
                            <option value="achievements" {{ old('category') === 'achievements' ? 'selected' : '' }}>Alumni Achievements</option>
                            <option value="urgent" {{ old('category') === 'urgent' ? 'selected' : '' }}>Urgent Notice</option>
                        </select>
                        @error('category')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Content -->
                <div class="relative">
                    <label for="content" class="block text-sm font-semibold text-slate-700 mb-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-accent-500 to-accent-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-align-left text-white text-sm"></i>
                            </div>
                            Announcement Content *
                        </div>
                    </label>
                    <textarea name="content" id="content" rows="8" required 
                              class="w-full rounded-2xl border-2 border-slate-200 focus:border-accent-500 focus:ring-4 focus:ring-accent-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm @error('content') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                              placeholder="Write your announcement content here...">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Target Audience and Priority -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Target Audience -->
                    <div class="relative">
                        <label for="target_groups" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-users text-white text-sm"></i>
                                </div>
                                Target Audience
                            </div>
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-center p-3 bg-primary-50 rounded-xl border border-primary-200 hover:bg-primary-100 transition-colors cursor-pointer">
                                <input type="checkbox" name="target_groups[]" value="all_alumni" class="rounded border-primary-300 text-primary-600 focus:ring-primary-500" {{ in_array('all_alumni', old('target_groups', [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-sm font-medium text-gray-700">All Alumni Members</span>
                            </label>
                            <label class="flex items-center p-3 bg-secondary-50 rounded-xl border border-secondary-200 hover:bg-secondary-100 transition-colors cursor-pointer">
                                <input type="checkbox" name="target_groups[]" value="recent_graduates" class="rounded border-secondary-300 text-secondary-600 focus:ring-secondary-500" {{ in_array('recent_graduates', old('target_groups', [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-sm font-medium text-gray-700">Recent Graduates (Last 5 years)</span>
                            </label>
                            <label class="flex items-center p-3 bg-accent-50 rounded-xl border border-accent-200 hover:bg-accent-100 transition-colors cursor-pointer">
                                <input type="checkbox" name="target_groups[]" value="faculty_alumni" class="rounded border-accent-300 text-accent-600 focus:ring-accent-500" {{ in_array('faculty_alumni', old('target_groups', [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-sm font-medium text-gray-700">Faculty Alumni</span>
                            </label>
                            <label class="flex items-center p-3 bg-gray-50 rounded-xl border border-gray-200 hover:bg-gray-100 transition-colors cursor-pointer">
                                <input type="checkbox" name="target_groups[]" value="international_alumni" class="rounded border-gray-300 text-gray-600 focus:ring-gray-500" {{ in_array('international_alumni', old('target_groups', [])) ? 'checked' : '' }}>
                                <span class="ml-3 text-sm font-medium text-gray-700">International Alumni</span>
                            </label>
                        </div>
                    </div>

                    <!-- Priority and Status -->
                    <div class="space-y-6">
                        <!-- Priority -->
                        <div class="relative">
                            <label for="priority" class="block text-sm font-semibold text-slate-700 mb-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-exclamation text-white text-sm"></i>
                                    </div>
                                    Priority Level
                                </div>
                            </label>
                            <select name="priority" id="priority" 
                                    class="w-full rounded-2xl border-2 border-slate-200 focus:border-secondary-500 focus:ring-4 focus:ring-secondary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm">
                                <option value="normal" {{ old('priority') === 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High Priority</option>
                                <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="relative">
                            <label for="status" class="block text-sm font-semibold text-slate-700 mb-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-gradient-to-r from-accent-500 to-accent-600 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-circle text-white text-sm"></i>
                                    </div>
                                    Publication Status
                                </div>
                            </label>
                            <select name="status" id="status" 
                                    class="w-full rounded-2xl border-2 border-slate-200 focus:border-accent-500 focus:ring-4 focus:ring-accent-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm">
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Save as Draft</option>
                                <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publish Immediately</option>
                                <option value="scheduled" {{ old('status') === 'scheduled' ? 'selected' : '' }}>Schedule for Later</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Scheduled Date (conditional) -->
                <div id="scheduled-date-section" class="hidden">
                    <div class="relative">
                        <label for="scheduled_at" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar text-white text-sm"></i>
                                </div>
                                Schedule Publication Date & Time
                            </div>
                        </label>
                        <input type="datetime-local" name="scheduled_at" id="scheduled_at" value="{{ old('scheduled_at') }}" 
                               class="w-full rounded-2xl border-2 border-slate-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm">
                    </div>
                </div>

                <!-- Attachment -->
                <div class="relative">
                    <label for="attachment" class="block text-sm font-semibold text-slate-700 mb-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-paperclip text-white text-sm"></i>
                            </div>
                            Attachment (Optional)
                        </div>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-2xl p-8 text-center hover:border-secondary-400 transition-colors">
                        <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-cloud-upload-alt text-secondary-600 text-xl"></i>
                        </div>
                        <input type="file" name="attachment" id="attachment" class="hidden" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <label for="attachment" class="cursor-pointer">
                            <span class="text-sm font-medium text-gray-700">Click to upload or drag and drop</span>
                            <p class="text-xs text-gray-500 mt-1">PDF, DOC, DOCX, JPG, PNG up to 10MB</p>
                        </label>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-6 pt-8">
                    <button type="submit" class="flex-1 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-700 rounded-2xl"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 via-secondary-500 to-primary-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative px-8 py-4 text-white font-bold text-lg flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-bullhorn text-sm"></i>
                            </div>
                            Create Announcement
                        </div>
                    </button>
                    <a href="{{ route('announcements.index') }}" class="flex-1 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-400 to-slate-500 rounded-2xl"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-300 to-slate-400 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative px-8 py-4 text-white font-bold text-lg flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-arrow-left text-sm"></i>
                            </div>
                            Cancel
                        </div>
                    </a>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-primary-50 rounded-3xl p-8 border border-primary-200">
            <div class="flex items-start">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-6 mt-1">
                    <i class="fas fa-lightbulb text-primary-600 text-xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-primary-900 mb-4">Announcement Best Practices</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-semibold text-primary-800 mb-2">Content Guidelines</h4>
                            <ul class="text-primary-700 space-y-1 text-sm">
                                <li>• Keep titles clear and engaging</li>
                                <li>• Use professional, friendly tone</li>
                                <li>• Include specific dates and details</li>
                                <li>• Add call-to-action when appropriate</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-semibold text-primary-800 mb-2">Targeting Tips</h4>
                            <ul class="text-primary-700 space-y-1 text-sm">
                                <li>• Select relevant audience groups</li>
                                <li>• Use urgent priority sparingly</li>
                                <li>• Schedule during business hours</li>
                                <li>• Consider time zones for global alumni</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Show/hide scheduled date section based on status selection
document.getElementById('status').addEventListener('change', function() {
    const scheduledSection = document.getElementById('scheduled-date-section');
    if (this.value === 'scheduled') {
        scheduledSection.classList.remove('hidden');
        document.getElementById('scheduled_at').required = true;
    } else {
        scheduledSection.classList.add('hidden');
        document.getElementById('scheduled_at').required = false;
    }
});

// File upload handling
document.getElementById('attachment').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const label = document.querySelector('label[for="attachment"] span');
        label.textContent = `Selected: ${file.name}`;
    }
});

// Drag and drop functionality
const dropZone = document.querySelector('.border-dashed');
['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

['dragenter', 'dragover'].forEach(eventName => {
    dropZone.addEventListener(eventName, highlight, false);
});

['dragleave', 'drop'].forEach(eventName => {
    dropZone.addEventListener(eventName, unhighlight, false);
});

function highlight(e) {
    dropZone.classList.add('border-secondary-400', 'bg-secondary-50');
}

function unhighlight(e) {
    dropZone.classList.remove('border-secondary-400', 'bg-secondary-50');
}

dropZone.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    
    if (files.length > 0) {
        document.getElementById('attachment').files = files;
        const label = document.querySelector('label[for="attachment"] span');
        label.textContent = `Selected: ${files[0].name}`;
    }
}
</script>
@endpush
@endsection
