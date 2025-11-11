@extends('components.app-layout')

@section('title', 'Activity Logs')
@section('subtitle', 'Monitor system activities and user actions')

@section('content')
<!-- Enhanced Activity Logs with AAMUSTED Brand -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -top-5 -right-5 w-32 h-32 bg-gradient-to-br from-secondary-100 to-accent-200 rounded-full opacity-20 blur-2xl"></div>
        <div class="absolute -bottom-5 left-1/2 transform -translate-x-1/2 w-36 h-36 bg-gradient-to-br from-accent-100 to-primary-200 rounded-full opacity-20 blur-3xl"></div>
    </div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            <!-- Enhanced Header -->
            <div class="backdrop-blur-sm bg-white/80 rounded-3xl shadow-xl p-8 border border-white/20">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-accent-600 via-accent-700 to-accent-800 rounded-2xl flex items-center justify-center shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300">
                            <i class="fas fa-history text-white text-2xl"></i>
                        </div>
                        
                        <!-- Activity Badge -->
                        <div class="inline-flex items-center px-4 py-2 bg-primary-100 text-primary-800 rounded-full text-sm font-semibold mb-4">
                            <i class="fas fa-chart-line mr-2"></i>
                            System Monitoring
                        </div>
                        
                        <div>
                            <h1 class="text-3xl font-bold mb-2" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Activity Logs</h1>
                            <p class="text-gray-600 mt-2">Monitor system activities, user actions, and security events</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <button class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-secondary-600 to-secondary-800 text-white font-semibold rounded-2xl hover:from-secondary-700 hover:to-secondary-900 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            <i class="fas fa-download mr-3"></i>
                            Export Logs
                        </button>
                        <button class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 font-semibold rounded-2xl hover:from-gray-200 hover:to-gray-300 transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fas fa-filter mr-3"></i>
                            Filter
                        </button>
                    </div>
                </div>
            </div>

            <!-- Enhanced Activity Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Today's Activities -->
                <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-6 border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 mb-2">Today's Activities</p>
                            <p class="text-2xl font-bold text-primary-600">{{ $logs->where('created_at', '>=', today())->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">System events</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-calendar-day text-primary-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- User Actions -->
                <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-6 border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 mb-2">User Actions</p>
                            <p class="text-2xl font-bold text-accent-600">{{ $logs->whereNotNull('user_id')->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">User activities</p>
                        </div>
                        <div class="w-12 h-12 bg-accent-100 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-check text-accent-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- System Events -->
                <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-6 border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 mb-2">System Events</p>
                            <p class="text-2xl font-bold text-secondary-600">{{ $logs->whereNull('user_id')->count() }}</p>
                            <p class="text-xs text-gray-500 mt-1">Automated events</p>
                        </div>
                        <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-cogs text-secondary-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Logs -->
                <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-6 border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 mb-2">Total Logs</p>
                            <p class="text-2xl font-bold text-primary-700">{{ $logs->total() }}</p>
                            <p class="text-xs text-gray-500 mt-1">All records</p>
                        </div>
                        <div class="w-12 h-12 bg-primary-200 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-database text-primary-700 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Activity Logs Table -->
            <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl border border-white/20 overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-200/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">System Activity Log</h3>
                            <p class="text-gray-600 mt-1">Real-time monitoring of system activities and user actions</p>
                        </div>
                        <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-list text-accent-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200/50">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white/50 divide-y divide-gray-200/50">
                            @forelse($logs as $log)
                                <tr class="hover:bg-gray-50/50 transition-colors duration-200">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-600 rounded-xl flex items-center justify-center shadow-lg mr-3">
                                                @if($log->user)
                                                    <i class="fas fa-user text-white text-sm"></i>
                                                @else
                                                    <i class="fas fa-robot text-white text-sm"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">
                                                    {{ $log->user ? $log->user->name : 'System' }}
                                                </div>
                                                @if($log->user)
                                                    <div class="text-xs text-gray-500">{{ $log->user->email }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold 
                                            @if(str_contains(strtolower($log->action), 'create')) bg-accent-100 text-accent-800
                                            @elseif(str_contains(strtolower($log->action), 'update')) bg-secondary-100 text-secondary-800
                                            @elseif(str_contains(strtolower($log->action), 'delete')) bg-red-100 text-red-800
                                            @elseif(str_contains(strtolower($log->action), 'login')) bg-primary-100 text-primary-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-900">
                                        {{ $log->description }}
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <i class="fas fa-globe text-gray-400 mr-2"></i>
                                            {{ $log->ip_address }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <i class="fas fa-clock text-gray-400 mr-2"></i>
                                            <div>
                                                <div>{{ $log->created_at->diffForHumans() }}</div>
                                                <div class="text-xs">{{ $log->created_at->format('M d, Y H:i') }}</div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                                            <i class="fas fa-history text-3xl text-gray-400"></i>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-3">No Activity Logs Found</h3>
                                        <p class="text-gray-600 mb-8 max-w-md mx-auto">No system activities have been recorded yet. Activities will appear here as users interact with the system.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Enhanced Pagination -->
            @if($logs->hasPages())
                <div class="flex justify-center">
                    <div class="backdrop-blur-sm bg-white/80 rounded-2xl shadow-lg p-4 border border-white/20">
                        {{ $logs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
