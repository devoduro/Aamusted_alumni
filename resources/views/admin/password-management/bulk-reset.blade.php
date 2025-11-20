@extends('components.app-layout')

@section('title', 'Bulk Password Reset')
@section('subtitle', 'Reset passwords for multiple members at once')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-white to-blue-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-8">
            <a href="{{ route('admin.password-management.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-800 mb-4">
                <i class="fas fa-arrow-left mr-2"></i>Back to Password Management
            </a>
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-blue-600 rounded-full mb-4 shadow-lg">
                <i class="fas fa-users-cog text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Bulk Password Reset</h1>
            <p class="text-gray-600">Reset passwords for multiple members at once</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg">
                <div class="flex">
                    <i class="fas fa-check-circle text-green-500 mr-3 mt-0.5"></i>
                    <p class="text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
                    <div>
                        <p class="font-semibold text-red-700 mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside text-red-600 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Warning Alert -->
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-r-lg">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-yellow-600 mr-3 mt-0.5"></i>
                <p class="text-sm text-yellow-800">
                    <strong>Warning:</strong> This will reset passwords for all selected members. They will receive new passwords via your chosen notification method.
                </p>
            </div>
        </div>

        <!-- Bulk Reset Form -->
        <form action="{{ route('admin.password-management.bulk-reset.process') }}" method="POST" class="bg-white rounded-xl shadow-sm p-6">
            @csrf

            <!-- Filter Type Selection -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-900 mb-3">
                    <i class="fas fa-filter text-purple-600 mr-2"></i>Step 1: Select Members By
                </label>
                <select name="filter_type" id="filter_type" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-100 focus:border-purple-500 text-lg" required>
                    <option value="">Choose how to select members...</option>
                    <option value="all">✓ All Active Members</option>
                    <option value="faculty">🏛️ By Faculty</option>
                    <option value="department">🏢 By Department</option>
                    <option value="program">📚 By Program</option>
                    <option value="graduation_year">🎓 By Graduation Year</option>
                </select>
            </div>

            <!-- Faculty Filter -->
            <div id="faculty_filter" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Faculty</label>
                <select name="faculty_id" id="faculty_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-100 focus:border-purple-500" disabled>
                    <option value="">Choose faculty...</option>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Department Filter -->
            <div id="department_filter" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Department</label>
                <select name="department_id" id="department_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-100 focus:border-purple-500" disabled>
                    <option value="">Choose department...</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }} ({{ $department->faculty->name ?? 'N/A' }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Program Filter -->
            <div id="program_filter" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Select Program</label>
                <select name="academic_program_id" id="academic_program_id" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-100 focus:border-purple-500" disabled>
                    <option value="">Choose program...</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->department->name ?? 'N/A' }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Graduation Year Filter -->
            <div id="graduation_year_filter" class="mb-6 hidden">
                <label class="block text-sm font-medium text-gray-700 mb-2">Graduation Year</label>
                <input type="number" name="graduation_year" id="graduation_year" min="1990" max="{{ date('Y') + 5 }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-purple-100 focus:border-purple-500" placeholder="e.g., 2020" disabled>
            </div>

            <!-- Notification Method -->
            <div class="mb-6 bg-blue-50 p-6 rounded-xl border border-blue-200">
                <label class="block text-sm font-semibold text-gray-900 mb-3">
                    <i class="fas fa-bell text-blue-600 mr-2"></i>Step 2: How to Notify Members <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <label class="flex items-center p-4 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:shadow-md transition-all">
                        <input type="radio" name="notification_method" value="email" class="mr-3 w-4 h-4 text-blue-600" required checked>
                        <div class="text-center w-full">
                            <i class="fas fa-envelope text-blue-600 text-xl mb-1 block"></i>
                            <span class="font-medium text-sm">Email</span>
                        </div>
                    </label>
                    <label class="flex items-center p-4 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-green-500 hover:shadow-md transition-all">
                        <input type="radio" name="notification_method" value="sms" class="mr-3 w-4 h-4 text-green-600">
                        <div class="text-center w-full">
                            <i class="fas fa-sms text-green-600 text-xl mb-1 block"></i>
                            <span class="font-medium text-sm">SMS</span>
                        </div>
                    </label>
                    <label class="flex items-center p-4 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-purple-500 hover:shadow-md transition-all">
                        <input type="radio" name="notification_method" value="both" class="mr-3 w-4 h-4 text-purple-600">
                        <div class="text-center w-full">
                            <i class="fas fa-paper-plane text-purple-600 text-xl mb-1 block"></i>
                            <span class="font-medium text-sm">Both</span>
                        </div>
                    </label>
                    <label class="flex items-center p-4 bg-white border-2 border-gray-200 rounded-xl cursor-pointer hover:border-gray-400 hover:shadow-md transition-all">
                        <input type="radio" name="notification_method" value="none" class="mr-3 w-4 h-4 text-gray-600">
                        <div class="text-center w-full">
                            <i class="fas fa-ban text-gray-600 text-xl mb-1 block"></i>
                            <span class="font-medium text-sm">None</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-transparent" placeholder="Add any notes about this bulk reset..."></textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-between items-center gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.password-management.index') }}" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold rounded-xl hover:from-purple-700 hover:to-blue-700 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                    <i class="fas fa-check-circle mr-2"></i>Reset Passwords Now
                </button>
            </div>
        </form>

    </div>
</div>

<script>
document.getElementById('filter_type').addEventListener('change', function() {
    // Hide all filters and disable inputs
    document.getElementById('faculty_filter').classList.add('hidden');
    document.getElementById('department_filter').classList.add('hidden');
    document.getElementById('program_filter').classList.add('hidden');
    document.getElementById('graduation_year_filter').classList.add('hidden');
    
    document.getElementById('faculty_id').disabled = true;
    document.getElementById('department_id').disabled = true;
    document.getElementById('academic_program_id').disabled = true;
    document.getElementById('graduation_year').disabled = true;
    
    // Show selected filter and enable its input
    const filterType = this.value;
    if (filterType === 'faculty') {
        document.getElementById('faculty_filter').classList.remove('hidden');
        document.getElementById('faculty_id').disabled = false;
    } else if (filterType === 'department') {
        document.getElementById('department_filter').classList.remove('hidden');
        document.getElementById('department_id').disabled = false;
    } else if (filterType === 'program') {
        document.getElementById('program_filter').classList.remove('hidden');
        document.getElementById('academic_program_id').disabled = false;
    } else if (filterType === 'graduation_year') {
        document.getElementById('graduation_year_filter').classList.remove('hidden');
        document.getElementById('graduation_year').disabled = false;
    }
});
</script>
@endsection
