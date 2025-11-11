@extends('components.app-layout')

@section('title', 'Post a Job')
@section('subtitle', 'Share career opportunities with the AAMUSTED alumni community')

@section('content')
<!-- Job Creation Form with Glass Morphism -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 via-secondary-600/5 to-accent-600/5"></div>
    
    <div class="relative z-10 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="w-20 h-20 bg-gradient-to-br from-accent-500 to-accent-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                    <i class="fas fa-plus text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    Post a Job Opportunity
                </h1>
                <p class="text-gray-600 text-xl max-w-2xl mx-auto leading-relaxed">
                    Help fellow AAMUSTED alumni advance their careers by sharing job opportunities from your organization or network.
                </p>
            </div>

            <form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <!-- Job Basic Information -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-briefcase text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Job Information</h2>
                            <p class="text-gray-600 text-sm mt-1">Basic details about the position</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Job Title -->
                        <div class="lg:col-span-2">
                            <label for="title" class="block text-sm font-bold text-gray-800 mb-3">Job Title *</label>
                            <input type="text" name="title" id="title" required value="{{ old('title') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., Senior Software Engineer">
                        </div>

                        <!-- Company Name -->
                        <div>
                            <label for="company" class="block text-sm font-bold text-gray-800 mb-3">Company Name *</label>
                            <input type="text" name="company" id="company" required value="{{ old('company') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="Company or Organization Name">
                        </div>

                        <!-- Company Logo -->
                        <div>
                            <label for="company_logo" class="block text-sm font-bold text-gray-800 mb-3">Company Logo</label>
                            <input type="file" name="company_logo" id="company_logo" accept="image/*"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300">
                            <p class="text-sm text-gray-500 mt-2">PNG, JPG, GIF up to 2MB</p>
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="location" class="block text-sm font-bold text-gray-800 mb-3">Location *</label>
                            <input type="text" name="location" id="location" required value="{{ old('location') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., Accra, Ghana">
                        </div>

                        <!-- Remote Work -->
                        <div class="flex items-center pt-8">
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_remote" value="1" {{ old('is_remote') ? 'checked' : '' }}
                                       class="mr-3 text-accent-600 focus:ring-accent-500 rounded w-5 h-5">
                                <span class="text-gray-900 font-semibold">Remote work available</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Job Details -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-secondary-500 to-secondary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-cogs text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Job Details</h2>
                            <p class="text-gray-600 text-sm mt-1">Employment type and requirements</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Job Type -->
                        <div>
                            <label for="job_type" class="block text-sm font-bold text-gray-800 mb-3">Job Type *</label>
                            <select name="job_type" id="job_type" required
                                    class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl">
                                <option value="">Select Job Type</option>
                                <option value="full-time" {{ old('job_type') == 'full-time' ? 'selected' : '' }}>Full Time</option>
                                <option value="part-time" {{ old('job_type') == 'part-time' ? 'selected' : '' }}>Part Time</option>
                                <option value="contract" {{ old('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ old('job_type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                <option value="internship" {{ old('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                            </select>
                        </div>

                        <!-- Employment Type -->
                        <div>
                            <label for="employment_type" class="block text-sm font-bold text-gray-800 mb-3">Employment Type *</label>
                            <select name="employment_type" id="employment_type" required
                                    class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl">
                                <option value="">Select Employment Type</option>
                                <option value="permanent" {{ old('employment_type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                                <option value="temporary" {{ old('employment_type') == 'temporary' ? 'selected' : '' }}>Temporary</option>
                                <option value="contract" {{ old('employment_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                            </select>
                        </div>

                        <!-- Experience Level -->
                        <div>
                            <label for="experience_level" class="block text-sm font-bold text-gray-800 mb-3">Experience Level *</label>
                            <select name="experience_level" id="experience_level" required
                                    class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl">
                                <option value="">Select Experience Level</option>
                                <option value="entry" {{ old('experience_level') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                <option value="mid" {{ old('experience_level') == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                <option value="senior" {{ old('experience_level') == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                <option value="executive" {{ old('experience_level') == 'executive' ? 'selected' : '' }}>Executive</option>
                            </select>
                        </div>

                        <!-- Industry -->
                        <div>
                            <label for="industry" class="block text-sm font-bold text-gray-800 mb-3">Industry *</label>
                            <input type="text" name="industry" id="industry" required value="{{ old('industry') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., Technology, Finance, Healthcare">
                        </div>
                    </div>
                </div>

                <!-- Salary Information -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-accent-500 to-accent-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-dollar-sign text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Compensation</h2>
                            <p class="text-gray-600 text-sm mt-1">Salary range and currency</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Currency -->
                        <div>
                            <label for="currency" class="block text-sm font-bold text-gray-800 mb-3">Currency *</label>
                            <select name="currency" id="currency" required
                                    class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl">
                                <option value="GHS" {{ old('currency') == 'GHS' ? 'selected' : '' }}>GHS (Ghana Cedis)</option>
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD (US Dollars)</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR (Euros)</option>
                                <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP (British Pounds)</option>
                            </select>
                        </div>

                        <!-- Minimum Salary -->
                        <div>
                            <label for="salary_min" class="block text-sm font-bold text-gray-800 mb-3">Minimum Salary</label>
                            <input type="number" name="salary_min" id="salary_min" min="0" step="0.01" value="{{ old('salary_min') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., 5000">
                        </div>

                        <!-- Maximum Salary -->
                        <div>
                            <label for="salary_max" class="block text-sm font-bold text-gray-800 mb-3">Maximum Salary</label>
                            <input type="number" name="salary_max" id="salary_max" min="0" step="0.01" value="{{ old('salary_max') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., 8000">
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-2xl p-10 border border-white/50">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-file-alt text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Job Description & Requirements</h2>
                            <p class="text-gray-600 text-sm mt-1">Detailed information about the role</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <!-- Job Description -->
                        <div>
                            <label for="description" class="block text-sm font-bold text-gray-800 mb-3">Job Description *</label>
                            <textarea name="description" id="description" rows="8" required
                                      class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 resize-none text-gray-900"
                                      placeholder="Describe the role, responsibilities, and what the candidate will be doing...">{{ old('description') }}</textarea>
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label for="requirements" class="block text-sm font-bold text-gray-800 mb-3">Requirements *</label>
                            <textarea name="requirements" id="requirements" rows="6" required
                                      class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 resize-none text-gray-900"
                                      placeholder="List the qualifications, skills, and experience required...">{{ old('requirements') }}</textarea>
                        </div>

                        <!-- Skills Required -->
                        <div>
                            <label for="skills_required" class="block text-sm font-bold text-gray-800 mb-3">Skills Required</label>
                            <input type="text" name="skills_required" id="skills_required" value="{{ old('skills_required') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., JavaScript, React, Node.js (separate with commas)">
                            <p class="text-sm text-gray-500 mt-2">Separate multiple skills with commas</p>
                        </div>

                        <!-- Benefits -->
                        <div>
                            <label for="benefits" class="block text-sm font-bold text-gray-800 mb-3">Benefits & Perks</label>
                            <input type="text" name="benefits" id="benefits" value="{{ old('benefits') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="e.g., Health Insurance, Flexible Hours, Remote Work (separate with commas)">
                            <p class="text-sm text-gray-500 mt-2">Separate multiple benefits with commas</p>
                        </div>
                    </div>
                            <i class="fas fa-paper-plane text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Application Information</h2>
                            <p class="text-gray-600 text-sm mt-1">How candidates can apply</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Application Deadline -->
                        <div>
                            <label for="application_deadline" class="block text-sm font-bold text-gray-800 mb-3">Application Deadline *</label>
                            <input type="date" name="application_deadline" id="application_deadline" required value="{{ old('application_deadline') }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl">
                        </div>

                        <!-- Contact Email -->
                        <div>
                            <label for="contact_email" class="block text-sm font-bold text-gray-800 mb-3">Contact Email *</label>
                            <input type="email" name="contact_email" id="contact_email" required value="{{ old('contact_email', auth()->user()->email) }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="hr@company.com">
                        </div>

                        <!-- Contact Phone -->
                        <div>
                            <label for="contact_phone" class="block text-sm font-bold text-gray-800 mb-3">Contact Phone</label>
                            <input type="tel" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="+233 XX XXX XXXX">
                        </div>

                        <!-- Application URL -->
                        <div>
                            <label for="application_url" class="block text-sm font-bold text-gray-800 mb-3">External Application URL</label>
                            <input type="url" name="application_url" id="application_url" value="{{ old('application_url') }}"
                                   class="block w-full px-4 py-4 bg-white border-2 border-gray-300 rounded-2xl focus:ring-4 focus:ring-secondary-500/20 focus:border-secondary-500 transition-all duration-300 text-gray-900 font-semibold shadow-lg hover:shadow-xl"
                                   placeholder="https://company.com/careers/apply">
                        </div>
                    </div>

                    <!-- Featured Job -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                   class="mr-3 text-secondary-600 focus:ring-secondary-500 rounded w-5 h-5">
                            <div>
                                <span class="text-gray-900 font-semibold">Mark as Featured Job</span>
                                <p class="text-sm text-gray-500">Featured jobs appear at the top of search results</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center pb-12">
                    <button type="submit" class="inline-flex items-center px-12 py-5 bg-gradient-to-r from-primary-600 to-secondary-600 text-white font-bold text-lg rounded-3xl hover:from-primary-700 hover:to-secondary-700 transition-all duration-300 shadow-2xl hover:shadow-3xl transform hover:scale-105">
                        <i class="fas fa-briefcase mr-4 text-xl"></i>
                        <span>Post Job Opportunity</span>
                    </button>
                    <div class="mt-6 flex items-center justify-center space-x-6 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-users mr-2 text-primary-600"></i>
                            <span>Reach Alumni Network</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-2 text-secondary-600"></i>
                            <span>Professional Visibility</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-handshake mr-2 text-accent-600"></i>
                            <span>Quality Candidates</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
