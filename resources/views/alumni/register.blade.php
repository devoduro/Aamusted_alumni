@extends('components.app-layout')

@section('title', 'Alumni Registration')
@section('subtitle', 'Join the USTED Old Students Association')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-pink-50 to-purple-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 bg-white p-2">
                <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="USTED Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(90deg, #9E1C60 0%, #811844 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                🎓 Alumni Registration
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Join the USTED Alumni Association and connect with fellow graduates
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
                

                <!-- Step 1: verify index number -->
                <div id="index-card" class="rounded-2xl border-2 border-gray-200 bg-gray-50 p-5 transition-colors">
                    <div class="mb-3 flex items-center gap-3">
                        <span id="step1-badge" class="flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold text-white" style="background:#9E1C60">1</span>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Verify your index number</h3>
                            <p class="text-sm text-gray-500">We check it against the alumni register before you fill in the rest.</p>
                        </div>
                    </div>
                    <label for="student-id-input" class="mb-2 block text-sm font-semibold text-gray-700">Student ID / Index Number *</label>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <input type="text" id="student-id-input" name="student_id" value="{{ old('student_id') }}" required maxlength="20" autocomplete="off" autocapitalize="characters" inputmode="text"
                               placeholder="e.g. 5131040000" aria-describedby="index-hint"
                               class="w-full rounded-xl border border-gray-300 px-4 py-3 text-lg tracking-wide focus:border-transparent focus:outline-none focus:ring-2" style="--tw-ring-color:#9E1C60">
                        <button type="button" id="index-check-btn" class="rounded-xl px-6 py-3 font-semibold text-white sm:w-40" style="background:#9E1C60">Check</button>
                    </div>
                    <div id="index-hint" class="mt-3 text-sm" role="status" aria-live="polite"></div>
                    @error('student_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="reg-rest" class="space-y-8 transition-opacity" inert aria-disabled="true" style="opacity:.45">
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
                                    <option value="{{ $faculty->name }}" data-faculty-id="{{ $faculty->id }}" data-campus="{{ $faculty->campus }}" {{ old('faculty') == $faculty->name ? 'selected' : '' }}>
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

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hall of Residence <span class="font-normal text-gray-400">(optional)</span></label>
                        <select name="hall_residence" id="hall-select"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;">
                            <option value="">Not applicable / not sure</option>
                            @foreach($halls as $hall)
                                <option value="{{ $hall }}" {{ old('hall_residence') == $hall ? 'selected' : '' }}>{{ $hall }}</option>
                            @endforeach
                        </select>
                        @error('hall_residence')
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
                            <label for="pw" class="block text-sm font-semibold text-gray-700 mb-2">Password *</label>
                            <div class="relative">
                                <input type="password" id="pw" name="password" required minlength="8" autocomplete="new-password" placeholder="At least 8 characters"
                                       class="w-full rounded-xl border border-gray-300 px-4 py-3 pr-12 focus:border-transparent focus:outline-none focus:ring-2" style="--tw-ring-color:#9E1C60">
                                <button type="button" data-toggle-pw class="absolute inset-y-0 right-0 px-4 text-gray-500" aria-label="Show password"><i class="fas fa-eye"></i></button>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-200"><div id="pw-bar" class="h-full w-0 transition-all"></div></div>
                            <ul id="pw-rules" class="mt-2 grid grid-cols-1 gap-x-4 text-xs text-gray-500 sm:grid-cols-3">
                                <li data-rule="len">8+ characters</li><li data-rule="letter">A letter</li><li data-rule="digit">A number</li>
                            </ul>
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password *</label>
                            <input type="password" id="pw2" name="password_confirmation" required minlength="8" autocomplete="new-password"
                                   placeholder="Re-enter password"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';" transition-all duration-200">
                            <p id="pw-match" class="mt-1 text-xs"></p>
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
                                    <li>At least 8 characters, with a letter and a number</li>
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
                </div><!-- /reg-rest -->
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ---- Step 1: index number check gates the rest of the form -------------------------------------
    (function () {
        const input = document.getElementById('student-id-input'), hint = document.getElementById('index-hint'),
              rest = document.getElementById('reg-rest'), card = document.getElementById('index-card'),
              btn = document.getElementById('index-check-btn'), badge = document.getElementById('step1-badge');
        const url = @json(route('alumni.check-index')), loginUrl = @json(route('login')), resetUrl = @json(route('password.request'));
        let timer, seq = 0;
        const unlock = (on) => {
            if (on) { rest.removeAttribute('inert'); rest.setAttribute('aria-disabled', 'false'); rest.style.opacity = 1; }
            else { rest.setAttribute('inert', ''); rest.setAttribute('aria-disabled', 'true'); rest.style.opacity = .45; }
        };
        const show = (border, html, ok) => {
            card.className = 'rounded-2xl border-2 p-5 transition-colors ' + border;
            hint.innerHTML = html;
            badge.innerHTML = ok ? '<i class="fas fa-check"></i>' : '1';
        };
        const check = async () => {
            const v = input.value.replace(/\s+/g, '').toUpperCase();
            input.value = v;
            if (v.length < 5) { unlock(false); show('border-gray-200 bg-gray-50', v ? '<span class="text-gray-500">Keep typing: index numbers are at least 5 characters.</span>' : '', false); return; }
            const mine = ++seq;
            btn.disabled = true; btn.textContent = 'Checking…';
            show('border-gray-200 bg-gray-50', '<span class="text-gray-500"><i class="fas fa-spinner fa-spin mr-1"></i>Checking the alumni register…</span>', false);
            try {
                const r = await fetch(url + '?student_id=' + encodeURIComponent(v), {headers: {'Accept': 'application/json'}});
                if (mine !== seq) return;
                if (!r.ok) throw new Error('http ' + r.status);
                const d = await r.json();
                if (d.status === 'exists') {
                    unlock(false);
                    show('border-red-300 bg-red-50', '<p class="font-semibold text-red-700"><i class="fas fa-user-check mr-1"></i>This index number is already in the system.</p><p class="mt-1 text-red-700">You do not need to register again.</p><div class="mt-3 flex flex-wrap gap-2"><a class="rounded-lg px-4 py-2 font-semibold text-white" style="background:#9E1C60" href="' + loginUrl + '">Sign in</a><a class="rounded-lg border border-red-300 bg-white px-4 py-2 font-semibold text-red-700" href="' + resetUrl + '">Forgot password / reset by SMS</a></div>', false);
                } else if (d.status === 'new') {
                    unlock(true);
                    show('border-amber-300 bg-amber-50', '<p class="font-semibold text-amber-800"><i class="fas fa-info-circle mr-1"></i>Index number not found on the alumni register.</p><p class="mt-1 text-amber-800">You can still register. An administrator will confirm your index number before your account is approved.</p>', true);
                } else {
                    unlock(false);
                    show('border-red-300 bg-red-50', '<p class="text-red-700">Enter a valid index number: 5 to 20 letters, digits, "/" or "-".</p>', false);
                }
            } catch (e) {
                if (mine !== seq) return;
                unlock(true); // do not block people because the check is unavailable; the server re-checks on submit
                show('border-gray-300 bg-gray-50', '<p class="text-gray-600">We could not check the register right now. You can continue; your index number is verified when you submit.</p>', true);
            } finally { if (mine === seq) { btn.disabled = false; btn.textContent = 'Check'; } }
        };
        input.addEventListener('input', () => { unlock(false); clearTimeout(timer); timer = setTimeout(check, 500); });
        input.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); check(); } });
        btn.addEventListener('click', () => { clearTimeout(timer); check(); });
        if (input.value) check();
    })();

    // ---- Password: show/hide, strength, rules, match ------------------------------------------------
    (function () {
        const pw = document.getElementById('pw'), pw2 = document.getElementById('pw2'), bar = document.getElementById('pw-bar'),
              match = document.getElementById('pw-match'), rules = document.querySelectorAll('#pw-rules [data-rule]');
        if (!pw) return;
        document.querySelectorAll('[data-toggle-pw]').forEach(b => b.addEventListener('click', () => {
            const show = pw.type === 'password';
            [pw, pw2].forEach(i => i && (i.type = show ? 'text' : 'password'));
            b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            b.firstElementChild.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        }));
        const update = () => {
            const v = pw.value, ok = {len: v.length >= 8, letter: /[A-Za-z]/.test(v), digit: /\d/.test(v)};
            rules.forEach(li => { const g = ok[li.dataset.rule]; li.className = g ? 'text-green-600' : 'text-gray-500'; li.textContent = (g ? '✓ ' : '• ') + li.textContent.replace(/^[✓•] /, ''); });
            let score = Object.values(ok).filter(Boolean).length + (v.length >= 12 ? 1 : 0) + (/[^A-Za-z0-9]/.test(v) ? 1 : 0);
            bar.style.width = (v ? Math.min(score, 5) * 20 : 0) + '%';
            bar.style.background = score <= 2 ? '#ef4444' : score <= 3 ? '#f59e0b' : '#16a34a';
            pw.setCustomValidity(ok.len && ok.letter && ok.digit ? '' : 'Use at least 8 characters with a letter and a number.');
            if (pw2.value) { const same = pw.value === pw2.value; match.textContent = same ? '✓ Passwords match' : 'Passwords do not match'; match.className = 'mt-1 text-xs ' + (same ? 'text-green-600' : 'text-red-600'); pw2.setCustomValidity(same ? '' : 'Passwords do not match.'); }
            else { match.textContent = ''; pw2.setCustomValidity(''); }
        };
        pw.addEventListener('input', update); pw2.addEventListener('input', update); update();
    })();

    // Faculty-Department-Program cascading dropdowns
    const facultySelect = document.getElementById('faculty-select');
    const departmentSelect = document.getElementById('department-select');
    const programSelect = document.getElementById('program-select');
    let facultyDepartments = [];
    
    // Faculty change handler
    facultySelect.addEventListener('change', async function() {
        const selectedOption = this.options[this.selectedIndex];
        const facultyId = selectedOption.getAttribute('data-faculty-id');
        
        // Update hidden faculty ID field
        document.getElementById('faculty-id-input').value = facultyId || '';
        // The faculty decides the campus (Kumasi or Mampong); the member can still change it.
        const campus = selectedOption.getAttribute('data-campus');
        const campusSelect = document.querySelector('select[name="campus"]');
        if (campus && campusSelect) campusSelect.value = campus;
        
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
                facultyDepartments = departments;
                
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
                const addOption = (parent, prog, deptId) => {
                    const option = document.createElement('option');
                    option.value = prog.name;
                    option.setAttribute('data-program-id', prog.id);
                    option.setAttribute('data-dept-id', deptId);
                    option.textContent = prog.name;
                    parent.appendChild(option);
                };
                programs.forEach(prog => addOption(programSelect, prog, departmentId));

                // A programme is easy to look for under the wrong department (e.g. Procurement under Accounting),
                // so the faculty's other programmes are listed underneath; picking one switches the department.
                const others = facultyDepartments.filter(d => String(d.id) !== String(departmentId));
                const lists = await Promise.all(others.map(d => fetch(`/api/academic/programs/department/${d.id}`).then(r => r.json()).then(list => [d, list]).catch(() => [d, []])));
                const group = document.createElement('optgroup');
                group.label = 'Other programmes in this faculty';
                lists.forEach(([d, list]) => list.forEach(prog => addOption(group, prog, d.id)));
                if (group.children.length) programSelect.appendChild(group);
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

        // Chose a programme from another department of the faculty: move the department selection with it.
        const deptId = selectedOption.getAttribute('data-dept-id');
        if (deptId && deptId !== document.getElementById('department-id-input').value) {
            const match = [...departmentSelect.options].find(o => o.getAttribute('data-department-id') === deptId);
            if (match) {
                departmentSelect.value = match.value;
                document.getElementById('department-id-input').value = deptId;
            }
        }
    });
    
    // Trigger change event if faculty is pre-selected (for edit mode)
    if (facultySelect.value) {
        facultySelect.dispatchEvent(new Event('change'));
    }

    // Submit: native validation first (scrolls to the first problem), then lock the button against double submits.
    document.querySelector('form').addEventListener('submit', function (e) {
        if (document.getElementById('reg-rest').hasAttribute('inert')) { e.preventDefault(); document.getElementById('student-id-input').focus(); return; }
        if (!this.checkValidity()) { e.preventDefault(); this.reportValidity(); return; }
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
    });
</script>
@endpush
