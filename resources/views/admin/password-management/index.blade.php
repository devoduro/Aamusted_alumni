@extends('components.app-layout')

@section('title', 'Password Reset')
@section('subtitle', 'Quick and easy password management')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full mb-4 shadow-lg">
                <i class="fas fa-key text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-3">Password Reset</h1>
            <p class="text-gray-600 text-lg">Simple and secure password management for members</p>
        </div>

        <!-- Quick Search & Reset -->
        <div class="bg-white rounded-3xl shadow-2xl p-10 mb-8 border border-gray-100">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    <i class="fas fa-search text-blue-600 mr-2"></i>Find & Reset Password
                </h2>
                <p class="text-gray-600">Search for a member by name, email, or student ID</p>
            </div>

            <form action="{{ route('members.index') }}" method="GET" class="max-w-2xl mx-auto">
                <div class="flex gap-3">
                    <input type="text" 
                           name="search" 
                           placeholder="Enter name, email, or student ID..." 
                           class="flex-1 px-6 py-4 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 text-lg"
                           autofocus>
                    <button type="submit" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500 mb-4">Or reset passwords in bulk</p>
                <a href="{{ route('admin.password-management.bulk-reset') }}" class="inline-flex items-center px-6 py-3 bg-purple-600 text-white font-semibold rounded-xl hover:bg-purple-700 transition-all shadow-md hover:shadow-lg">
                    <i class="fas fa-users mr-2"></i>Bulk Password Reset
                </a>
            </div>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl shadow-md p-6 text-center border border-gray-100">
                <div class="text-3xl font-bold text-blue-600 mb-1">{{ $stats['total_resets_today'] }}</div>
                <div class="text-sm text-gray-600">Today</div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center border border-gray-100">
                <div class="text-3xl font-bold text-green-600 mb-1">{{ $stats['total_resets_this_week'] }}</div>
                <div class="text-sm text-gray-600">This Week</div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center border border-gray-100">
                <div class="text-3xl font-bold text-purple-600 mb-1">{{ $stats['total_resets_this_month'] }}</div>
                <div class="text-sm text-gray-600">This Month</div>
            </div>
            <div class="bg-white rounded-2xl shadow-md p-6 text-center border border-gray-100">
                <div class="text-3xl font-bold text-orange-600 mb-1">{{ $stats['bulk_resets_count'] }}</div>
                <div class="text-sm text-gray-600">Bulk Resets</div>
            </div>
        </div>

        <!-- Recent Password Resets -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900">
                    <i class="fas fa-history text-gray-600 mr-2"></i>Recent Password Resets
                </h2>
                <a href="{{ route('admin.password-management.history') }}" class="text-cyan-600 hover:text-cyan-800 font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

            @if($recentResets->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notification</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reset By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($recentResets as $reset)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $reset->member->full_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $reset->member->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $reset->reset_type == 'bulk' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ ucfirst($reset->reset_type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ ucfirst($reset->notification_method) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            @if($reset->email_sent)
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    <i class="fas fa-envelope mr-1"></i>Email
                                                </span>
                                            @endif
                                            @if($reset->sms_sent)
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    <i class="fas fa-sms mr-1"></i>SMS
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $reset->resetBy->full_name ?? 'System' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $reset->created_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-history text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-500 text-lg">No password resets yet</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
