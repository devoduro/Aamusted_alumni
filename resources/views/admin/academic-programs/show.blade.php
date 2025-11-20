@extends('components.app-layout')

@section('title', 'Program Details')
@section('subtitle', $program->name)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('admin.academic-programs.index') }}" class="text-teal-600 hover:text-teal-800">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $program->name }}</h1>
                    </div>
                    <p class="text-gray-600">Program Code: <span class="font-semibold">{{ $program->code }}</span></p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.academic-programs.edit', $program) }}" class="px-6 py-3 bg-teal-600 text-white font-semibold rounded-xl hover:bg-teal-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>Edit Program
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Total Alumni</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalAlumni }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-user-graduate text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Duration</p>
                        <p class="text-3xl font-bold mt-2">{{ $program->duration_years }} <span class="text-lg">years</span></p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Degree Type</p>
                        <p class="text-xl font-bold mt-2">{{ $program->degree_type }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Status</p>
                        <p class="text-xl font-bold mt-2">{{ $program->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-{{ $program->is_active ? 'toggle-on' : 'toggle-off' }} text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Program Information -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-teal-600 mr-3"></i>
                        Program Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Program Name</label>
                            <p class="text-gray-900 font-semibold">{{ $program->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Program Code</label>
                            <p class="text-gray-900 font-semibold">{{ $program->code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Department</label>
                            <p class="text-gray-900 font-semibold">
                                <a href="{{ route('admin.departments.show', $program->department) }}" class="text-teal-600 hover:text-teal-800">
                                    {{ $program->department->name ?? 'N/A' }}
                                </a>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Faculty</label>
                            <p class="text-gray-900 font-semibold">
                                @if($program->department && $program->department->faculty)
                                    <a href="{{ route('admin.faculties.show', $program->department->faculty) }}" class="text-teal-600 hover:text-teal-800">
                                        {{ $program->department->faculty->name }}
                                    </a>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Degree Type</label>
                            <p>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    @if($program->degree_type == 'Bachelor') bg-blue-100 text-blue-800
                                    @elseif($program->degree_type == 'Master') bg-purple-100 text-purple-800
                                    @elseif($program->degree_type == 'PhD') bg-red-100 text-red-800
                                    @elseif($program->degree_type == 'Diploma') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $program->degree_type }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Duration</label>
                            <p class="text-gray-900 font-semibold">
                                <i class="fas fa-clock text-teal-600 mr-1"></i>{{ $program->duration_years }} years
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                            @if($program->is_active)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Active
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    @if($program->description)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                            <p class="text-gray-700 leading-relaxed">{{ $program->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Alumni Statistics -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center justify-between">
                        <span>
                            <i class="fas fa-users text-teal-600 mr-3"></i>
                            Alumni Statistics
                        </span>
                    </h2>
                    
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4">
                            <p class="text-sm text-blue-600 font-medium">Total Alumni</p>
                            <p class="text-2xl font-bold text-blue-900 mt-1">{{ $totalAlumni }}</p>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4">
                            <p class="text-sm text-green-600 font-medium">Verified</p>
                            <p class="text-2xl font-bold text-green-900 mt-1">{{ $verifiedAlumni }}</p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4">
                            <p class="text-sm text-purple-600 font-medium">Pending</p>
                            <p class="text-2xl font-bold text-purple-900 mt-1">{{ $totalAlumni - $verifiedAlumni }}</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.academic-programs.edit', $program) }}" class="block w-full px-4 py-3 bg-teal-50 text-teal-700 rounded-lg hover:bg-teal-100 transition-colors text-center font-medium">
                            <i class="fas fa-edit mr-2"></i>Edit Program
                        </a>
                        <a href="{{ route('admin.departments.show', $program->department) }}" class="block w-full px-4 py-3 bg-cyan-50 text-cyan-700 rounded-lg hover:bg-cyan-100 transition-colors text-center font-medium">
                            <i class="fas fa-building mr-2"></i>View Department
                        </a>
                        <form action="{{ route('admin.academic-programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this program? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full px-4 py-3 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors text-center font-medium">
                                <i class="fas fa-trash mr-2"></i>Delete Program
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Program Hierarchy -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Program Hierarchy</h2>
                    <div class="space-y-3">
                        @if($program->department && $program->department->faculty)
                            <div class="flex items-start gap-3">
                                <i class="fas fa-university text-indigo-600 mt-1"></i>
                                <div>
                                    <p class="text-xs text-gray-500">Faculty</p>
                                    <a href="{{ route('admin.faculties.show', $program->department->faculty) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                        {{ $program->department->faculty->name }}
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if($program->department)
                            <div class="flex items-start gap-3">
                                <i class="fas fa-building text-cyan-600 mt-1"></i>
                                <div>
                                    <p class="text-xs text-gray-500">Department</p>
                                    <a href="{{ route('admin.departments.show', $program->department) }}" class="text-sm font-medium text-cyan-600 hover:text-cyan-800">
                                        {{ $program->department->name }}
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        <div class="flex items-start gap-3">
                            <i class="fas fa-book-open text-teal-600 mt-1"></i>
                            <div>
                                <p class="text-xs text-gray-500">Program</p>
                                <p class="text-sm font-medium text-teal-600">
                                    {{ $program->name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Record Information</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <label class="block text-gray-500 mb-1">Created At</label>
                            <p class="text-gray-900">{{ $program->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-500 mb-1">Last Updated</label>
                            <p class="text-gray-900">{{ $program->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                        @if($program->deleted_at)
                            <div>
                                <label class="block text-gray-500 mb-1">Deleted At</label>
                                <p class="text-red-600">{{ $program->deleted_at->format('M d, Y h:i A') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
