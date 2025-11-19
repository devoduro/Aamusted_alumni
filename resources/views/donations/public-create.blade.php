@extends('components.public-layout')

@section('title', 'Make a Donation - AAMUSTED Alumni')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Enhanced Header Section -->
        <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 mb-8 border border-white/50">
            <div class="text-center">
                <div class="relative inline-block mb-6">
                    <div class="w-20 h-20 bg-gradient-to-r from-accent-600 to-accent-700 rounded-3xl flex items-center justify-center shadow-2xl transform -rotate-3 hover:rotate-0 transition-transform duration-300">
                        <i class="fas fa-heart text-white text-3xl"></i>
                    </div>
                    <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-hand-holding-usd text-white text-sm"></i>
                    </div>
                </div>
                <h1 class="text-4xl font-bold mb-4" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Make a Contribution</h1>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto mb-6">
                    Your generous contribution helps support AAMUSTED alumni initiatives, scholarships, and community development programs.
                </p>
                <div class="flex items-center justify-center space-x-8">
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-shield-check mr-2 text-accent-500"></i>
                        Secure Payment
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-receipt mr-2 text-primary-500"></i>
                        Instant Receipt
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <i class="fas fa-lock mr-2 text-secondary-500"></i>
                        100% Safe
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-8 bg-accent-50 border-2 border-accent-200 rounded-2xl p-6 shadow-lg">
                <div class="flex items-start">
                    <div class="w-10 h-10 bg-accent-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-check-circle text-accent-600 text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-accent-800 mb-1">Success!</h3>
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
                        <h3 class="text-lg font-semibold text-red-800 mb-1">Error!</h3>
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Donation Form -->
        <form id="donation-form" class="space-y-6">
            @csrf
            
            <!-- Donation Amount Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-accent-500 to-accent-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-money-bill-wave text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Contribution Amount</h2>
                        <p class="text-gray-600">Select or enter your contribution amount</p>
                    </div>
                </div>

                <!-- Quick Amount Buttons -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                    <button type="button" class="amount-btn px-6 py-4 bg-primary-50 text-primary-700 rounded-xl hover:bg-primary-100 hover:scale-105 transition-all duration-200 font-bold text-lg border-2 border-primary-200" data-amount="50">
                        GH₵50
                    </button>
                    <button type="button" class="amount-btn px-6 py-4 bg-primary-50 text-primary-700 rounded-xl hover:bg-primary-100 hover:scale-105 transition-all duration-200 font-bold text-lg border-2 border-primary-200" data-amount="100">
                        GH₵100
                    </button>
                    <button type="button" class="amount-btn px-6 py-4 bg-primary-50 text-primary-700 rounded-xl hover:bg-primary-100 hover:scale-105 transition-all duration-200 font-bold text-lg border-2 border-primary-200" data-amount="200">
                        GH₵200
                    </button>
                    <button type="button" class="amount-btn px-6 py-4 bg-primary-50 text-primary-700 rounded-xl hover:bg-primary-100 hover:scale-105 transition-all duration-200 font-bold text-lg border-2 border-primary-200" data-amount="500">
                        GH₵500
                    </button>
                </div>

                <!-- Custom Amount Input -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-edit mr-2 text-accent-500"></i>
                        Or Enter Custom Amount (GH₵)
                    </label>
                    <input type="number" id="amount" name="amount" min="1" step="0.01" required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-accent-100 focus:border-accent-500 text-lg font-semibold"
                           placeholder="Enter amount in GHS">
                </div>
            </div>

            <!-- Donation Type Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-list-check text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Contribution Purpose</h2>
                        <p class="text-gray-600">Select what your contribution will support</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-tag mr-2 text-secondary-500"></i>
                            Contribution Type *
                        </label>
                        <select name="donation_type" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-secondary-100 focus:border-secondary-500">
                            <option value="">Select purpose</option>
                            <option value="offering">General Contribution</option>
                            <option value="special_offering">Special Offering</option>
                            <option value="building_fund">Building & Infrastructure Fund</option>
                            <option value="missions">Alumni Welfare & Missions</option>
                            <option value="charity">Charity & Scholarship Fund</option>
                            <option value="tithe">Alumni Dues</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-comment-dots mr-2 text-secondary-500"></i>
                            Specific Purpose (Optional)
                        </label>
                        <input type="text" name="purpose"
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-secondary-100 focus:border-secondary-500"
                               placeholder="e.g., In memory of...">
                    </div>
                </div>
            </div>

            <!-- Donor Information Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-user text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Your Information</h2>
                        <p class="text-gray-600">We need this to send you a receipt</p>
                    </div>
                </div>

                <!-- Member Status -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-user-check mr-2 text-primary-500"></i>
                        Are you an AAMUSTED Alumni Member? *
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center p-4 bg-primary-50 rounded-xl border-2 border-primary-200 cursor-pointer hover:bg-primary-100 transition-colors">
                            <input type="radio" name="is_member" value="yes" class="mr-3 text-primary-600 focus:ring-primary-500">
                            <span class="font-semibold text-primary-700">Yes, I'm a member</span>
                        </label>
                        <label class="flex items-center p-4 bg-gray-50 rounded-xl border-2 border-gray-200 cursor-pointer hover:bg-gray-100 transition-colors">
                            <input type="radio" name="is_member" value="no" class="mr-3 text-gray-600 focus:ring-gray-500" checked>
                            <span class="font-semibold text-gray-700">No, I'm not a member</span>
                        </label>
                    </div>
                </div>

                <!-- Member Selection (Hidden by default) -->
                <div id="member-section" class="hidden mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-search mr-2 text-primary-500"></i>
                        Select Your Member Profile *
                    </label>
                    <select name="member_id" id="member_id"
                            class="member-select w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500">
                        <option value="">Search by name or student ID...</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" 
                                    data-name="{{ $member->full_name }}"
                                    data-index="{{ $member->student_id ?? $member->member_id }}">
                                {{ $member->full_name }} ({{ $member->student_id }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>Type your name or student ID to search
                    </p>
                </div>

                <!-- Non-Member Information (Shown by default) -->
                <div id="non-member-section" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-signature mr-2 text-primary-500"></i>
                            Full Name *
                        </label>
                        <input type="text" name="donor_name" id="donor_name"
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500"
                               placeholder="Enter your full name">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope mr-2 text-primary-500"></i>
                            Email Address *
                        </label>
                        <input type="email" name="donor_email" id="donor_email"
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500"
                               placeholder="your.email@example.com">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-phone mr-2 text-primary-500"></i>
                            Phone Number (Optional)
                        </label>
                        <input type="tel" name="donor_phone" id="donor_phone"
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:ring-4 focus:ring-primary-100 focus:border-primary-500"
                               placeholder="0XX XXX XXXX">
                    </div>
                </div>

                <!-- Anonymous Donation Option -->
                <div class="mt-6 p-4 bg-accent-50 rounded-xl border border-accent-200">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_anonymous" value="1" class="mr-3 text-accent-600 focus:ring-accent-500 rounded">
                        <span class="text-sm font-medium text-accent-800">
                            <i class="fas fa-user-secret mr-2"></i>
                            Make this an anonymous contribution (your name won't be publicly displayed)
                        </span>
                    </label>
                </div>
            </div>

            <!-- Payment Method Section -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-accent-500 to-accent-600 rounded-2xl flex items-center justify-center shadow-lg mr-4">
                        <i class="fas fa-credit-card text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Payment Method</h2>
                        <p class="text-gray-600">Choose how you'd like to pay</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="flex items-center p-4 bg-accent-50 rounded-xl border-2 border-accent-200 cursor-pointer hover:bg-accent-100 transition-colors">
                        <input type="radio" name="payment_method" value="card" class="mr-3 text-accent-600 focus:ring-accent-500" checked>
                        <div>
                            <i class="fas fa-credit-card text-accent-600 text-xl mr-2"></i>
                            <span class="font-semibold text-accent-700">Card Payment</span>
                        </div>
                    </label>
                    <label class="flex items-center p-4 bg-secondary-50 rounded-xl border-2 border-secondary-200 cursor-pointer hover:bg-secondary-100 transition-colors">
                        <input type="radio" name="payment_method" value="mobile_money" class="mr-3 text-secondary-600 focus:ring-secondary-500">
                        <div>
                            <i class="fas fa-mobile-alt text-secondary-600 text-xl mr-2"></i>
                            <span class="font-semibold text-secondary-700">Mobile Money</span>
                        </div>
                    </label>
                    <label class="flex items-center p-4 bg-primary-50 rounded-xl border-2 border-primary-200 cursor-pointer hover:bg-primary-100 transition-colors">
                        <input type="radio" name="payment_method" value="bank" class="mr-3 text-primary-600 focus:ring-primary-500">
                        <div>
                            <i class="fas fa-university text-primary-600 text-xl mr-2"></i>
                            <span class="font-semibold text-primary-700">Bank Transfer</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="bg-white/90 backdrop-blur-sm rounded-3xl shadow-xl p-8 border border-white/50">
                <button type="submit" id="submit-btn" class="w-full relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-r from-accent-600 via-accent-700 to-accent-600 rounded-2xl"></div>
                    <div class="absolute inset-0 bg-gradient-to-r from-accent-500 via-accent-600 to-accent-500 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="relative px-8 py-5 text-white font-bold text-xl flex items-center justify-center">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-heart text-lg"></i>
                        </div>
                        <span id="btn-text">Proceed to Payment</span>
                        <div id="btn-spinner" class="hidden ml-3">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </div>
                </button>
                
                <p class="text-center text-sm text-gray-500 mt-4">
                    <i class="fas fa-lock mr-1"></i>
                    Your payment is secured by Paystack
                </p>
            </div>
        </form>

        <!-- Back Link -->
        <div class="mt-8 text-center">
            <a href="{{ route('alumni.index') }}" class="inline-flex items-center px-6 py-3 text-primary-600 hover:text-primary-700 font-semibold hover:bg-white rounded-xl transition-all duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Alumni Directory
            </a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom Select2 styling for AAMUSTED brand */
    .select2-container--default .select2-selection--single {
        border: 2px solid #d1d5db !important;
        border-radius: 0.75rem !important;
        height: auto !important;
        padding: 0.75rem 1rem !important;
        background: white !important;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #9E1C60 !important;
        box-shadow: 0 0 0 4px rgba(158, 28, 96, 0.1) !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #374151 !important;
        font-weight: 500 !important;
        line-height: 1.5 !important;
        padding: 0 !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #9ca3af !important;
    }
    
    .select2-dropdown {
        border: 2px solid #9E1C60 !important;
        border-radius: 0.75rem !important;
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
// Wait for jQuery and Select2 to be fully loaded
$(document).ready(function() {
    // Initialize Select2 for member selection with custom search
    if ($('#member_id').length) {
        $('#member_id').select2({
            placeholder: 'Search by name or student ID...',
            allowClear: true,
            width: '100%',
            dropdownAutoWidth: true,
            minimumResultsForSearch: 0, // Always show search box
            matcher: function(params, data) {
                // If there are no search terms, return all data
                if ($.trim(params.term) === '') {
                    return data;
                }
                
                // Do not display the item if there is no 'text' property
                if (typeof data.text === 'undefined') {
                    return null;
                }
                
                // Get search term in lowercase
                var term = params.term.toLowerCase();
                
                // Get the option element and its data attributes
                var $option = $(data.element);
                var name = ($option.data('name') || '').toString().toLowerCase();
                var index = ($option.data('index') || '').toString().toLowerCase();
                var text = data.text.toLowerCase();
                
                // Search in name, index, or full text
                if (name.indexOf(term) > -1 || index.indexOf(term) > -1 || text.indexOf(term) > -1) {
                    return data;
                }
                
                // Return null if the term should not be displayed
                return null;
            },
            templateResult: function(data) {
                if (!data.id) {
                    return data.text;
                }
                
                var $option = $(data.element);
                var name = $option.data('name');
                var index = $option.data('index');
                
                if (!name || !index) {
                    return data.text;
                }
                
                var $result = $(
                    '<div class="member-option">' +
                        '<span class="member-option-name">' + name + '</span>' +
                        '<span class="member-option-index">(' + index + ')</span>' +
                    '</div>'
                );
                
                return $result;
            },
            templateSelection: function(data) {
                if (!data.id) {
                    return data.text;
                }
                
                var $option = $(data.element);
                var name = $option.data('name');
                var index = $option.data('index');
                
                if (!name || !index) {
                    return data.text;
                }
                
                return name + ' (' + index + ')';
            }
        });
        
        console.log('Select2 initialized successfully');
    }
    
    // Rest of the form functionality
    const form = document.getElementById('donation-form');
    const amountInput = document.getElementById('amount');
    const amountBtns = document.querySelectorAll('.amount-btn');
    const memberRadios = document.querySelectorAll('input[name="is_member"]');
    const memberSection = document.getElementById('member-section');
    const nonMemberSection = document.getElementById('non-member-section');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');

    // Amount button handlers
    amountBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = this.dataset.amount;
            amountInput.value = amount;
            
            // Visual feedback
            amountBtns.forEach(b => {
                b.classList.remove('bg-primary-500', 'text-white', 'scale-105');
                b.classList.add('bg-primary-50', 'text-primary-700');
            });
            this.classList.remove('bg-primary-50', 'text-primary-700');
            this.classList.add('bg-primary-500', 'text-white', 'scale-105');
        });
    });

    // Member/Non-member toggle
    memberRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'yes') {
                memberSection.classList.remove('hidden');
                nonMemberSection.classList.add('hidden');
                document.getElementById('member_id').required = true;
                document.getElementById('donor_name').required = false;
                document.getElementById('donor_email').required = false;
                // Open Select2 dropdown when member option is selected
                setTimeout(function() {
                    $('#member_id').select2('open');
                }, 100);
            } else {
                memberSection.classList.add('hidden');
                nonMemberSection.classList.remove('hidden');
                document.getElementById('member_id').required = false;
                document.getElementById('donor_name').required = true;
                document.getElementById('donor_email').required = true;
            }
        });
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Disable button and show spinner
        submitBtn.disabled = true;
        btnText.textContent = 'Processing...';
        btnSpinner.classList.remove('hidden');

        const formData = new FormData(form);

        fetch('{{ route("donations.initialize") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                // Initialize Paystack payment
                const handler = PaystackPop.setup({
                    key: '{{ config("services.paystack.public_key") }}',
                    email: data.email,
                    amount: data.amount * 100, // Convert to kobo
                    ref: data.reference,
                    callback: function(response) {
                        window.location.href = '{{ route("donations.verify") }}?reference=' + response.reference;
                    },
                    onClose: function() {
                        // Re-enable button
                        submitBtn.disabled = false;
                        btnText.textContent = 'Proceed to Payment';
                        btnSpinner.classList.add('hidden');
                    }
                });
                handler.openIframe();
            } else {
                // Show validation errors
                let errorMessage = data.message || 'An error occurred. Please try again.';
                if (data.errors) {
                    errorMessage += '\n\n';
                    Object.keys(data.errors).forEach(key => {
                        errorMessage += data.errors[key].join('\n') + '\n';
                    });
                }
                alert(errorMessage);
                console.error('Validation errors:', data.errors);
                submitBtn.disabled = false;
                btnText.textContent = 'Proceed to Payment';
                btnSpinner.classList.add('hidden');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            submitBtn.disabled = false;
            btnText.textContent = 'Proceed to Payment';
            btnSpinner.classList.add('hidden');
        });
    });
});
</script>
@endsection
