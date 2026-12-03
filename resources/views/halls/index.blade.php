@extends('components.app-layout')

@section('title', 'Halls & Hostels Management')
@section('subtitle', 'Manage USTED residential facilities and alumni connections')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Enhanced Header Section -->
        <div class="relative text-center mb-12">
            <!-- Decorative Background Elements -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full opacity-20 blur-3xl"></div>
                <div class="absolute -top-5 -right-5 w-32 h-32 bg-gradient-to-br from-secondary-100 to-accent-200 rounded-full opacity-20 blur-2xl"></div>
                <div class="absolute -bottom-5 left-1/2 transform -translate-x-1/2 w-36 h-36 bg-gradient-to-br from-accent-100 to-primary-200 rounded-full opacity-20 blur-3xl"></div>
            </div>
            
            <!-- Glass-morphism Container -->
            <div class="relative backdrop-blur-sm bg-white/30 rounded-3xl p-8 shadow-xl border border-white/20">
                <!-- Large Branded Icon -->
                <div class="w-20 h-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300">
                    <i class="fas fa-home text-white text-3xl"></i>
                </div>
                
                <!-- Building Badge -->
                <div class="inline-flex items-center px-4 py-2 bg-secondary-100 text-secondary-800 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-building mr-2"></i>
                    Residential Facilities
                </div>
                
                <!-- Gradient Title -->
                <h1 class="text-4xl md:text-5xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    🏠 Halls & Hostels
                </h1>
                
                <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-6">
                    Comprehensive management of USTED residential facilities and their alumni connections
                </p>
                
                <!-- Feature Highlights -->
                <div class="flex flex-wrap justify-center gap-6 mt-8">
                    <div class="flex items-center text-primary-600">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-users text-primary-600"></i>
                        </div>
                        <span class="font-semibold">Alumni Tracking</span>
                    </div>
                    <div class="flex items-center text-secondary-600">
                        <div class="w-10 h-10 bg-secondary-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-chart-bar text-secondary-600"></i>
                        </div>
                        <span class="font-semibold">Capacity Management</span>
                    </div>
                    <div class="flex items-center text-accent-600">
                        <div class="w-10 h-10 bg-accent-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-accent-600"></i>
                        </div>
                        <span class="font-semibold">Location Directory</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Enhanced Statistics Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <!-- Total Facilities - Primary Theme -->
            <div class="group bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700 rounded-3xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 group-hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fas fa-building text-3xl group-hover:rotate-12 transition-transform duration-300"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-primary-100 text-sm font-medium uppercase tracking-wider">Total Facilities</p>
                            <p class="text-4xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['total_halls'] ?? 0 }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-primary-100">
                        <div class="flex items-center">
                            <i class="fas fa-chart-line mr-2 group-hover:animate-pulse"></i>
                            <span class="text-sm font-medium">All facilities</span>
                        </div>
                        <div class="w-3 h-3 bg-primary-300 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Active Facilities - Accent Theme -->
            <div class="group bg-gradient-to-br from-accent-500 via-accent-600 to-accent-700 rounded-3xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 group-hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fas fa-check-circle text-3xl group-hover:rotate-12 transition-transform duration-300"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-accent-100 text-sm font-medium uppercase tracking-wider">Active Facilities</p>
                            <p class="text-4xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['active_halls'] ?? 0 }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-accent-100">
                        <div class="flex items-center">
                            <i class="fas fa-power-off mr-2 group-hover:animate-pulse"></i>
                            <span class="text-sm font-medium">Currently active</span>
                        </div>
                        <div class="w-3 h-3 bg-accent-300 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Total Capacity - Secondary Theme -->
            <div class="group bg-gradient-to-br from-secondary-500 via-secondary-600 to-secondary-700 rounded-3xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 group-hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fas fa-users text-3xl group-hover:rotate-12 transition-transform duration-300"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-secondary-100 text-sm font-medium uppercase tracking-wider">Total Capacity</p>
                            <p class="text-4xl font-bold group-hover:scale-110 transition-transform duration-300">{{ number_format($stats['total_capacity'] ?? 0) }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-secondary-100">
                        <div class="flex items-center">
                            <i class="fas fa-bed mr-2 group-hover:animate-pulse"></i>
                            <span class="text-sm font-medium">Total beds</span>
                        </div>
                        <div class="w-3 h-3 bg-secondary-300 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Traditional Halls - Primary Variant -->
            <div class="group bg-gradient-to-br from-primary-400 via-primary-500 to-primary-600 rounded-3xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 group-hover:scale-110 transition-all duration-300 shadow-lg">
                            <i class="fas fa-home text-3xl group-hover:rotate-12 transition-transform duration-300"></i>
                        </div>
                        <div class="text-right">
                            <p class="text-primary-100 text-sm font-medium uppercase tracking-wider">Traditional Halls</p>
                            <p class="text-4xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['halls_by_type']['hall'] ?? 0 }}</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-primary-100">
                        <div class="flex items-center">
                            <i class="fas fa-university mr-2 group-hover:animate-pulse"></i>
                            <span class="text-sm font-medium">University halls</span>
                        </div>
                        <div class="w-3 h-3 bg-primary-300 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Type Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <!-- Hostels - Secondary Theme -->
            <div class="group bg-gradient-to-br from-secondary-500 via-secondary-600 to-secondary-700 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 transition-all duration-300">
                        <i class="fas fa-building text-2xl group-hover:scale-110 transition-transform duration-300"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-secondary-100 text-sm font-medium uppercase tracking-wide">Hostels</p>
                        <p class="text-3xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['halls_by_type']['hostel'] ?? 0 }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-secondary-100">
                    <div class="flex items-center">
                        <i class="fas fa-bed mr-2"></i>
                        <span class="text-sm font-medium">Private facilities</span>
                    </div>
                    <div class="w-2 h-2 bg-secondary-300 rounded-full animate-pulse"></div>
                </div>
            </div>

            <!-- Female Halls - Primary Theme -->
            <div class="group bg-gradient-to-br from-primary-500 via-primary-600 to-primary-700 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 transition-all duration-300">
                        <i class="fas fa-venus text-2xl group-hover:scale-110 transition-transform duration-300"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-primary-100 text-sm font-medium uppercase tracking-wide">Female Halls</p>
                        <p class="text-3xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['halls_by_gender']['female'] ?? 0 }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-primary-100">
                    <div class="flex items-center">
                        <i class="fas fa-female mr-2"></i>
                        <span class="text-sm font-medium">Female facilities</span>
                    </div>
                    <div class="w-2 h-2 bg-primary-300 rounded-full animate-pulse"></div>
                </div>
            </div>

            <!-- Male Halls - Accent Theme -->
            <div class="group bg-gradient-to-br from-accent-500 via-accent-600 to-accent-700 rounded-3xl p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:rotate-1">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-white/20 rounded-2xl backdrop-blur-sm group-hover:bg-white/30 transition-all duration-300">
                        <i class="fas fa-mars text-2xl group-hover:scale-110 transition-transform duration-300"></i>
                    </div>
                    <div class="text-right">
                        <p class="text-accent-100 text-sm font-medium uppercase tracking-wide">Male Halls</p>
                        <p class="text-3xl font-bold group-hover:scale-110 transition-transform duration-300">{{ $stats['halls_by_gender']['male'] ?? 0 }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-accent-100">
                    <div class="flex items-center">
                        <i class="fas fa-male mr-2"></i>
                        <span class="text-sm font-medium">Male facilities</span>
                    </div>
                    <div class="w-2 h-2 bg-accent-300 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>

        <!-- Enhanced Search and Filter Section -->
        <div class="backdrop-blur-sm bg-white/80 rounded-3xl shadow-xl p-8 mb-8 border border-white/20">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 mb-6">
                <div class="space-y-3">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-primary-600 to-primary-800 rounded-2xl flex items-center justify-center shadow-xl">
                            <i class="fas fa-search text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Facilities Directory</h2>
                            <p class="text-gray-600 text-lg mt-1">Search and manage halls and hostels</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('halls.create') }}" class="px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-semibold rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Add Facility
                    </a>
                    <button class="px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>
            
            <!-- Enhanced Search Form -->
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by name..."
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white">
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-building text-gray-400"></i>
                    </div>
                    <select name="type" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500 bg-white">
                        <option value="">All Types</option>
                        <option value="hall" {{ request('type') == 'hall' ? 'selected' : '' }}>Halls</option>
                        <option value="hostel" {{ request('type') == 'hostel' ? 'selected' : '' }}>Hostels</option>
                    </select>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-venus-mars text-gray-400"></i>
                    </div>
                    <select name="gender" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-accent-500 focus:border-accent-500 bg-white">
                        <option value="">All Genders</option>
                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="mixed" {{ request('gender') == 'mixed' ? 'selected' : '' }}>Mixed</option>
                    </select>
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-toggle-on text-gray-400"></i>
                    </div>
                    <select name="status" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-primary-600 to-secondary-600 text-white font-semibold rounded-xl hover:from-primary-700 hover:to-secondary-700 transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Enhanced Halls Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($halls as $hall)
                <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:scale-105 border border-white/20">
                    <!-- Enhanced Hall Image -->
                    <div class="h-48 bg-gradient-to-br from-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-400 via-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-500 to-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-600 relative">
                        @if($hall->photo_path)
                            <img src="{{ Storage::url($hall->photo_path) }}" alt="{{ $hall->name }}" class="w-full h-full object-cover object-top">
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 bg-white/90 text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-600 rounded-full text-sm font-semibold backdrop-blur-sm">
                                {{ ucfirst($hall->type) }}
                            </span>
                        </div>
                        <div class="absolute top-4 right-4">
                            <span class="px-3 py-1 bg-{{ $hall->is_active ? 'accent' : 'red' }}-500 text-white rounded-full text-sm font-semibold backdrop-blur-sm">
                                {{ $hall->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="absolute bottom-4 left-4">
                            <div class="flex items-center text-white backdrop-blur-sm bg-black/20 rounded-full px-3 py-1">
                                <i class="fas fa-{{ $hall->gender == 'male' ? 'mars' : ($hall->gender == 'female' ? 'venus' : 'venus-mars') }} mr-2"></i>
                                <span class="text-sm font-medium">{{ ucfirst($hall->gender) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Hall Content -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-primary-600 transition-colors">{{ $hall->name }}</h3>
                                <p class="text-gray-600 text-sm flex items-center">
                                    <i class="fas fa-map-marker-alt text-primary-500 mr-1"></i>
                                    {{ $hall->location }}
                                </p>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-600">
                                    {{ $hall->alumni_count }}
                                </div>
                                <div class="text-xs text-gray-500">Alumni</div>
                            </div>
                        </div>

                        @if($hall->description)
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $hall->description }}</p>
                        @endif

                        <!-- Enhanced Capacity Info -->
                        <div class="flex items-center justify-between mb-4 p-3 bg-gradient-to-r from-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-50 to-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-100 rounded-xl border border-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-200">
                            <div class="flex items-center">
                                <i class="fas fa-users text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-500 mr-2"></i>
                                <span class="text-sm text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-700 font-medium">Capacity: {{ number_format($hall->capacity) }}</span>
                            </div>
                            @if($hall->year_established)
                                <div class="flex items-center">
                                    <i class="fas fa-calendar text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-500 mr-2"></i>
                                    <span class="text-sm text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-700 font-medium">Est. {{ $hall->year_established }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Enhanced Facilities -->
                        @if($hall->facilities && count($hall->facilities) > 0)
                            <div class="mb-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_slice($hall->facilities, 0, 3) as $facility)
                                        <span class="px-2 py-1 bg-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-100 text-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-700 rounded-lg text-xs font-medium">{{ $facility }}</span>
                                    @endforeach
                                    @if(count($hall->facilities) > 3)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs">+{{ count($hall->facilities) - 3 }} more</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Enhanced Actions -->
                        <div class="flex gap-2">
                            <a href="{{ route('halls.show', $hall) }}" class="flex-1 px-4 py-2 bg-gradient-to-r from-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-600 to-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-700 text-white text-center rounded-xl hover:from-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-700 hover:to-{{ $hall->type == 'hall' ? 'primary' : 'secondary' }}-800 transition-all duration-200 text-sm font-semibold shadow-lg hover:shadow-xl">
                                <i class="fas fa-eye mr-2"></i>View Details
                            </a>
                            <a href="{{ route('halls.edit', $hall) }}" class="px-4 py-2 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 rounded-xl hover:from-gray-200 hover:to-gray-300 transition-all duration-200 shadow-md hover:shadow-lg">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Enhanced Empty State -->
                <div class="col-span-full text-center py-12">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary-100 to-primary-200 rounded-full flex items-center justify-center mx-auto mb-6 shadow-xl">
                        <i class="fas fa-home text-primary-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No facilities found</h3>
                    <p class="text-gray-600 mb-6">No halls or hostels match your current filters.</p>
                    <a href="{{ route('halls.create') }}" class="px-6 py-3 bg-gradient-to-r from-accent-600 to-accent-800 text-white font-semibold rounded-xl hover:from-accent-700 hover:to-accent-900 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus mr-2"></i>Add First Facility
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Enhanced Pagination -->
        @if($halls->hasPages())
            <div class="flex justify-center mt-12">
                <div class="backdrop-blur-sm bg-white/80 rounded-2xl p-4 shadow-lg border border-white/20">
                    {{ $halls->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
