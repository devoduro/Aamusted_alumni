@extends('components.app-layout')

@section('title', 'Alumni Registration')
@section('subtitle', 'Join the AAMUSTED Old Students Association')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 bg-white p-2">
                <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(90deg, #9E1C60 0%, #811844 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                🎓 Alumni Registration
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Join the AAMUSTED Alumni Association and connect with fellow graduates
            </p>
            
            <!-- Bulk Import Link for Admins -->
            @auth
                @if(auth()->user()->role === 'admin')
                    <div class="mt-6">
                        <a href="{{ route('alumni.bulk-import') }}" class="inline-flex items-center px-4 py-2 text-white rounded-lg transition-all duration-200 shadow-lg" style="background: linear-gradient(135deg, #228B22 0%, #1E7A1E 100%);" onmouseover="this.style.background='linear-gradient(135deg, #1E7A1E 0%, #196619 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #228B22 0%, #1E7A1E 100%)';">
                            <i class="fas fa-file-upload mr-2"></i>
                            Bulk Import Alumni
                        </a>
                    </div>
                @endif
            @endauth
        </div>

        <!-- Registration Form -->
        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
            
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                        <div class="flex-1">
                            <h3 class="text-red-800 font-semibold mb-2">Please fix the following errors:</h3>
                            <ul class="list-disc list-inside text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif
            
            <form method="POST" action="{{ route('alumni.store') }}" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <!-- Hidden ID fields for faculty, department, and program -->
                <input type="hidden" name="faculty_id" id="faculty-id-input" value="{{ old('faculty_id') }}">
                <input type="hidden" name="department_id" id="department-id-input" value="{{ old('department_id') }}">
                <input type="hidden" name="academic_program_id" id="program-id-input" value="{{ old('academic_program_id') }}">
                
                <!-- Personal Information -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user mr-3" style="color: #9E1C60;"></i>
                            Personal Information
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">First Name *</label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('first_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Middle Name</label>
                            <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200"
                                   placeholder="Optional">
                            @error('middle_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name *</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('last_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth *</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                   max="{{ date('Y-m-d') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('date_of_birth')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Gender *</label>
                            <select name="gender" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Country *</label>
                        <select name="country" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            <option value="">Select Country</option>
                            
                            <!-- West Africa -->
                            <optgroup label="West Africa">
                                <option value="Ghana" {{ old('country') == 'Ghana' ? 'selected' : '' }}>Ghana</option>
                                <option value="Nigeria" {{ old('country') == 'Nigeria' ? 'selected' : '' }}>Nigeria</option>
                                <option value="Benin" {{ old('country') == 'Benin' ? 'selected' : '' }}>Benin</option>
                                <option value="Burkina Faso" {{ old('country') == 'Burkina Faso' ? 'selected' : '' }}>Burkina Faso</option>
                                <option value="Côte d'Ivoire" {{ old('country') == "Côte d'Ivoire" ? 'selected' : '' }}>Côte d'Ivoire</option>
                                <option value="Gambia" {{ old('country') == 'Gambia' ? 'selected' : '' }}>Gambia</option>
                                <option value="Guinea" {{ old('country') == 'Guinea' ? 'selected' : '' }}>Guinea</option>
                                <option value="Liberia" {{ old('country') == 'Liberia' ? 'selected' : '' }}>Liberia</option>
                                <option value="Mali" {{ old('country') == 'Mali' ? 'selected' : '' }}>Mali</option>
                                <option value="Niger" {{ old('country') == 'Niger' ? 'selected' : '' }}>Niger</option>
                                <option value="Senegal" {{ old('country') == 'Senegal' ? 'selected' : '' }}>Senegal</option>
                                <option value="Sierra Leone" {{ old('country') == 'Sierra Leone' ? 'selected' : '' }}>Sierra Leone</option>
                                <option value="Togo" {{ old('country') == 'Togo' ? 'selected' : '' }}>Togo</option>
                            </optgroup>
                            
                            <!-- East Africa -->
                            <optgroup label="East Africa">
                                <option value="Kenya" {{ old('country') == 'Kenya' ? 'selected' : '' }}>Kenya</option>
                                <option value="Tanzania" {{ old('country') == 'Tanzania' ? 'selected' : '' }}>Tanzania</option>
                                <option value="Uganda" {{ old('country') == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                                <option value="Rwanda" {{ old('country') == 'Rwanda' ? 'selected' : '' }}>Rwanda</option>
                                <option value="Ethiopia" {{ old('country') == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                            </optgroup>
                            
                            <!-- Southern Africa -->
                            <optgroup label="Southern Africa">
                                <option value="South Africa" {{ old('country') == 'South Africa' ? 'selected' : '' }}>South Africa</option>
                                <option value="Botswana" {{ old('country') == 'Botswana' ? 'selected' : '' }}>Botswana</option>
                                <option value="Namibia" {{ old('country') == 'Namibia' ? 'selected' : '' }}>Namibia</option>
                                <option value="Zimbabwe" {{ old('country') == 'Zimbabwe' ? 'selected' : '' }}>Zimbabwe</option>
                                <option value="Zambia" {{ old('country') == 'Zambia' ? 'selected' : '' }}>Zambia</option>
                            </optgroup>
                            
                            <!-- North America -->
                            <optgroup label="North America">
                                <option value="United States" {{ old('country') == 'United States' ? 'selected' : '' }}>United States</option>
                                <option value="Canada" {{ old('country') == 'Canada' ? 'selected' : '' }}>Canada</option>
                            </optgroup>
                            
                            <!-- Europe -->
                            <optgroup label="Europe">
                                <option value="United Kingdom" {{ old('country') == 'United Kingdom' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="Germany" {{ old('country') == 'Germany' ? 'selected' : '' }}>Germany</option>
                                <option value="France" {{ old('country') == 'France' ? 'selected' : '' }}>France</option>
                                <option value="Netherlands" {{ old('country') == 'Netherlands' ? 'selected' : '' }}>Netherlands</option>
                                <option value="Belgium" {{ old('country') == 'Belgium' ? 'selected' : '' }}>Belgium</option>
                                <option value="Spain" {{ old('country') == 'Spain' ? 'selected' : '' }}>Spain</option>
                                <option value="Italy" {{ old('country') == 'Italy' ? 'selected' : '' }}>Italy</option>
                            </optgroup>
                            
                            <!-- Asia -->
                            <optgroup label="Asia">
                                <option value="China" {{ old('country') == 'China' ? 'selected' : '' }}>China</option>
                                <option value="India" {{ old('country') == 'India' ? 'selected' : '' }}>India</option>
                                <option value="Japan" {{ old('country') == 'Japan' ? 'selected' : '' }}>Japan</option>
                                <option value="Singapore" {{ old('country') == 'Singapore' ? 'selected' : '' }}>Singapore</option>
                                <option value="United Arab Emirates" {{ old('country') == 'United Arab Emirates' ? 'selected' : '' }}>United Arab Emirates</option>
                            </optgroup>
                            
                            <!-- Oceania -->
                            <optgroup label="Oceania">
                                <option value="Australia" {{ old('country') == 'Australia' ? 'selected' : '' }}>Australia</option>
                                <option value="New Zealand" {{ old('country') == 'New Zealand' ? 'selected' : '' }}>New Zealand</option>
                            </optgroup>
                            
                            <option value="Other" {{ old('country') == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('country')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Academic Information -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-university mr-3" style="color: #F5AD18;"></i>
                            Academic Information
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Student ID / Index Number *</label>
                            <input type="text" name="student_id" value="{{ old('student_id') }}" required
                                   placeholder="e.g. 5131040000"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('student_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Graduation Year *</label>
                            <select name="graduation_year" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                                <option value="">Select Year</option>
                                @for($year = date('Y'); $year >= 2000; $year--)
                                    <option value="{{ $year }}" {{ old('graduation_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                            @error('graduation_year')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Faculty *</label>
                            <select name="faculty" required id="faculty-select"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200>
                                <option value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->name }}" data-faculty-id="{{ $faculty->id }}" {{ old('faculty') == $faculty->name ? 'selected' : '' }}>
                                        {{ $faculty->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('faculty')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Department *</label>
                            <select name="department" required id="department-select"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200>
                                <option value="">Select Faculty First</option>
                            </select>
                            @error('department')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Program / Course of Study *</label>
                        <select name="program" required id="program-select"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200>
                            <option value="">Select Department First</option>
                        </select>
                        @error('program')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Campus</label>
                        <select name="campus"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            <option value="">Select Campus</option>
                            <option value="Kumasi" {{ old('campus') == 'Kumasi' ? 'selected' : '' }}>Kumasi Campus</option>
                            <option value="Mampong" {{ old('campus') == 'Mampong' ? 'selected' : '' }}>Mampong Campus</option>
                        </select>
                        @error('campus')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-briefcase mr-3" style="color: #9E1C60;"></i>
                            Professional Information
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Current Position</label>
                            <input type="text" name="current_position" value="{{ old('current_position') }}"
                                   placeholder="e.g. Software Engineer, CEO"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Company/Organization</label>
                            <input type="text" name="employer" value="{{ old('employer') }}"
                                   placeholder="e.g. Google, Self-employed"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Industry</label>
                            <select name="industry" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                                <option value="">Select Industry</option>
                                <option value="Technology">Technology</option>
                                <option value="Healthcare">Healthcare</option>
                                <option value="Education">Education</option>
                                <option value="Finance">Finance</option>
                                <option value="Government">Government</option>
                                <option value="Non-profit">Non-profit</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Location</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   placeholder="e.g. Accra, London"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                        </div>
                    </div>
                </div>

                <!-- Alumni Engagement -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-hands-helping mr-3" style="color: #228B22;"></i>
                            Alumni Engagement
                        </h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="willing_to_mentor" value="1" id="mentor-checkbox"
                                   class="w-5 h-5 border-gray-300 rounded" style="color: #9E1C60; --tw-ring-color: #9E1C60;" onfocus="this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.boxShadow='none';">
                            <label for="mentor-checkbox" class="ml-3 text-sm font-medium text-gray-700">
                                I'm willing to mentor current students or recent graduates
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="seeking_mentorship" value="1" id="mentee-checkbox"
                                   class="w-5 h-5 border-gray-300 rounded" style="color: #9E1C60; --tw-ring-color: #9E1C60;" onfocus="this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.boxShadow='none';">
                            <label for="mentee-checkbox" class="ml-3 text-sm font-medium text-gray-700">
                                I'm interested in finding a mentor
                            </label>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="allow_networking" value="1" id="networking-checkbox" checked
                                   class="w-5 h-5 border-gray-300 rounded" style="color: #9E1C60; --tw-ring-color: #9E1C60;" onfocus="this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.boxShadow='none';">
                            <label for="networking-checkbox" class="ml-3 text-sm font-medium text-gray-700">
                                Allow other alumni to contact me for networking
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Account Security -->
                <div class="space-y-6">
                    <div class="border-b border-gray-200 pb-4">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-lock mr-3" style="color: #9E1C60;"></i>
                            Account Security
                        </h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password *</label>
                            <input type="password" name="password" required minlength="8"
                                   placeholder="Minimum 8 characters"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password *</label>
                            <input type="password" name="password_confirmation" required minlength="8"
                                   placeholder="Re-enter password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            @error('password_confirmation')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                            <div class="text-sm text-blue-700">
                                <p class="font-semibold mb-1">Password Requirements:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Minimum 8 characters</li>
                                    <li>Both passwords must match</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-6">
                    <button type="submit" 
                            class="w-full px-8 py-4 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                        <i class="fas fa-user-graduate mr-2"></i>
                        Register as Alumni
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Faculty-Department-Program cascading dropdowns
    const facultySelect = document.getElementById('faculty-select');
    const departmentSelect = document.getElementById('department-select');
    const programSelect = document.getElementById('program-select');
    
    // Faculty change handler
    facultySelect.addEventListener('change', async function() {
        const selectedOption = this.options[this.selectedIndex];
        const facultyId = selectedOption.getAttribute('data-faculty-id');
        
        // Update hidden faculty ID field
        document.getElementById('faculty-id-input').value = facultyId || '';
        
        // Clear and disable department and program
        departmentSelect.innerHTML = '<option value="">Loading...</option>';
        departmentSelect.disabled = true;
        programSelect.innerHTML = '<option value="">Select Department First</option>';
        programSelect.disabled = true;
        
        // Clear hidden department and program IDs
        document.getElementById('department-id-input').value = '';
        document.getElementById('program-id-input').value = '';
        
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
                    departmentSelect.appendChild(option);
                });
                departmentSelect.disabled = false;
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
        
        // Update hidden department ID field
        document.getElementById('department-id-input').value = departmentId || '';
        
        // Clear and disable program
        programSelect.innerHTML = '<option value="">Loading...</option>';
        programSelect.disabled = true;
        
        // Clear hidden program ID
        document.getElementById('program-id-input').value = '';
        
        if (departmentId) {
            try {
                const response = await fetch(`/api/academic/programs/department/${departmentId}`);
                const programs = await response.json();
                
                programSelect.innerHTML = '<option value="">Select Program</option>';
                programs.forEach(prog => {
                    const option = document.createElement('option');
                    option.value = prog.name;
                    option.setAttribute('data-program-id', prog.id);
                    option.textContent = prog.name;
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
    
    // Program change handler
    programSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const programId = selectedOption.getAttribute('data-program-id');
        
        // Update hidden program ID field
        document.getElementById('program-id-input').value = programId || '';
    });
    
    // Trigger change event if faculty is pre-selected (for edit mode)
    if (facultySelect.value) {
        facultySelect.dispatchEvent(new Event('change'));
    }

    // Form submission handler for debugging
    document.querySelector('form').addEventListener('submit', function(e) {
        console.log('Form is being submitted...');
        
        // Check if all required fields are filled
        const requiredFields = this.querySelectorAll('[required]');
        let missingFields = [];
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                missingFields.push(field.name);
            }
        });
        
        if (missingFields.length > 0) {
            console.error('Missing required fields:', missingFields);
            e.preventDefault();
            alert('Please fill in all required fields: ' + missingFields.join(', '));
            return false;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
        
        console.log('Form data is valid, submitting...');
    });
</script>
@endpush
