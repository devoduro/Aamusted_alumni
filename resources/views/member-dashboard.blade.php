@extends('components.app-layout')

@section('title', 'My Dashboard')
@section('subtitle', 'Welcome back')

@section('content')
<style>
    .aamusted-gradient {
        background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
    }
    .aamusted-card {
        transition: all 0.3s ease;
    }
    .aamusted-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(158, 28, 96, 0.15);
    }
    .stat-icon {
        background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%);
    }
</style>

<div class="min-h-screen py-8" style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.03) 0%, rgba(245, 173, 24, 0.03) 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="aamusted-gradient rounded-3xl shadow-2xl p-8 mb-8 text-white relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div class="flex-1">
                        <h1 class="text-4xl font-bold mb-2">Welcome Back, {{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }} 🎓</h1>
                        <p class="text-white text-opacity-90 text-lg mb-4">
                            {{ $member->academicProgram->name ?? $member->program ?? 'Alumni' }} • Class of {{ $member->graduation_year }}
                        </p>
                        <div class="flex items-center gap-4 flex-wrap">
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-id-card mr-2"></i>{{ $member->student_id }}
                            </span>
                            <span class="bg-white bg-opacity-20 px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-envelope mr-2"></i>{{ $member->email }}
                            </span>
                        </div>
                    </div>
                    <div class="text-center bg-white bg-opacity-10 rounded-2xl p-6 backdrop-blur-sm">
                        <div class="text-sm text-white text-opacity-80 mb-2">Profile Completion</div>
                        <div class="text-5xl font-bold mb-2">{{ $memberStats['profile_completion'] }}%</div>
                        <div class="w-32 h-2 bg-white bg-opacity-20 rounded-full overflow-hidden">
                            <div class="h-full bg-white rounded-full transition-all" style="width: {{ $memberStats['profile_completion'] }}%"></div>
                        </div>
                        @if($memberStats['profile_completion'] < 100)
                            <a href="{{ route('members.edit', $member->id) }}" class="text-sm text-white hover:text-yellow-200 underline mt-3 inline-block">
                                Complete Profile →
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Make a Contribution Card -->
            <div class="lg:col-span-1 aamusted-gradient rounded-2xl shadow-2xl p-6 text-white relative overflow-hidden aamusted-card">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white opacity-10 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-4">
                        <div class="bg-white bg-opacity-20 rounded-lg p-3 mr-4">
                            <i class="fas fa-hand-holding-heart text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Make a Contribution</h3>
                            <p class="text-sm text-white text-opacity-80">Support AAMUSTED</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="text-3xl font-bold mb-1">GH₵{{ number_format($memberStats['total_donations'], 2) }}</div>
                        <div class="text-sm text-white text-opacity-80">Your total contributions</div>
                        <div class="text-xs text-white text-opacity-70 mt-1">GH₵{{ number_format($memberStats['donations_this_year'], 2) }} this year</div>
                    </div>
                    <a href="#donate-section" class="block w-full bg-white text-center py-3 rounded-lg font-bold hover:bg-opacity-90 transition-all" style="color: #9E1C60;">
                        <i class="fas fa-mobile-alt mr-2"></i>Donate via Mobile Money
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl shadow-lg p-6 aamusted-card">
                    <div class="stat-icon rounded-lg p-3 w-fit mb-3">
                        <i class="fas fa-briefcase text-2xl" style="color: #9E1C60;"></i>
                    </div>
                    <div class="text-3xl font-bold mb-1" style="color: #9E1C60;">{{ $memberStats['total_applications'] }}</div>
                    <h3 class="text-gray-600 font-medium text-sm">Job Applications</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $memberStats['pending_applications'] }} pending</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 aamusted-card">
                    <div class="stat-icon rounded-lg p-3 w-fit mb-3">
                        <i class="fas fa-user-friends text-2xl" style="color: #F5AD18;"></i>
                    </div>
                    <div class="text-3xl font-bold mb-1" style="color: #F5AD18;">{{ $activeMentorships }}</div>
                    <h3 class="text-gray-600 font-medium text-sm">Mentorships</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $asMentor }} mentor, {{ $asMentee }} mentee</p>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 aamusted-card">
                    <div class="stat-icon rounded-lg p-3 w-fit mb-3">
                        <i class="fas fa-users text-2xl" style="color: #9E1C60;"></i>
                    </div>
                    <div class="text-3xl font-bold mb-1" style="color: #9E1C60;">{{ $totalBatchMates ?? $batchMates->count() }}</div>
                    <h3 class="text-gray-600 font-medium text-sm">Batch Mates</h3>
                    <p class="text-xs text-gray-500 mt-1">Class of {{ $member->graduation_year }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Available Jobs -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-briefcase text-blue-600 mr-2"></i>Available Jobs
                    </h2>
                    <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if($availableJobs->count() > 0)
                    <div class="space-y-4">
                        @foreach($availableJobs as $job)
                            <div class="border border-gray-200 rounded-xl p-4 hover:border-blue-500 hover:shadow-md transition-all">
                                <h3 class="font-bold text-gray-900 mb-1">{{ $job->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">{{ $job->company }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full">{{ $job->job_type }}</span>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-briefcase text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No jobs available at the moment</p>
                    </div>
                @endif
            </div>

            <!-- Recent Applications -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-file-alt text-green-600 mr-2"></i>My Applications
                    </h2>
                </div>
                
                @if($recentApplications->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentApplications as $application)
                            <div class="border border-gray-200 rounded-xl p-4">
                                <h3 class="font-bold text-gray-900 mb-1">{{ $application->job->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">Applied {{ $application->created_at->diffForHumans() }}</p>
                                <span class="text-xs px-3 py-1 rounded-full
                                    @if($application->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status == 'shortlisted') bg-green-100 text-green-800
                                    @elseif($application->status == 'rejected') bg-red-100 text-red-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-file-alt text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500 mb-4">You haven't applied to any jobs yet</p>
                        <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">
                            Browse Jobs →
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Donation Section -->
        <div id="donate-section" class="mb-8">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="aamusted-gradient p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl font-bold mb-2">
                                <i class="fas fa-hand-holding-heart mr-3"></i>Make a Contribution
                            </h2>
                            <p class="text-white text-opacity-90">Support AAMUSTED Alumni initiatives and development projects</p>
                        </div>
                        <div class="hidden md:block">
                            <div class="text-5xl opacity-20">
                                <i class="fas fa-university"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Donation Form -->
                        <div>
                            <h3 class="text-xl font-bold mb-4" style="color: #9E1C60;">
                                <i class="fas fa-mobile-alt mr-2"></i>Mobile Money Payment
                            </h3>
                            
                            <form id="donationForm" class="space-y-4">
                                @csrf
                                <!-- Hidden fields for Paystack -->
                                <input type="hidden" name="is_member" value="yes">
                                <input type="hidden" name="member_id" value="{{ $member->id }}">
                                <input type="hidden" name="donation_type" value="other">
                                <input type="hidden" name="payment_method" value="mobile_money">
                                
                                <!-- Amount -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount (GH₵)</label>
                                    <div class="grid grid-cols-3 gap-2 mb-3">
                                        <button type="button" onclick="setAmount(50)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵50
                                        </button>
                                        <button type="button" onclick="setAmount(100)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵100
                                        </button>
                                        <button type="button" onclick="setAmount(200)" class="py-2 px-4 border-2 rounded-lg hover:border-yellow-500 transition-all" style="border-color: #9E1C60; color: #9E1C60;">
                                            GH₵200
                                        </button>
                                    </div>
                                    <input type="number" id="amount" name="amount" min="1" step="0.01" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-transparent"
                                           style="focus:ring-color: #9E1C60;"
                                           placeholder="Enter custom amount">
                                </div>

                                <!-- Mobile Money Provider -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Money Provider</label>
                                    <select name="provider" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2" style="focus:ring-color: #9E1C60;">
                                        <option value="">Select Provider</option>
                                        <option value="mtn">MTN Mobile Money</option>
                                        <option value="vodafone">Vodafone Cash</option>
                                        <option value="airteltigo">AirtelTigo Money</option>
                                    </select>
                                </div>

                                <!-- Phone Number -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobile Money Number</label>
                                    <input type="tel" name="donor_phone" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2"
                                           style="focus:ring-color: #9E1C60;"
                                           placeholder="0XX XXX XXXX"
                                           value="{{ $member->phone }}">
                                </div>

                                <!-- Purpose -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Purpose (Optional)</label>
                                    <select name="purpose" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2" style="focus:ring-color: #9E1C60;">
                                        <option value="general">General Contribution</option>
                                        <option value="scholarship">Scholarship Fund</option>
                                        <option value="infrastructure">Infrastructure Development</option>
                                        <option value="events">Alumni Events</option>
                                        <option value="welfare">Welfare Support</option>
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" id="donateBtn" class="w-full aamusted-gradient text-white font-bold py-4 px-6 rounded-lg hover:shadow-xl transform hover:scale-105 transition-all">
                                    <i class="fas fa-lock mr-2"></i>Proceed to Payment
                                </button>
                            </form>

                            <div class="mt-4 p-4 rounded-lg" style="background-color: rgba(245, 173, 24, 0.1);">
                                <p class="text-xs text-gray-600">
                                    <i class="fas fa-shield-alt mr-2" style="color: #9E1C60;"></i>
                                    Your payment is secure and encrypted. You'll receive a prompt on your phone to complete the transaction.
                                </p>
                            </div>
                        </div>

                        <!-- Contribution History & Impact -->
                        <div>
                            <h3 class="text-xl font-bold mb-4" style="color: #9E1C60;">
                                <i class="fas fa-history mr-2"></i>Your Contribution History
                            </h3>

                            <div class="bg-gradient-to-br from-purple-50 to-blue-50 rounded-xl p-6 mb-6">
                                <div class="grid grid-cols-2 gap-4 text-center">
                                    <div>
                                        <div class="text-3xl font-bold" style="color: #9E1C60;">GH₵{{ number_format($memberStats['total_donations'], 2) }}</div>
                                        <div class="text-sm text-gray-600 mt-1">Lifetime Total</div>
                                    </div>
                                    <div>
                                        <div class="text-3xl font-bold" style="color: #F5AD18;">GH₵{{ number_format($memberStats['donations_this_year'], 2) }}</div>
                                        <div class="text-sm text-gray-600 mt-1">This Year</div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-3 max-h-64 overflow-y-auto">
                                @if($recentDonations->count() > 0)
                                    @foreach($recentDonations as $donation)
                                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200 hover:border-purple-300 transition-colors">
                                            <div class="flex-1">
                                                <div class="font-medium text-gray-900">GH₵{{ number_format($donation->amount, 2) }}</div>
                                                <div class="text-xs text-gray-500">
                                                    {{ ucfirst(str_replace('_', ' ', $donation->donation_type)) }}
                                                    @if($donation->purpose)
                                                        • {{ $donation->purpose }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-xs text-gray-500">{{ $donation->donation_date->format('M d, Y') }}</div>
                                                <div class="text-xs">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i>Confirmed
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-sm text-gray-500 italic">
                                        <i class="fas fa-info-circle mr-2"></i>Your recent contributions will appear here
                                    </p>
                                @endif
                            </div>

                            <div class="mt-6 p-4 border-2 rounded-xl" style="border-color: #F5AD18;">
                                <h4 class="font-bold mb-2" style="color: #9E1C60;">
                                    <i class="fas fa-star mr-2"></i>Impact of Your Contributions
                                </h4>
                                <ul class="text-sm text-gray-600 space-y-2">
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Supporting student scholarships</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Funding alumni networking events</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Improving campus facilities</li>
                                    <li><i class="fas fa-check mr-2" style="color: #F5AD18;"></i>Empowering mentorship programs</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function setAmount(value) {
                document.getElementById('amount').value = value;
            }

            // Handle donation form submission
            document.getElementById('donationForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const submitBtn = document.getElementById('donateBtn');
                const originalBtnText = submitBtn.innerHTML;
                
                // Validate amount
                const amount = document.getElementById('amount').value;
                if (!amount || amount < 1) {
                    alert('Please enter a valid amount');
                    return;
                }
                
                // Disable button and show loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                
                try {
                    const formData = new FormData(this);
                    const payload = {
                        amount: formData.get('amount'),
                        donation_type: formData.get('donation_type'),
                        is_member: formData.get('is_member'),
                        member_id: formData.get('member_id'),
                        donor_phone: formData.get('donor_phone'),
                        purpose: formData.get('purpose'),
                        payment_method: formData.get('payment_method'),
                        is_anonymous: false
                    };
                    
                    console.log('Sending donation request:', payload);
                    
                    // Send request to initialize payment
                    const response = await fetch('{{ route("donations.initialize") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    
                    console.log('Response status:', response.status);
                    const data = await response.json();
                    console.log('Response data:', data);
                    
                    if (data.status && data.authorization_url) {
                        // Redirect to Paystack payment page
                        console.log('Redirecting to:', data.authorization_url);
                        window.location.href = data.authorization_url;
                    } else {
                        throw new Error(data.message || 'Payment initialization failed');
                    }
                    
                } catch (error) {
                    console.error('Donation error:', error);
                    let errorMessage = 'Failed to process donation. Please try again.';
                    
                    if (error.message) {
                        errorMessage = error.message;
                    }
                    
                    alert('Error: ' + errorMessage);
                    
                    // Re-enable button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            });
        </script>

        <!-- Batch Mates & Mentors -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Batch Mates -->
            <div class="bg-white rounded-2xl shadow-lg p-6 aamusted-card">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-2xl font-bold" style="color: #9E1C60;">
                            <i class="fas fa-users mr-2"></i>Your Batch Mates
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-graduation-cap mr-1" style="color: #F5AD18;"></i>
                            {{ $totalBatchMates }} classmates from {{ $member->graduation_year }}
                        </p>
                    </div>
                    <a href="{{ route('members.index') }}" class="px-4 py-2 rounded-lg font-medium transition-all hover:shadow-lg" style="background-color: rgba(245, 173, 24, 0.1); color: #9E1C60;">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if($batchMates->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($batchMates as $mate)
                            <div class="border-2 border-gray-100 rounded-xl p-3 text-center hover:shadow-md transition-all" style="hover:border-color: #F5AD18;">
                                <div class="w-14 h-14 aamusted-gradient rounded-full mx-auto mb-2 flex items-center justify-center text-white text-lg font-bold shadow-lg">
                                    {{ substr($mate->first_name, 0, 1) }}{{ substr($mate->last_name, 0, 1) }}
                                </div>
                                <h3 class="font-bold text-gray-900 text-xs mb-1 truncate">{{ $mate->first_name }} {{ $mate->last_name }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $mate->current_position ?? 'Alumni' }}</p>
                            </div>
                        @endforeach
                    </div>
                    
                    @if($totalBatchMates > 12)
                        <div class="mt-4 text-center">
                            <a href="{{ route('members.index') }}" class="inline-block px-6 py-2 rounded-lg font-medium transition-all hover:shadow-lg" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%); color: white;">
                                <i class="fas fa-users mr-2"></i>See All {{ $totalBatchMates }} Batch Mates
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-users text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No batch mates found</p>
                    </div>
                @endif
            </div>

            <!-- Potential Mentors -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <i class="fas fa-user-tie text-purple-600 mr-2"></i>Potential Mentors
                    </h2>
                    <a href="#" class="text-purple-600 hover:text-purple-800 font-medium">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                
                @if($potentialMentors->count() > 0)
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($potentialMentors as $mentor)
                            <div class="border border-gray-200 rounded-xl p-4 text-center hover:border-purple-500 hover:shadow-md transition-all">
                                <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full mx-auto mb-3 flex items-center justify-center text-white text-xl font-bold">
                                    {{ substr($mentor->first_name, 0, 1) }}{{ substr($mentor->last_name, 0, 1) }}
                                </div>
                                <h3 class="font-bold text-gray-900 text-sm mb-1">{{ $mentor->first_name }} {{ $mentor->last_name }}</h3>
                                <p class="text-xs text-gray-600 mb-2">Class of {{ $mentor->graduation_year }}</p>
                                <p class="text-xs text-gray-500">{{ $mentor->current_position ?? 'Alumni' }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-user-tie text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No mentors available</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
