@extends('components.app-layout')

@section('title', 'Edit Alumni Profile')
@section('subtitle', 'Update alumni information and academic details')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-8 bg-green-50 border border-green-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-green-800 font-semibold">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-8 bg-red-50 border border-red-200 rounded-2xl p-6 shadow-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-red-800 font-semibold mb-2">Please correct the following errors:</h3>
                        <ul class="list-disc pl-5 space-y-1 text-red-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Header -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-8 border border-white/50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="mb-6 lg:mb-0">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Edit Alumni Profile
                    </h1>
                    <p class="text-gray-600 text-lg">
                        Update {{ $member->first_name }} {{ $member->last_name }}'s information
                    </p>
                    @if($member->student_id)
                        <p class="text-blue-600 font-medium mt-1">
                            <i class="fas fa-id-card mr-2"></i>{{ $member->student_id }}
                        </p>
                    @endif
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('members.show', $member) }}" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-eye mr-2"></i>View Profile
                    </a>
                    <a href="{{ route('members.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Directory
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="{{ route('members.update', $member) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Personal Information Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-user mr-3 text-blue-600"></i>
                    Personal Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Profile Photo -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Profile Photo</label>
                        <div class="flex items-center space-x-6">
                            <div class="w-24 h-24 rounded-full overflow-hidden bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center">
                                @if($member->photo_path)
                                    <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->first_name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-white text-2xl font-bold">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div>
                                <input type="file" name="photo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="text-xs text-gray-500 mt-1">PNG, JPG up to 2MB</p>
                            </div>
                        </div>
                    </div>

                    <!-- First Name -->
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $member->first_name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $member->last_name) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $member->email) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" id="phone" value="{{ old('phone', $member->phone) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth?->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Gender -->
                    <div>
                        <label for="gender" class="block text-sm font-semibold text-gray-700 mb-2">Gender</label>
                        <select name="gender" id="gender" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender', $member->gender) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender', $member->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender', $member->gender) == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <!-- Marital Status -->
                    <div>
                        <label for="marital_status" class="block text-sm font-semibold text-gray-700 mb-2">Marital Status</label>
                        <select name="marital_status" id="marital_status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Status</option>
                            <option value="single" {{ old('marital_status', $member->marital_status) == 'single' ? 'selected' : '' }}>Single</option>
                            <option value="married" {{ old('marital_status', $member->marital_status) == 'married' ? 'selected' : '' }}>Married</option>
                            <option value="divorced" {{ old('marital_status', $member->marital_status) == 'divorced' ? 'selected' : '' }}>Divorced</option>
                            <option value="widowed" {{ old('marital_status', $member->marital_status) == 'widowed' ? 'selected' : '' }}>Widowed</option>
                        </select>
                    </div>

                    <!-- WhatsApp Phone -->
                    <div>
                        <label for="whatsapp_phone" class="block text-sm font-semibold text-gray-700 mb-2">WhatsApp Number</label>
                        <input type="tel" name="whatsapp_phone" id="whatsapp_phone" value="{{ old('whatsapp_phone', $member->whatsapp_phone) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
            </div>

            <!-- Academic Information Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-graduation-cap mr-3 text-purple-600"></i>
                    Academic Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Student ID -->
                    <div>
                        <label for="student_id" class="block text-sm font-semibold text-gray-700 mb-2">Student ID *</label>
                        <input type="text" name="student_id" id="student_id" value="{{ old('student_id', $member->student_id) }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Graduation Year -->
                    <div>
                        <label for="graduation_year" class="block text-sm font-semibold text-gray-700 mb-2">Graduation Year</label>
                        <select name="graduation_year" id="graduation_year" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Year</option>
                            @for($year = date('Y'); $year >= 1950; $year--)
                                <option value="{{ $year }}" {{ old('graduation_year', $member->graduation_year) == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Faculty -->
                    <div>
                        <label for="faculty" class="block text-sm font-semibold text-gray-700 mb-2">Faculty</label>
                        <select name="faculty" id="faculty" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Faculty</option>
                            @foreach($faculties ?? [] as $faculty)
                                <option value="{{ $faculty->name }}" data-faculty-id="{{ $faculty->id }}" {{ old('faculty', $member->faculty) == $faculty->name ? 'selected' : '' }}>{{ $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department" class="block text-sm font-semibold text-gray-700 mb-2">Department</label>
                        <select name="department" id="department" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Faculty First</option>
                        </select>
                    </div>

                    <!-- Program -->
                    <div>
                        <label for="program" class="block text-sm font-semibold text-gray-700 mb-2">Program</label>
                        <select name="program" id="program" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Department First</option>
                        </select>
                    </div>

                    <!-- Hall of Residence -->
                    <div>
                        <label for="hall_residence" class="block text-sm font-semibold text-gray-700 mb-2">Hall of Residence</label>
                        <select name="hall_residence" id="hall_residence" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Hall</option>
                            @foreach($halls ?? [] as $hall)
                                <option value="{{ $hall }}" {{ old('hall_residence', $member->hall_residence) == $hall ? 'selected' : '' }}>{{ $hall }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Campus -->
                    <div>
                        <label for="campus" class="block text-sm font-semibold text-gray-700 mb-2">Campus</label>
                        <select name="campus" id="campus" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Campus</option>
                            <option value="Kumasi" {{ old('campus', $member->campus) == 'Kumasi' ? 'selected' : '' }}>Kumasi Campus</option>
                            <option value="Mampong" {{ old('campus', $member->campus) == 'Mampong' ? 'selected' : '' }}>Mampong Campus</option>
                        </select>
                    </div>

                    <!-- CGPA -->
                    <div>
                        <label for="cgpa" class="block text-sm font-semibold text-gray-700 mb-2">CGPA</label>
                        <input type="number" name="cgpa" id="cgpa" value="{{ old('cgpa', $member->cgpa) }}" 
                               step="0.01" min="0" max="4.0" placeholder="e.g., 3.75"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Class of Degree -->
                    <div>
                        <label for="class_of_degree" class="block text-sm font-semibold text-gray-700 mb-2">Class of Degree</label>
                        <select name="class_of_degree" id="class_of_degree" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select Class</option>
                            <option value="first_class" {{ old('class_of_degree', $member->class_of_degree) == 'first_class' ? 'selected' : '' }}>First Class</option>
                            <option value="second_class_upper" {{ old('class_of_degree', $member->class_of_degree) == 'second_class_upper' ? 'selected' : '' }}>Second Class Upper</option>
                            <option value="second_class_lower" {{ old('class_of_degree', $member->class_of_degree) == 'second_class_lower' ? 'selected' : '' }}>Second Class Lower</option>
                            <option value="third_class" {{ old('class_of_degree', $member->class_of_degree) == 'third_class' ? 'selected' : '' }}>Third Class</option>
                            <option value="pass" {{ old('class_of_degree', $member->class_of_degree) == 'pass' ? 'selected' : '' }}>Pass</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Professional Information Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-briefcase mr-3 text-green-600"></i>
                    Professional Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Current Position -->
                    <div>
                        <label for="current_position" class="block text-sm font-semibold text-gray-700 mb-2">Current Position</label>
                        <input type="text" name="current_position" id="current_position" value="{{ old('current_position', $member->current_position) }}"
                               placeholder="e.g., Software Engineer"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Employer -->
                    <div>
                        <label for="employer" class="block text-sm font-semibold text-gray-700 mb-2">Employer</label>
                        <input type="text" name="employer" id="employer" value="{{ old('employer', $member->employer) }}"
                               placeholder="e.g., Google Inc."
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Industry -->
                    <div>
                        <label for="industry" class="block text-sm font-semibold text-gray-700 mb-2">Industry</label>
                        <input type="text" name="industry" id="industry" value="{{ old('industry', $member->industry) }}"
                               placeholder="e.g., Technology, Healthcare"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Work Address -->
                    <div>
                        <label for="work_address" class="block text-sm font-semibold text-gray-700 mb-2">Work Address</label>
                        <input type="text" name="work_address" id="work_address" value="{{ old('work_address', $member->work_address) }}"
                               placeholder="City, Country"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- LinkedIn Profile -->
                    <div class="md:col-span-2">
                        <label for="linkedin_profile" class="block text-sm font-semibold text-gray-700 mb-2">LinkedIn Profile</label>
                        <input type="url" name="linkedin_profile" id="linkedin_profile" value="{{ old('linkedin_profile', $member->linkedin_profile) }}"
                               placeholder="https://linkedin.com/in/yourprofile"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
            </div>

            <!-- Location Information Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-map-marker-alt mr-3 text-red-600"></i>
                    Location Information
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                        <textarea name="address" id="address" rows="3" 
                                  placeholder="Enter full address"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('address', $member->address) }}</textarea>
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                        <input type="text" name="city" id="city" value="{{ old('city', $member->city) }}"
                               placeholder="e.g., Accra"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Country -->
                    <div>
                        <label for="country" class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                        <input type="text" name="country" id="country" value="{{ old('country', $member->country) }}"
                               placeholder="e.g., Ghana"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
            </div>

            <!-- Alumni Settings Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-cog mr-3 text-indigo-600"></i>
                    Alumni Settings & Preferences
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Profile Visibility -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Profile Visibility</label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="profile_public" value="1" {{ old('profile_public', $member->profile_public) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Make profile public in alumni directory</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="allow_networking" value="1" {{ old('allow_networking', $member->allow_networking) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Allow other alumni to contact me</span>
                            </label>
                        </div>
                    </div>

                    <!-- Mentorship -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Mentorship</label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="willing_to_mentor" value="1" {{ old('willing_to_mentor', $member->willing_to_mentor) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Available for mentoring</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="seeking_mentorship" value="1" {{ old('seeking_mentorship', $member->seeking_mentorship) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-yellow-600 shadow-sm focus:border-yellow-300 focus:ring focus:ring-yellow-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Seeking mentorship</span>
                            </label>
                        </div>
                    </div>

                    <!-- Communication Preferences -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Communication Preferences</label>
                        <div class="space-y-3">
                            <label class="flex items-center">
                                <input type="checkbox" name="receive_newsletter" value="1" {{ old('receive_newsletter', $member->receive_newsletter) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Receive alumni newsletter</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="receive_job_alerts" value="1" {{ old('receive_job_alerts', $member->receive_job_alerts) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-purple-600 shadow-sm focus:border-purple-300 focus:ring focus:ring-purple-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Receive job alerts</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="receive_event_invites" value="1" {{ old('receive_event_invites', $member->receive_event_invites) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-green-600 shadow-sm focus:border-green-300 focus:ring focus:ring-green-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700">Receive event invitations</span>
                            </label>
                        </div>
                    </div>

                    <!-- Skills & Talents -->
                    <div>
                        <label for="skills_talents" class="block text-sm font-semibold text-gray-700 mb-2">Skills & Talents</label>
                        <textarea name="skills_talents" id="skills_talents" rows="4" 
                                  placeholder="Enter skills separated by commas (e.g., Programming, Leadership, Public Speaking)"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">{{ old('skills_talents', is_array($member->skills_talents) ? implode(', ', $member->skills_talents) : $member->skills_talents) }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Separate multiple skills with commas</p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex flex-col sm:flex-row gap-4 justify-end">
                    <a href="{{ route('members.show', $member) }}" class="px-8 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>Update Alumni Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Faculty-Department-Program cascading dropdowns for edit form
    const facultySelect = document.getElementById('faculty');
    const departmentSelect = document.getElementById('department');
    const programSelect = document.getElementById('program');
    
    // Store current values for pre-selection
    const currentDepartment = "{{ old('department', $member->department) }}";
    const currentProgram = "{{ old('program', $member->program) }}";
    const memberFacultyId = "{{ $memberFaculty->id ?? '' }}";
    const memberDepartmentId = "{{ $memberDepartment->id ?? '' }}";
    
    // Faculty change handler
    facultySelect.addEventListener('change', async function() {
        const selectedOption = this.options[this.selectedIndex];
        const facultyId = selectedOption.getAttribute('data-faculty-id');
        
        // Clear and disable department and program
        departmentSelect.innerHTML = '<option value="">Loading...</option>';
        departmentSelect.disabled = true;
        programSelect.innerHTML = '<option value="">Select Department First</option>';
        programSelect.disabled = true;
        
        if (facultyId) {
            try {
                const response = await fetch(`/api/academic/departments/faculty/${facultyId}`);
                const departments = await response.json();
                
                departmentSelect.innerHTML = '<option value="">Select Department</option>';
                departments.forEach(dept => {
                    const option = document.createElement('option');
                    option.value = dept.name;
                    option.setAttribute('data-department-id', dept.id);
                    option.textContent = dept.name;
                    if (dept.name === currentDepartment) {
                        option.selected = true;
                    }
                    departmentSelect.appendChild(option);
                });
                departmentSelect.disabled = false;
                
                // Trigger department change if there's a pre-selected value
                if (currentDepartment) {
                    departmentSelect.dispatchEvent(new Event('change'));
                }
            } catch (error) {
                console.error('Error loading departments:', error);
                departmentSelect.innerHTML = '<option value="">Error loading departments</option>';
            }
        } else {
            departmentSelect.innerHTML = '<option value="">Select Faculty First</option>';
        }
    });
    
    // Department change handler
    departmentSelect.addEventListener('change', async function() {
        const selectedOption = this.options[this.selectedIndex];
        const departmentId = selectedOption.getAttribute('data-department-id');
        
        // Clear and disable program
        programSelect.innerHTML = '<option value="">Loading...</option>';
        programSelect.disabled = true;
        
        if (departmentId) {
            try {
                const response = await fetch(`/api/academic/programs/department/${departmentId}`);
                const programs = await response.json();
                
                programSelect.innerHTML = '<option value="">Select Program</option>';
                programs.forEach(prog => {
                    const option = document.createElement('option');
                    option.value = prog.name;
                    option.textContent = prog.name;
                    if (prog.name === currentProgram) {
                        option.selected = true;
                    }
                    programSelect.appendChild(option);
                });
                programSelect.disabled = false;
            } catch (error) {
                console.error('Error loading programs:', error);
                programSelect.innerHTML = '<option value="">Error loading programs</option>';
            }
        } else {
            programSelect.innerHTML = '<option value="">Select Department First</option>';
        }
    });
    
    // Initialize cascading dropdowns on page load
    if (facultySelect.value) {
        facultySelect.dispatchEvent(new Event('change'));
    }
</script>
@endpush
