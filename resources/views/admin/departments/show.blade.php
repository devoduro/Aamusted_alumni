@extends('components.app-layout')

@section('title', 'Department Details')
@section('subtitle', $department->name)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <a href="{{ route('admin.departments.index') }}" class="text-cyan-600 hover:text-cyan-800">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-900">{{ $department->name }}</h1>
                    </div>
                    <p class="text-gray-600">Department Code: <span class="font-semibold">{{ $department->code }}</span></p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('admin.departments.edit', $department) }}" class="px-6 py-3 bg-cyan-600 text-white font-semibold rounded-xl hover:bg-cyan-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>Edit Department
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Programs</p>
                        <p class="text-3xl font-bold mt-2">{{ $totalPrograms }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-book-open text-2xl"></i>
                    </div>
                </div>
            </div>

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

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Active Programs</p>
                        <p class="text-3xl font-bold mt-2">{{ $activePrograms }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Status</p>
                        <p class="text-xl font-bold mt-2">{{ $department->is_active ? 'Active' : 'Inactive' }}</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <i class="fas fa-{{ $department->is_active ? 'toggle-on' : 'toggle-off' }} text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Department Information -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-info-circle text-cyan-600 mr-3"></i>
                        Department Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Department Name</label>
                            <p class="text-gray-900 font-semibold">{{ $department->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Department Code</label>
                            <p class="text-gray-900 font-semibold">{{ $department->code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Faculty</label>
                            <p class="text-gray-900 font-semibold">{{ $department->faculty->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Campus</label>
                            <p class="text-gray-900 font-semibold">
                                @if($department->faculty && $department->faculty->campus)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $department->faculty->campus == 'Kumasi' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800' }}">
                                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $department->faculty->campus }}
                                    </span>
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Head of Department</label>
                            <p class="text-gray-900 font-semibold">{{ $department->head_of_department ?? 'Not Assigned' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                            @if($department->is_active)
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
                    
                    @if($department->description)
                        <div class="mt-6">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Description</label>
                            <p class="text-gray-700 leading-relaxed">{{ $department->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Contact Information -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-address-book text-cyan-600 mr-3"></i>
                        Contact Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Email</label>
                            <p class="text-gray-900">
                                @if($department->contact_email)
                                    <a href="mailto:{{ $department->contact_email }}" class="text-cyan-600 hover:text-cyan-800">
                                        <i class="fas fa-envelope mr-2"></i>{{ $department->contact_email }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Phone</label>
                            <p class="text-gray-900">
                                @if($department->contact_phone)
                                    <a href="tel:{{ $department->contact_phone }}" class="text-cyan-600 hover:text-cyan-800">
                                        <i class="fas fa-phone mr-2"></i>{{ $department->contact_phone }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Not provided</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Programs List -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center justify-between">
                        <span>
                            <i class="fas fa-book-open text-cyan-600 mr-3"></i>
                            Academic Programs ({{ $department->programs->count() }})
                        </span>
                        <a href="{{ route('admin.academic-programs.create', ['department_id' => $department->id]) }}" class="text-sm px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700">
                            <i class="fas fa-plus mr-2"></i>Add Program
                        </a>
                    </h2>
                    
                    @if($department->programs->count() > 0)
                        <div class="space-y-3">
                            @foreach($department->programs as $program)
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-cyan-300 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900">{{ $program->name }}</h3>
                                            <div class="flex items-center gap-4 mt-2">
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-code mr-1"></i>{{ $program->code }}
                                                </span>
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                    @if($program->degree_type == 'Bachelor') bg-blue-100 text-blue-800
                                                    @elseif($program->degree_type == 'Master') bg-purple-100 text-purple-800
                                                    @elseif($program->degree_type == 'PhD') bg-red-100 text-red-800
                                                    @else bg-gray-100 text-gray-800
                                                    @endif">
                                                    {{ $program->degree_type }}
                                                </span>
                                                <span class="text-sm text-gray-600">
                                                    <i class="fas fa-clock mr-1"></i>{{ $program->duration_years }} years
                                                </span>
                                            </div>
                                        </div>
                                        <a href="{{ route('admin.academic-programs.show', $program) }}" class="text-cyan-600 hover:text-cyan-800">
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-book-open text-gray-300 text-4xl mb-3"></i>
                            <p class="text-gray-500">No programs added yet</p>
                            <a href="{{ route('admin.academic-programs.create', ['department_id' => $department->id]) }}" class="mt-3 inline-block text-cyan-600 hover:text-cyan-800">
                                <i class="fas fa-plus mr-2"></i>Add your first program
                            </a>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <div class="space-y-3">
                        <a href="{{ route('admin.departments.edit', $department) }}" class="block w-full px-4 py-3 bg-cyan-50 text-cyan-700 rounded-lg hover:bg-cyan-100 transition-colors text-center font-medium">
                            <i class="fas fa-edit mr-2"></i>Edit Department
                        </a>
                        <a href="{{ route('admin.academic-programs.create', ['department_id' => $department->id]) }}" class="block w-full px-4 py-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors text-center font-medium">
                            <i class="fas fa-plus mr-2"></i>Add Program
                        </a>
                        <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this department? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="block w-full px-4 py-3 bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-colors text-center font-medium">
                                <i class="fas fa-trash mr-2"></i>Delete Department
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Timestamps -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Record Information</h2>
                    <div class="space-y-3 text-sm">
                        <div>
                            <label class="block text-gray-500 mb-1">Created At</label>
                            <p class="text-gray-900">{{ $department->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-500 mb-1">Last Updated</label>
                            <p class="text-gray-900">{{ $department->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                        @if($department->deleted_at)
                            <div>
                                <label class="block text-gray-500 mb-1">Deleted At</label>
                                <p class="text-red-600">{{ $department->deleted_at->format('M d, Y h:i A') }}</p>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
