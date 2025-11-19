@extends('components.app-layout')

@section('title', 'Make a Donation')
@section('subtitle', 'Support AAMUSTED Alumni initiatives')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-r from-accent-600 to-accent-700 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-heart text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Make a Contribution</h1>
            <p class="text-gray-600 text-lg mt-2">Your generous contribution helps support AAMUSTED alumni initiatives</p>
        </div>

        <form id="donation-form" class="space-y-8">
            @csrf
            
            <!-- Donation Information -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-donate text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Contribution Details</h2>
                        <p class="text-gray-500 text-sm">Choose your contribution amount and purpose</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Amount -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-800 mb-4">Contribution Amount (₵)</label>
                        
                        <!-- Quick Amount Buttons -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                            <button type="button" class="amount-btn px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-colors font-semibold" data-amount="50">
                                ₵50
                            </button>
                            <button type="button" class="amount-btn px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-colors font-semibold" data-amount="100">
                                ₵100
                            </button>
                            <button type="button" class="amount-btn px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-colors font-semibold" data-amount="200">
                                ₵200
                            </button>
                            <button type="button" class="amount-btn px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-colors font-semibold" data-amount="500">
                                ₵500
                            </button>
                        </div>

                        <div class="relative">
                            <input type="number" name="amount" id="amount" min="1" step="0.01" required 
                                   class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md text-lg" 
                                   placeholder="Enter custom amount">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-gray-500 font-medium">₵</span>
                            </div>
                        </div>
                    </div>

                    <!-- Donation Type -->
                    <div>
                        <label for="donation_type" class="block text-sm font-semibold text-gray-800 mb-2">Donation Type</label>
                        <select name="donation_type" id="donation_type" required class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md">
                            <option value="">Select Type</option>
                            <option value="alumni_dues">Alumni Dues</option>
                            <option value="general_donation">General Donation</option>
                            <option value="scholarship_fund">Scholarship Fund</option>
                            <option value="development_fund">Development Fund</option>
                            <option value="event_sponsorship">Event Sponsorship</option>
                            <option value="infrastructure">Infrastructure Development</option>
                            <option value="student_support">Student Support</option>
                            <option value="special_project">Special Project</option>
                            <option value="endowment">Endowment Fund</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Purpose -->
                    <div>
                        <label for="purpose" class="block text-sm font-semibold text-gray-800 mb-2">Purpose (Optional)</label>
                        <input type="text" name="purpose" id="purpose" 
                               class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md" 
                               placeholder="e.g., In memory of...">
                    </div>
                </div>
            </div>

            <!-- Donor Information -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-user text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Your Information</h2>
                        <p class="text-gray-500 text-sm">We need this for your contribution receipt</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Member Selection -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-800 mb-2">Are you an AAMUSTED alumni?</label>
                        <div class="flex space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="is_member" value="yes" class="mr-2 text-primary-600 focus:ring-primary-500">
                                <span class="text-gray-700">Yes, I'm an alumni</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="is_member" value="no" checked class="mr-2 text-primary-600 focus:ring-primary-500">
                                <span class="text-gray-700">No, I'm a friend/supporter</span>
                            </label>
                        </div>
                    </div>

                    <!-- Member Selection Dropdown -->
                    <div id="member-selection" class="md:col-span-2 hidden">
                        <label for="member_id" class="block text-sm font-semibold text-gray-800 mb-2">
                            <i class="fas fa-search mr-2 text-primary-500"></i>Select Your Profile
                        </label>
                        <select name="member_id" id="member_id" class="member-select block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md">
                            <option value="">Search by name or student ID...</option>
                            @foreach($members ?? [] as $member)
                                <option value="{{ $member->id }}" 
                                        data-name="{{ $member->full_name }}"
                                        data-index="{{ $member->student_id ?? $member->member_id }}">
                                    {{ $member->full_name }} ({{ $member->student_id ?? $member->member_id }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>Type your name or student ID to search
                        </p>
                    </div>

                    <!-- Manual Information -->
                    <div id="manual-info">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="donor_name" class="block text-sm font-semibold text-gray-800 mb-2">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="donor_name" id="donor_name" required 
                                       class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md" 
                                       placeholder="Enter your full name">
                            </div>

                            <div>
                                <label for="donor_email" class="block text-sm font-semibold text-gray-800 mb-2">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="donor_email" id="donor_email" required 
                                       class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md" 
                                       placeholder="your@email.com">
                            </div>

                            <div>
                                <label for="donor_phone" class="block text-sm font-semibold text-gray-800 mb-2">Phone Number</label>
                                <input type="tel" name="donor_phone" id="donor_phone" 
                                       class="block w-full px-4 py-3 bg-white/50 backdrop-blur-sm border-2 border-gray-200/50 rounded-2xl focus:ring-4 focus:ring-primary-500/20 focus:border-primary-500 transition-all duration-300 text-gray-900 font-medium shadow-sm hover:shadow-md" 
                                       placeholder="+233 XX XXX XXXX">
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_anonymous" value="1" class="mr-2 text-primary-600 focus:ring-primary-500 rounded">
                                    <span class="text-gray-700">Make this contribution anonymous</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white/30 p-8">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gradient-to-r from-accent-500 to-accent-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-credit-card text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Payment Method</h2>
                        <p class="text-gray-500 text-sm">Choose how you'd like to pay</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Card Payment -->
                    <div class="payment-method-card cursor-pointer border-2 border-gray-200 rounded-2xl p-6 hover:border-primary-500 hover:bg-primary-50 transition-all duration-300" data-method="card">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-credit-card text-primary-600 text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900">Card Payment</h3>
                            <p class="text-sm text-gray-600 mt-1">Visa, Mastercard, Verve</p>
                        </div>
                    </div>

                    <!-- Mobile Money -->
                    <div class="payment-method-card cursor-pointer border-2 border-gray-200 rounded-2xl p-6 hover:border-accent-500 hover:bg-accent-50 transition-all duration-300" data-method="mobile_money">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-accent-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-mobile-alt text-accent-600 text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900">Mobile Money</h3>
                            <p class="text-sm text-gray-600 mt-1">MTN, Vodafone, AirtelTigo</p>
                        </div>
                    </div>

                    <!-- Bank Transfer -->
                    <div class="payment-method-card cursor-pointer border-2 border-gray-200 rounded-2xl p-6 hover:border-secondary-500 hover:bg-secondary-50 transition-all duration-300" data-method="bank">
                        <div class="text-center">
                            <div class="w-12 h-12 bg-secondary-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-university text-secondary-600 text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900">Bank Transfer</h3>
                            <p class="text-sm text-gray-600 mt-1">Direct bank payment</p>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="payment_method" id="payment_method" required>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" id="donate-btn" class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-700 text-white font-bold rounded-2xl hover:from-primary-700 hover:via-secondary-700 hover:to-primary-800 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-heart mr-3"></i>
                    <span>Proceed to Payment</span>
                    <div class="ml-3 w-6 h-6 border-2 border-white border-t-transparent rounded-full animate-spin hidden" id="loading-spinner"></div>
                </button>
                <p class="text-sm text-gray-600 mt-4">
                    <i class="fas fa-lock mr-1"></i>
                    Your payment is secured by Paystack
                </p>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        border: 2px solid rgba(229, 231, 235, 0.5) !important;
        border-radius: 1rem !important;
        height: auto !important;
        padding: 0.75rem 1rem !important;
        background: rgba(255, 255, 255, 0.5) !important;
        backdrop-filter: blur(8px) !important;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #9E1C60 !important;
        box-shadow: 0 0 0 4px rgba(158, 28, 96, 0.2) !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #111827 !important;
        font-weight: 500 !important;
        line-height: 1.5 !important;
        padding: 0 !important;
    }
    
    .select2-dropdown {
        border: 2px solid #9E1C60 !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 25px rgba(158, 28, 96, 0.15) !important;
    }
    
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%) !important;
    }
    
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: rgba(158, 28, 96, 0.1) !important;
        color: #9E1C60 !important;
    }
    
    .select2-search--dropdown .select2-search__field {
        border: 2px solid #e5e7eb !important;
        border-radius: 0.5rem !important;
        padding: 0.5rem 1rem !important;
    }
    
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #9E1C60 !important;
        outline: none !important;
    }
    
    .select2-results__option {
        padding: 0.75rem 1rem !important;
    }
    
    .member-option-name {
        font-weight: 600;
        color: #1e293b;
    }
    
    .member-option-index {
        font-size: 0.875rem;
        color: #64748b;
        margin-left: 0.5rem;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 with custom search
    if ($('#member_id').length) {
        $('#member_id').select2({
            placeholder: 'Search by name or student ID...',
            allowClear: true,
            width: '100%',
            dropdownAutoWidth: true,
            minimumResultsForSearch: 0,
            matcher: function(params, data) {
                if ($.trim(params.term) === '') return data;
                if (typeof data.text === 'undefined') return null;
                
                var term = params.term.toLowerCase();
                var $option = $(data.element);
                var name = ($option.data('name') || '').toString().toLowerCase();
                var index = ($option.data('index') || '').toString().toLowerCase();
                var text = data.text.toLowerCase();
                
                if (name.indexOf(term) > -1 || index.indexOf(term) > -1 || text.indexOf(term) > -1) {
                    return data;
                }
                return null;
            },
            templateResult: function(data) {
                if (!data.id) return data.text;
                var $option = $(data.element);
                var name = $option.data('name');
                var index = $option.data('index');
                if (!name || !index) return data.text;
                return $('<div class="member-option"><span class="member-option-name">' + name + '</span><span class="member-option-index">(' + index + ')</span></div>');
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                var $option = $(data.element);
                var name = $option.data('name');
                var index = $option.data('index');
                if (!name || !index) return data.text;
                return name + ' (' + index + ')';
            }
        });
        console.log('Select2 initialized for admin donation form');
    }

    // Amount button handlers
    document.querySelectorAll('.amount-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('amount').value = this.dataset.amount;
            document.querySelectorAll('.amount-btn').forEach(b => b.classList.remove('bg-primary-500', 'text-white'));
            this.classList.add('bg-primary-500', 'text-white');
        });
    });

    // Member selection toggle
    document.querySelectorAll('input[name="is_member"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const memberSelection = document.getElementById('member-selection');
            const manualInfo = document.getElementById('manual-info');
            
            if (this.value === 'yes') {
                memberSelection.classList.remove('hidden');
                manualInfo.classList.add('hidden');
                document.getElementById('donor_name').required = false;
                document.getElementById('donor_email').required = false;
                setTimeout(function() { $('#member_id').select2('open'); }, 100);
            } else {
                memberSelection.classList.add('hidden');
                manualInfo.classList.remove('hidden');
                document.getElementById('donor_name').required = true;
                document.getElementById('donor_email').required = true;
            }
        });
    });

    // Payment method selection
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.payment-method-card').forEach(c => {
                c.classList.remove('border-primary-500', 'bg-primary-50', 'border-accent-500', 'bg-accent-50', 'border-secondary-500', 'bg-secondary-50');
                c.classList.add('border-gray-200');
            });
            
            const method = this.dataset.method;
            document.getElementById('payment_method').value = method;
            
            if (method === 'card') {
                this.classList.add('border-primary-500', 'bg-primary-50');
            } else if (method === 'mobile_money') {
                this.classList.add('border-accent-500', 'bg-accent-50');
            } else if (method === 'bank') {
                this.classList.add('border-secondary-500', 'bg-secondary-50');
            }
        });
    });

    // Form submission
    document.getElementById('donation-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const donateBtn = document.getElementById('donate-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        
        // Show loading state
        donateBtn.disabled = true;
        loadingSpinner.classList.remove('hidden');
        
        // Initialize Paystack payment
        fetch('{{ route("donations.initialize") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                // Initialize Paystack popup
                const handler = PaystackPop.setup({
                    key: '{{ config("services.paystack.public_key") }}',
                    email: data.email,
                    amount: data.amount * 100, // Convert to kobo
                    ref: data.reference,
                    currency: 'GHS',
                    channels: ['card', 'bank', 'ussd', 'mobile_money'],
                    callback: function(response) {
                        // Payment successful
                        window.location.href = '{{ route("donations.verify") }}?reference=' + response.reference;
                    },
                    onClose: function() {
                        // Reset button state
                        donateBtn.disabled = false;
                        loadingSpinner.classList.add('hidden');
                    }
                });
                
                handler.openIframe();
            } else {
                alert('Error: ' + data.message);
                donateBtn.disabled = false;
                loadingSpinner.classList.add('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            donateBtn.disabled = false;
            loadingSpinner.classList.add('hidden');
        });
    });
});
</script>
@endsection
