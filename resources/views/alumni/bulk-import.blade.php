@extends('components.app-layout')

@section('title', 'Bulk Alumni Import')
@section('subtitle', 'Import multiple alumni records from Excel/CSV file')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Enhanced Header Section -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-8 border border-white/50">
            <div class="text-center">
                <div class="relative inline-block mb-6">
                    <div class="w-20 h-20 bg-gradient-to-r from-primary-600 to-primary-800 rounded-3xl flex items-center justify-center shadow-2xl transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                        <i class="fas fa-file-upload text-white text-3xl"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-accent-500 to-accent-600 rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-users text-white text-sm"></i>
                    </div>
                </div>
                <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Bulk Alumni Import</h1>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto mb-6">
                    Efficiently register multiple alumni at once using Excel or CSV files. Streamline your alumni database management with our bulk import system.
                </p>
                <div class="flex items-center justify-center space-x-8">
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-file-excel mr-2 text-accent-500"></i>
                        Excel & CSV Support
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-shield-check mr-2 text-primary-500"></i>
                        Auto Verification & Activation
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-chart-line mr-2 text-secondary-500"></i>
                        Bulk Processing
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Success/Error Messages -->
        @if(session('success'))
            <div class="mb-8 bg-accent-50 border-2 border-accent-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-check-circle text-accent-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-accent-800 mb-1">Import Successful!</h3>
                        <p class="text-accent-700">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 bg-red-50 border-2 border-red-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-circle text-red-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-red-800 mb-1">Import Failed!</h3>
                        <p class="text-red-700 mb-2">{{ session('error') }}</p>
                        @if(session('errors'))
                            <ul class="mt-3 text-sm text-red-700 space-y-1">
                                @foreach(session('errors') as $error)
                                    <li class="flex items-center">
                                        <i class="fas fa-times-circle mr-2 text-red-500"></i>
                                        {{ $error }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Enhanced Upload Form -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                        <i class="fas fa-upload text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Upload Alumni Data</h2>
                        <p class="text-gray-600">Select your Excel or CSV file to begin import</p>
                    </div>
                </div>

                <form action="{{ route('alumni.bulk-import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <!-- File Upload -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Select Excel/CSV File *
                        </label>
                        <div class="mt-1 flex justify-center px-8 pt-8 pb-8 border-2 border-gray-300 border-dashed rounded-2xl hover:border-primary-400 hover:bg-primary-50/50 transition-all duration-200">
                            <div class="space-y-4 text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-accent-100 to-accent-200 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-file-excel text-3xl text-accent-600"></i>
                                </div>
                                <div class="flex text-lg text-gray-600">
                                    <label for="excel_file" class="relative cursor-pointer bg-white rounded-xl font-semibold text-primary-600 hover:text-primary-700 focus-within:outline-none focus-within:ring-4 focus-within:ring-primary-100 px-4 py-2 shadow-sm border border-primary-200">
                                        <span>Choose File</span>
                                        <input id="excel_file" name="excel_file" type="file" accept=".xlsx,.xls,.csv" class="sr-only" required>
                                    </label>
                                    <p class="pl-3 self-center">or drag and drop here</p>
                                </div>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-2 text-secondary-500"></i>
                                    Excel (.xlsx, .xls) or CSV files up to 10MB
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Submit Button -->
                    <button type="submit" class="w-full relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-700 rounded-2xl"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 via-secondary-500 to-primary-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative px-8 py-4 text-white font-bold text-lg flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-upload text-sm"></i>
                            </div>
                            Import Alumni Data
                        </div>
                    </button>
                </form>
            </div>

            <!-- Instructions & Template -->
            <div class="space-y-6">
                
                <!-- Enhanced Download Template -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-accent-500 to-accent-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                            <i class="fas fa-download text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Download Template</h2>
                            <p class="text-gray-600">Get the formatted Excel template</p>
                        </div>
                    </div>
                    
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Download our pre-formatted Excel template with sample data and all required column headers. This ensures your import will be successful.
                    </p>
                    
                    <a href="{{ route('alumni.download-template') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-200 shadow-lg hover:shadow-xl font-semibold">
                        <i class="fas fa-file-excel mr-3"></i>
                        Download Excel Template
                    </a>
                </div>

                <!-- Enhanced Instructions -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                            <i class="fas fa-list-check text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Import Instructions</h2>
                            <p class="text-gray-600">Follow these steps for successful import</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start p-4 bg-primary-50 rounded-2xl border border-primary-200">
                            <div class="w-8 h-8 bg-primary-500 text-white text-sm font-bold rounded-xl flex items-center justify-center mr-4 mt-0.5">1</div>
                            <p class="text-gray-700 font-medium">Download the template file and fill in your alumni data using Excel or CSV format</p>
                        </div>
                        <div class="flex items-start p-4 bg-secondary-50 rounded-2xl border border-secondary-200">
                            <div class="w-8 h-8 bg-secondary-500 text-white text-sm font-bold rounded-xl flex items-center justify-center mr-4 mt-0.5">2</div>
                            <p class="text-gray-700 font-medium">Ensure all required fields are filled: first_name, last_name, student_id, graduation_year. Use faculty_id, department_id, academic_program_id for proper linking: the department must belong to the faculty and the program to the department. Imported members must set a new password at first login.</p>
                        </div>
                        <div class="flex items-start p-4 bg-accent-50 rounded-2xl border border-accent-200">
                            <div class="w-8 h-8 bg-accent-500 text-white text-sm font-bold rounded-xl flex items-center justify-center mr-4 mt-0.5">3</div>
                            <p class="text-gray-700 font-medium">Verify that email addresses and student IDs are unique across all records</p>
                        </div>
                        <div class="flex items-start p-4 bg-primary-50 rounded-2xl border border-primary-200">
                            <div class="w-8 h-8 bg-primary-500 text-white text-sm font-bold rounded-xl flex items-center justify-center mr-4 mt-0.5">4</div>
                            <p class="text-gray-700 font-medium">Upload the file and monitor the import progress until completion</p>
                        </div>
                        <div class="flex items-start p-4 bg-secondary-50 rounded-2xl border border-secondary-200">
                            <div class="w-8 h-8 bg-secondary-500 text-white text-sm font-bold rounded-xl flex items-center justify-center mr-4 mt-0.5">5</div>
                            <p class="text-gray-700 font-medium">All imported alumni will be automatically verified and activated in the system</p>
                        </div>
                    </div>
                </div>

                <!-- Enhanced Supported Fields -->
                <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                            <i class="fas fa-table-columns text-white text-lg"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Supported Fields</h2>
                            <p class="text-gray-600">Required and optional data columns</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-red-50 rounded-2xl p-6 border border-red-200">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-asterisk text-red-600 mr-2"></i>
                                <span class="text-red-800 font-bold text-lg">Required Fields</span>
                            </div>
                            <div class="space-y-2 text-sm">
                                <p class="flex items-center"><i class="fas fa-user mr-2 text-red-500"></i>first_name, last_name</p>
                                <p class="flex items-center"><i class="fas fa-id-card mr-2 text-red-500"></i>student_id (must be unique)</p>
                                <p class="flex items-center"><i class="fas fa-graduation-cap mr-2 text-red-500"></i>graduation_year</p>
                            </div>
                        </div>
                        <div class="bg-accent-50 rounded-2xl p-6 border border-accent-200">
                            <div class="flex items-center mb-4">
                                <i class="fas fa-plus-circle text-accent-600 mr-2"></i>
                                <span class="text-accent-800 font-bold text-lg">Optional Fields</span>
                            </div>
                            <div class="space-y-2 text-sm">
                                <p class="flex items-center"><i class="fas fa-user mr-2 text-accent-500"></i>middle_name, email, phone</p>
                                <p class="flex items-center"><i class="fas fa-university mr-2 text-accent-500"></i>faculty_id, department_id, academic_program_id</p>
                                <p class="flex items-center"><i class="fas fa-home mr-2 text-accent-500"></i>hall_residence, cgpa, class_of_degree</p>
                                <p class="flex items-center"><i class="fas fa-briefcase mr-2 text-accent-500"></i>current_position, employer, industry</p>
                                <p class="flex items-center"><i class="fas fa-map-marker-alt mr-2 text-accent-500"></i>city, country</p>
                                <p class="flex items-center"><i class="fas fa-linkedin mr-2 text-accent-500"></i>linkedin_profile</p>
                                <p class="flex items-center"><i class="fas fa-tags mr-2 text-accent-500"></i>skills (comma-separated)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Important Note about Foreign Keys -->
                    <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-2xl">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-600 text-xl mr-3 mt-1"></i>
                            <div>
                                <h3 class="text-blue-900 font-bold text-lg mb-2">How to Use Faculty, Department & Program IDs</h3>
                                <div class="text-blue-800 space-y-2 text-sm">
                                    <p><strong>Required:</strong> Use the ID numbers for proper data linking:</p>
                                    <ul class="list-disc ml-5 space-y-1">
                                        <li><strong>faculty_id:</strong> Get from the ID Reference Guide below (blue section)</li>
                                        <li><strong>department_id:</strong> Get from the ID Reference Guide below (green section)</li>
                                        <li><strong>academic_program_id:</strong> Get from the ID Reference Guide below (purple section)</li>
                                    </ul>
                                    <p class="mt-2 text-blue-700 italic">💡 Tip: Scroll down to the "ID Reference Guide" section to see all available IDs!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ID Reference Tables -->
        <div class="mt-8 bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                    <i class="fas fa-hashtag text-white text-lg"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">ID Reference Guide</h2>
                    <p class="text-gray-600">Active records only. Use these IDs for faculty_id, department_id and academic_program_id, and these exact names for hall_residence.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Faculties -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border-2 border-blue-200">
                    <h3 class="text-lg font-bold text-blue-900 mb-4 flex items-center">
                        <i class="fas fa-university mr-2"></i>Faculties
                    </h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($faculties as $faculty)
                            <div class="bg-white rounded-lg p-3 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-700">{{ $faculty->name }}</span>
                                    <span class="px-3 py-1 bg-blue-600 text-white text-xs font-bold rounded-full">ID: {{ $faculty->id }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Departments -->
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border-2 border-green-200">
                    <h3 class="text-lg font-bold text-green-900 mb-4 flex items-center">
                        <i class="fas fa-building mr-2"></i>Departments
                    </h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($departments as $department)
                            <div class="bg-white rounded-lg p-3 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-semibold text-gray-700">{{ $department->name }}</span>
                                    <span class="px-3 py-1 bg-green-600 text-white text-xs font-bold rounded-full">ID: {{ $department->id }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $department->faculty->name ?? 'N/A' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Programs -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 border-2 border-purple-200">
                    <h3 class="text-lg font-bold text-purple-900 mb-4 flex items-center">
                        <i class="fas fa-graduation-cap mr-2"></i>Academic Programs
                    </h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @foreach($programs as $program)
                            <div class="bg-white rounded-lg p-3 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-semibold text-gray-700">{{ $program->name }}</span>
                                    <span class="px-3 py-1 bg-purple-600 text-white text-xs font-bold rounded-full">ID: {{ $program->id }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $program->department->name ?? 'N/A' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border-2 border-amber-200 bg-gradient-to-br from-amber-50 to-orange-50 p-6">
                <h3 class="mb-3 flex items-center text-lg font-bold text-amber-900"><i class="fas fa-home mr-2"></i>Halls of Residence <span class="ml-2 text-sm font-normal text-amber-700">(hall_residence column, optional)</span></h3>
                <div class="flex flex-wrap gap-2">
                    @forelse($halls as $hall)<span class="rounded-full bg-white px-3 py-1 text-sm font-semibold text-gray-700 shadow-sm">{{ $hall }}</span>@empty<span class="text-sm text-gray-500">No halls set up yet.</span>@endforelse
                </div>
            </div>

            <div class="mt-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-2xl">
                <div class="flex items-start">
                    <i class="fas fa-lightbulb text-yellow-600 text-lg mr-3 mt-1"></i>
                    <div class="text-sm text-yellow-800">
                        <p class="font-semibold mb-1">💡 How to Use These IDs:</p>
                        <ul class="list-disc ml-5 space-y-1">
                            <li>Copy the ID number from the badge next to each item</li>
                            <li>Paste it into the corresponding column in your Excel file (faculty_id, department_id, or academic_program_id)</li>
                            <li>Make sure the IDs match correctly (e.g., department_id should belong to the selected faculty_id)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Back Navigation -->
        <div class="mt-12 text-center">
            <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-white/50 p-6 inline-block">
                <a href="{{ route('alumni.register') }}" class="inline-flex items-center px-6 py-3 text-primary-600 hover:text-primary-700 font-semibold hover:bg-primary-50 rounded-xl transition-all duration-200">
                    <i class="fas fa-arrow-left mr-3"></i>
                    Back to Individual Registration
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// File upload preview
document.getElementById('excel_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const label = e.target.closest('label');
        const span = label.querySelector('span');
        span.textContent = file.name;
    }
});

// Drag and drop functionality
const dropZone = document.querySelector('.border-dashed');
const fileInput = document.getElementById('excel_file');

dropZone.addEventListener('dragover', function(e) {
    e.preventDefault();
    dropZone.classList.add('border-primary-400', 'bg-primary-50');
});

dropZone.addEventListener('dragleave', function(e) {
    e.preventDefault();
    dropZone.classList.remove('border-primary-400', 'bg-primary-50');
});

dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.classList.remove('border-primary-400', 'bg-primary-50');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        fileInput.files = files;
        const label = fileInput.closest('label');
        const span = label.querySelector('span');
        span.textContent = files[0].name;
    }
});
</script>
@endsection
