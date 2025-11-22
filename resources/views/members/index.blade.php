@extends('components.app-layout')

@section('title', 'Alumni Management')
@section('subtitle', 'Manage AAMUSTED alumni and their information')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        
        <!-- Hero Section -->
        <div class="text-center mb-16">
            <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-8 shadow-2xl p-3">
                <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo" class="w-full h-full object-contain">
            </div>
            <h1 class="text-5xl lg:text-6xl font-bold bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-800 bg-clip-text text-transparent mb-6">
                🎓 Alumni Management
            </h1>
            <p class="text-xl lg:text-2xl text-gray-600 max-w-3xl mx-auto mb-8">
                Manage and connect with {{ number_format($stats['total_alumni'] ?? 0) }} AAMUSTED alumni. 
                Comprehensive management platform for our alumni network.
            </p>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-shadow">
                    <div class="text-3xl font-bold text-primary-600">{{ number_format($stats['total_alumni'] ?? 0) }}</div>
                    <div class="text-sm text-gray-600">Total Alumni</div>
                </div>
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-shadow">
                    <div class="text-3xl font-bold text-accent-600">{{ number_format($stats['verified_alumni'] ?? 0) }}</div>
                    <div class="text-sm text-gray-600">Verified Alumni</div>
                </div>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('members.index', ['verification' => 'pending']) }}" class="bg-gradient-to-br from-yellow-50 to-orange-50 backdrop-blur-sm rounded-2xl p-6 shadow-lg border-2 border-yellow-300 hover:shadow-xl transition-all hover:scale-105 cursor-pointer">
                            <div class="flex items-center justify-between mb-2">
                                <div class="text-3xl font-bold text-yellow-600">{{ number_format($stats['pending_registrations'] ?? 0) }}</div>
                                @if(($stats['pending_registrations'] ?? 0) > 0)
                                    <div class="w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                                @endif
                            </div>
                            <div class="text-sm text-gray-700 font-semibold">
                                <i class="fas fa-clock mr-1"></i>Pending Approval
                            </div>
                        </a>
                    @else
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/50">
                            <div class="text-3xl font-bold text-secondary-600">{{ number_format($stats['active_mentorships'] ?? 0) }}</div>
                            <div class="text-sm text-gray-600">Active Mentorships</div>
                        </div>
                    @endif
                @else
                    <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/50">
                        <div class="text-3xl font-bold text-secondary-600">{{ number_format($stats['active_mentorships'] ?? 0) }}</div>
                        <div class="text-sm text-gray-600">Active Mentorships</div>
                    </div>
                @endauth
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg border border-white/50 hover:shadow-xl transition-shadow">
                    <div class="text-3xl font-bold text-secondary-700">{{ number_format($stats['job_postings'] ?? 0) }}</div>
                    <div class="text-sm text-gray-600">Job Postings</div>
                </div>
            </div>
        </div>

        <!-- Pending Registrations Section (Admin Only) -->
        @auth
            @if(auth()->user()->role === 'admin' && $pendingMembers->count() > 0)
                <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-3xl shadow-xl p-8 mb-12 border-2 border-yellow-200">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <i class="fas fa-user-clock text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-1">
                                    <i class="fas fa-exclamation-circle text-yellow-600 mr-2"></i>
                                    Pending Registrations
                                </h2>
                                <p class="text-gray-600">{{ $pendingMembers->count() }} alumni waiting for verification</p>
                            </div>
                        </div>
                        <a href="{{ route('members.index', ['verification' => 'pending']) }}" class="px-6 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-semibold">
                            <i class="fas fa-list mr-2"></i>View All Pending
                        </a>
                    </div>

                    <!-- Pending Members Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($pendingMembers as $pending)
                            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border-2 border-yellow-200">
                                <!-- Header with Photo -->
                                <div class="flex items-center p-4 bg-gradient-to-r from-yellow-50 to-orange-50">
                                    <div class="w-16 h-16 rounded-full overflow-hidden mr-4 border-2 border-yellow-300" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);">
                                        @if($pending->photo_path)
                                            <img src="{{ asset('storage/' . $pending->photo_path) }}" alt="{{ $pending->first_name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <span class="text-white text-xl font-bold">{{ substr($pending->first_name, 0, 1) }}{{ substr($pending->last_name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 text-lg">{{ $pending->first_name }} {{ $pending->middle_name }} {{ $pending->last_name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $pending->student_id }}</p>
                                    </div>
                                </div>

                                <!-- Details -->
                                <div class="p-4 space-y-2">
                                    @if($pending->email)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-envelope text-secondary-500 w-5 mr-2"></i>
                                            <span class="truncate">{{ $pending->email }}</span>
                                        </div>
                                    @endif
                                    @if($pending->phone)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-phone text-accent-500 w-5 mr-2"></i>
                                            <span>{{ $pending->phone }}</span>
                                        </div>
                                    @endif
                                    @if($pending->graduation_year)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-graduation-cap text-primary-500 w-5 mr-2"></i>
                                            <span>Class of {{ $pending->graduation_year }}</span>
                                        </div>
                                    @endif
                                    @if($pending->faculty)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-university text-secondary-500 w-5 mr-2"></i>
                                            <span class="truncate">{{ $pending->faculty }}</span>
                                        </div>
                                    @endif
                                    @if($pending->program)
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-book text-accent-500 w-5 mr-2"></i>
                                            <span class="truncate">{{ $pending->program }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center text-sm text-gray-500 pt-2 border-t">
                                        <i class="fas fa-clock w-5 mr-2"></i>
                                        <span>Registered {{ $pending->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="p-4 bg-gray-50 flex gap-2">
                                    <a href="{{ route('members.show', $pending) }}" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 transition-colors text-center font-semibold text-sm">
                                        <i class="fas fa-eye mr-1"></i>Review
                                    </a>
                                    <form action="{{ route('alumni.verify', $pending) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to approve this alumni registration?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-accent-600 to-accent-700 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-semibold text-sm">
                                            <i class="fas fa-check-circle mr-1"></i>Approve
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($pendingMembers->count() >= 10)
                        <div class="mt-6 text-center">
                            <a href="{{ route('members.index', ['verification' => 'pending']) }}" class="inline-flex items-center px-6 py-3 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition-colors font-semibold shadow-md">
                                <i class="fas fa-arrow-right mr-2"></i>
                                View All {{ Member::where('is_verified', false)->where('is_active', true)->count() }} Pending Registrations
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        @endauth

        <!-- Search and Filter Section -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-12 border border-white/50">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Manage Alumni</h2>
                    <p class="text-gray-600">Search and filter through our alumni network</p>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-users mr-2"></i>
                        {{ $members->total() }} alumni found
                    </div>
                    
                    <!-- View Toggle Buttons -->
                    <div class="flex items-center bg-gray-100 rounded-xl p-1">
                        <button onclick="switchView('grid')" id="gridViewBtn" class="px-4 py-2 rounded-lg transition-all duration-200 bg-white shadow-md">
                            <i class="fas fa-th mr-2"></i>Grid
                        </button>
                        <button onclick="switchView('list')" id="listViewBtn" class="px-4 py-2 rounded-lg transition-all duration-200">
                            <i class="fas fa-list mr-2"></i>List
                        </button>
                    </div>
                    
                    <!-- Export Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="px-4 py-2 bg-gradient-to-r from-secondary-600 to-secondary-700 text-white rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                            <i class="fas fa-download mr-2"></i>Export
                            <i class="fas fa-chevron-down ml-2"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl z-50 overflow-hidden">
                            <a href="{{ route('members.export', array_merge(request()->all(), ['format' => 'excel'])) }}" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-file-excel text-green-600 mr-2"></i>Export to Excel
                            </a>
                            <a href="{{ route('members.export', array_merge(request()->all(), ['format' => 'csv'])) }}" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-file-csv text-blue-600 mr-2"></i>Export to CSV
                            </a>
                            <a href="{{ route('members.export', array_merge(request()->all(), ['format' => 'pdf'])) }}" class="block px-4 py-3 hover:bg-gray-50 transition-colors">
                                <i class="fas fa-file-pdf text-red-600 mr-2"></i>Export to PDF
                            </a>
                        </div>
                    </div>
                    
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('alumni.bulk-import') }}" class="px-4 py-2 text-white rounded-xl transition-all duration-200 shadow-lg" style="background: linear-gradient(135deg, #228B22 0%, #1E7A1E 100%);" onmouseover="this.style.background='linear-gradient(135deg, #1E7A1E 0%, #196619 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #228B22 0%, #1E7A1E 100%)';">
                                <i class="fas fa-file-upload mr-2"></i>Bulk Import
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
            
            <form method="GET" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search Input -->
                    <div class="lg:col-span-2">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search by name, email, phone or Student ID..."
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent transition-all duration-200 bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Graduation Year Filter -->
                    <div>
                        <select name="graduation_year" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Years</option>
                            @foreach($graduationYears as $year)
                                <option value="{{ $year }}" {{ request('graduation_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Verification Status Filter -->
                    <div>
                        <select name="verification" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Status</option>
                            <option value="verified" {{ request('verification') == 'verified' ? 'selected' : '' }}>Verified</option>
                            <option value="pending" {{ request('verification') == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Faculty Filter -->
                    <div>
                        <select name="faculty_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Faculties</option>
                            @foreach($faculties as $faculty)
                                <option value="{{ $faculty->id }}" {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>{{ $faculty->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department Filter -->
                    <div>
                        <select name="department_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Program Filter -->
                    <div>
                        <select name="program_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Programs</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}" {{ request('program_id') == $program->id ? 'selected' : '' }}>{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Campus Filter -->
                    <div>
                        <select name="campus" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:border-transparent bg-white" style="--tw-ring-color: #9E1C60;" onfocus="this.style.borderColor='#9E1C60'; this.style.boxShadow='0 0 0 2px rgba(158, 28, 96, 0.2)';" onblur="this.style.borderColor='#D1D5DB'; this.style.boxShadow='none';">
                            <option value="">All Campuses</option>
                            <option value="Kumasi" {{ request('campus') == 'Kumasi' ? 'selected' : '' }}>Kumasi</option>
                            <option value="Mampong" {{ request('campus') == 'Mampong' ? 'selected' : '' }}>Mampong</option>
                        </select>
                    </div>

                    <!-- Search Button -->
                    <div>
                        <button type="submit" class="w-full px-4 py-3 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                            <i class="fas fa-search mr-2"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Alumni Grid View -->
        <div id="gridView" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($members as $member)
                <div class="group bg-white/90 backdrop-blur-sm rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-rotate-1 border border-white/50 overflow-hidden">
                    <!-- Alumni Photo -->
                    <div class="h-56 relative overflow-hidden" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%);">
                        @if($member->photo_path)
                            <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->first_name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                    <span class="text-white text-2xl font-bold">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Graduation Year Badge -->
                        @if($member->graduation_year)
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-white/90 text-gray-800 rounded-full text-sm font-bold shadow-lg">
                                    Class of {{ $member->graduation_year }}
                                </span>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        @if($member->is_verified)
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-semibold flex items-center shadow-lg">
                                    <i class="fas fa-check-circle mr-1"></i>Verified
                                </span>
                            </div>
                        @endif
                        
                        <!-- Mentor Badge -->
                        @if($member->willing_to_mentor)
                            <div class="absolute bottom-4 right-4">
                                <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-semibold flex items-center shadow-lg">
                                    <i class="fas fa-hands-helping mr-1"></i>Mentor
                                </span>
                            </div>
                        @endif
                        
                        <!-- Overlay Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>

                    <!-- Alumni Info -->
                    <div class="p-6">
                        <div class="text-center mb-4">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 transition-colors" style="color: #1F2937;" onmouseover="this.style.color='#9E1C60'" onmouseout="this.style.color='#1F2937'">
                                {{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}
                            </h3>
                            @if($member->current_position)
                                <p class="text-sm font-semibold mb-1" style="color: #9E1C60;">{{ $member->current_position }}</p>
                            @endif
                            @if($member->employer)
                                <p class="text-xs text-gray-500 mb-2">{{ $member->employer }}</p>
                            @endif
                            @if($member->city && $member->country)
                                <p class="text-xs text-gray-500 flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $member->city }}, {{ $member->country }}
                                </p>
                            @endif
                        </div>

                        <!-- Academic Info -->
                        <div class="space-y-2 mb-4">
                            @if($member->faculty)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-university mr-3 w-4" style="color: #9E1C60;"></i>
                                    <span>{{ $member->faculty }}</span>
                                </div>
                            @endif
                            @if($member->department)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-building mr-3 w-4" style="color: #F5AD18;"></i>
                                    <span>{{ $member->department }}</span>
                                </div>
                            @endif
                            @if($member->hall_residence)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-home mr-3 w-4" style="color: #F5AD18;"></i>
                                    <span>{{ $member->hall_residence }}</span>
                                </div>
                            @endif
                            @if($member->campus)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-3 w-4" style="color: #9E1C60;"></i>
                                    <span>{{ $member->campus }} Campus</span>
                                </div>
                            @endif
                            @if($member->industry)
                                <div class="flex items-center text-sm text-gray-600">
                                    <i class="fas fa-briefcase mr-3 w-4" style="color: #228B22;"></i>
                                    <span>{{ $member->industry }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Skills Preview -->
                        @if($member->skills && is_array($member->skills) && count($member->skills) > 0)
                            <div class="mb-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach(array_slice($member->skills, 0, 2) as $skill)
                                        <span class="px-2 py-1 rounded-lg text-xs font-medium" style="background-color: rgba(158, 28, 96, 0.1); color: #9E1C60;">{{ $skill }}</span>
                                    @endforeach
                                    @if(count($member->skills) > 2)
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs">+{{ count($member->skills) - 2 }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Contact Actions -->
                        <div class="flex gap-2">
                            <a href="{{ route('members.show', $member) }}" class="flex-1 px-4 py-2 text-white text-center rounded-xl transition-all duration-200 text-sm font-semibold shadow-lg hover:shadow-xl transform hover:scale-105" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                                View Profile
                            </a>
                            @if($member->allow_networking && $member->email)
                                <a href="mailto:{{ $member->email }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors shadow-lg hover:shadow-xl">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-user-graduate text-gray-400 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">No alumni found</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">
                        No alumni match your current search criteria. Try adjusting your filters or search terms.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="/members" class="px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                            <i class="fas fa-refresh mr-2"></i>Clear Filters
                        </a>
                        <a href="/alumni/register" class="px-6 py-3 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl" style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);" onmouseover="this.style.background='linear-gradient(135deg, #8B1854 0%, #6D1439 100%)';" onmouseout="this.style.background='linear-gradient(135deg, #9E1C60 0%, #811844 100%)';">
                            <i class="fas fa-user-plus mr-2"></i>Add New Alumni
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Alumni List View -->
        <div id="listView" class="hidden space-y-4">
            @forelse($members as $member)
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-white/50 overflow-hidden">
                    <div class="flex flex-col md:flex-row">
                        <!-- Photo Section -->
                        <div class="md:w-48 h-48 md:h-auto relative overflow-hidden" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%);">
                            @if($member->photo_path)
                                <img src="{{ asset('storage/' . $member->photo_path) }}" alt="{{ $member->first_name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                                        <span class="text-white text-2xl font-bold">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                                    </div>
                                </div>
                            @endif
                            
                            @if($member->is_verified)
                                <div class="absolute top-3 right-3">
                                    <span class="px-2 py-1 bg-green-500 text-white rounded-full text-xs font-semibold flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i>Verified
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <!-- Info Section -->
                        <div class="flex-1 p-6">
                            <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2" style="color: #9E1C60;">
                                        {{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}
                                    </h3>
                                    @if($member->current_position)
                                        <p class="text-lg font-semibold text-gray-700 mb-1">{{ $member->current_position }}</p>
                                    @endif
                                    @if($member->employer)
                                        <p class="text-sm text-gray-600 mb-2">{{ $member->employer }}</p>
                                    @endif
                                </div>
                                
                                <div class="flex flex-wrap gap-2 mt-2 md:mt-0">
                                    @if($member->graduation_year)
                                        <span class="px-3 py-1 bg-primary-100 text-primary-700 rounded-full text-sm font-semibold">
                                            Class of {{ $member->graduation_year }}
                                        </span>
                                    @endif
                                    @if($member->willing_to_mentor)
                                        <span class="px-3 py-1 bg-accent-100 text-accent-700 rounded-full text-sm font-semibold">
                                            <i class="fas fa-hands-helping mr-1"></i>Mentor
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Details Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                                @if($member->student_id)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-id-card text-primary-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->student_id }}</span>
                                    </div>
                                @endif
                                @if($member->email)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-envelope text-secondary-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->email }}</span>
                                    </div>
                                @endif
                                @if($member->phone)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-phone text-accent-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->phone }}</span>
                                    </div>
                                @endif
                                @if($member->faculty)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-university text-primary-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->faculty }}</span>
                                    </div>
                                @endif
                                @if($member->department)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-building text-secondary-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->department }}</span>
                                    </div>
                                @endif
                                @if($member->city && $member->country)
                                    <div class="flex items-center text-sm">
                                        <i class="fas fa-map-marker-alt text-accent-500 mr-2"></i>
                                        <span class="text-gray-600">{{ $member->city }}, {{ $member->country }}</span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Actions -->
                            <div class="flex gap-3">
                                <a href="{{ route('members.show', $member) }}" class="px-6 py-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-xl hover:shadow-lg transition-all duration-200 font-semibold">
                                    <i class="fas fa-eye mr-2"></i>View Profile
                                </a>
                                @if($member->allow_networking && $member->email)
                                    <a href="mailto:{{ $member->email }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-semibold">
                                        <i class="fas fa-envelope mr-2"></i>Contact
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-8">
                        <i class="fas fa-user-graduate text-gray-400 text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">No alumni found</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto">
                        No alumni match your current search criteria. Try adjusting your filters or search terms.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
            <div class="flex justify-center mt-12">
                <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-white/50 p-4">
                    {{ $members->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // View switching functionality
    function switchView(view) {
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');
        const gridBtn = document.getElementById('gridViewBtn');
        const listBtn = document.getElementById('listViewBtn');
        
        if (view === 'grid') {
            gridView.classList.remove('hidden');
            gridView.classList.add('grid');
            listView.classList.add('hidden');
            gridBtn.classList.add('bg-white', 'shadow-md');
            listBtn.classList.remove('bg-white', 'shadow-md');
            localStorage.setItem('membersView', 'grid');
        } else {
            gridView.classList.add('hidden');
            gridView.classList.remove('grid');
            listView.classList.remove('hidden');
            listBtn.classList.add('bg-white', 'shadow-md');
            gridBtn.classList.remove('bg-white', 'shadow-md');
            localStorage.setItem('membersView', 'list');
        }
    }
    
    // Load saved view preference
    document.addEventListener('DOMContentLoaded', function() {
        const savedView = localStorage.getItem('membersView') || 'grid';
        switchView(savedView);
    });
</script>
@endpush

@endsection
