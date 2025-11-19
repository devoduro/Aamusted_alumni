@extends('components.app-layout')

@section('title', 'Record Member Payment')
@section('subtitle', 'Record alumni dues, contributions and donations')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12">
            <div class="relative">
                <div class="w-24 h-24 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-300">
                    <i class="fas fa-receipt text-white text-4xl"></i>
                </div>
                <div class="absolute -top-2 -right-2 w-8 h-8 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-plus text-white text-sm"></i>
                </div>
            </div>
            <h1 class="text-4xl font-bold mb-3" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Record Payment</h1>
            <p class="text-slate-600 text-xl font-medium">Create a new member contribution record</p>
            <div class="flex items-center justify-center mt-4 space-x-4">
                <div class="flex items-center text-sm text-slate-500">
                    <i class="fas fa-shield-alt mr-2 text-accent-500"></i>
                    Auto-generated receipt
                </div>
                <div class="flex items-center text-sm text-slate-500">
                    <i class="fas fa-sms mr-2 text-primary-500"></i>
                    SMS notification
                </div>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/40 p-10 relative overflow-hidden">
            <!-- Decorative elements -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full -translate-y-16 translate-x-16 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-secondary-100 to-accent-200 rounded-full translate-y-12 -translate-x-12 opacity-50"></div>
            <form method="POST" action="{{ route('member-payments.store') }}" class="space-y-6">
                @csrf

                <!-- Member Selection -->
                <div class="relative">
                    <label for="member_id" class="block text-sm font-semibold text-slate-700 mb-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-gradient-to-r from-primary-500 to-primary-600 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            Select Member *
                        </div>
                    </label>
                    <div class="relative">
                        <select name="student_id" id="student_id" required class="member-select w-full rounded-2xl border-2 border-slate-200 focus:border-primary-500 focus:ring-4 focus:ring-primary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm @error('student_id') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror">
                            <option value="">Search by name or student ID...</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" 
                                        data-name="{{ $member->first_name }} {{ $member->last_name }}"
                                        data-index="{{ $member->student_id ?? $member->member_id }}"
                                        {{ old('student_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->first_name }} {{ $member->last_name }} ({{ $member->student_id ?? $member->member_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('student_id')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-xs text-slate-500">
                        <i class="fas fa-search mr-1"></i>Type to search by name or student ID
                    </p>
                </div>

                <!-- Payment Type and Amount Row -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Payment Type -->
                    <div class="relative">
                        <label for="payment_type" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-secondary-500 to-secondary-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-tag text-white text-sm"></i>
                                </div>
                                Payment Type *
                            </div>
                        </label>
                        <div class="relative">
                            <select name="payment_type" id="payment_type" required class="w-full rounded-2xl border-2 border-slate-200 focus:border-secondary-500 focus:ring-4 focus:ring-secondary-100 transition-all duration-200 py-4 px-5 text-slate-700 font-medium bg-white/80 backdrop-blur-sm @error('payment_type') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror">
                                <option value="" class="text-slate-400">Choose payment type...</option>
                                @foreach($paymentTypes as $key => $label)
                                    <option value="{{ $key }}" {{ old('payment_type') === $key ? 'selected' : '' }} class="py-2">{{ $label }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <i class="fas fa-chevron-down text-slate-400"></i>
                            </div>
                        </div>
                        @error('payment_type')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div class="relative">
                        <label for="amount" class="block text-sm font-semibold text-slate-700 mb-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-gradient-to-r from-accent-500 to-accent-600 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-coins text-white text-sm"></i>
                                </div>
                                Amount (GHS) *
                            </div>
                        </label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-500 font-semibold">
                                GHS
                            </div>
                            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" min="0.01" required 
                                   class="w-full rounded-2xl border-2 border-slate-200 focus:border-accent-500 focus:ring-4 focus:ring-accent-100 transition-all duration-200 py-4 pl-16 pr-5 text-slate-700 font-semibold text-lg bg-white/80 backdrop-blur-sm @error('amount') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                                   placeholder="0.00">
                        </div>
                        @error('amount')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Payment Date and Method Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Payment Date -->
                    <div>
                        <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-calendar mr-2 text-secondary-500"></i>Payment Date *
                        </label>
                        <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required 
                               class="w-full rounded-xl border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 @error('payment_date') border-red-500 @enderror">
                        @error('payment_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-credit-card mr-2 text-primary-500"></i>Payment Method *
                        </label>
                        <select name="payment_method" id="payment_method" required class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 @error('payment_method') border-red-500 @enderror">
                            <option value="">Select payment method</option>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="mobile_money" {{ old('payment_method') === 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                            <option value="cheque" {{ old('payment_method') === 'cheque' ? 'selected' : '' }}>Cheque</option>
                            <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                            <option value="online" {{ old('payment_method') === 'online' ? 'selected' : '' }}>Online</option>
                        </select>
                        @error('payment_method')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Auto-Generated Numbers Info -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-200">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-magic text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Auto-Generated Documents</h3>
                            <p class="text-slate-600 text-sm">Receipt and invoice numbers will be automatically generated</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center p-3 bg-white/60 rounded-xl">
                            <i class="fas fa-receipt text-green-500 mr-3"></i>
                            <div>
                                <p class="font-semibold text-slate-700 text-sm">Receipt Number</p>
                                <p class="text-slate-500 text-xs">Format: RCP-YYYYMMDD-0001</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-white/60 rounded-xl">
                            <i class="fas fa-file-invoice text-blue-500 mr-3"></i>
                            <div>
                                <p class="font-semibold text-slate-700 text-sm">Invoice Number</p>
                                <p class="text-slate-500 text-xs">Format: INV-YYYY-000001</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label for="receipt_number" class="block text-sm font-semibold text-slate-700 mb-2">
                            Custom Receipt Number (Optional)
                        </label>
                        <input type="text" name="receipt_number" id="receipt_number" value="{{ old('receipt_number') }}" 
                               class="w-full rounded-xl border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition-all duration-200 py-3 px-4 text-slate-700 bg-white/80 backdrop-blur-sm @error('receipt_number') border-red-400 focus:border-red-500 focus:ring-red-100 @enderror"
                               placeholder="Leave empty for auto-generation">
                        @error('receipt_number')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-align-left mr-2 text-primary-500"></i>Description
                    </label>
                    <textarea name="description" id="description" rows="3" 
                              class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 @error('description') border-red-500 @enderror"
                              placeholder="Additional details about the payment (optional)">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-2 text-secondary-500"></i>Notes
                    </label>
                    <textarea name="notes" id="notes" rows="2" 
                              class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 @error('notes') border-red-500 @enderror"
                              placeholder="Internal notes (optional)">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-6 pt-8">
                    <button type="submit" class="flex-1 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-700 rounded-2xl"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-primary-500 via-secondary-500 to-primary-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative px-8 py-4 text-white font-bold text-lg flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-check text-sm"></i>
                            </div>
                            Record Payment
                        </div>
                    </button>
                    <a href="{{ route('member-payments.index') }}" class="flex-1 relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-400 to-slate-500 rounded-2xl"></div>
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-300 to-slate-400 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="relative px-8 py-4 text-white font-bold text-lg flex items-center justify-center">
                            <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-arrow-left text-sm"></i>
                            </div>
                            Cancel
                        </div>
                    </a>
                </div>
            </form>
        </div>

        <!-- SMS Notification Info -->
        <div class="mt-8 bg-blue-50 rounded-2xl p-6 border border-blue-200">
            <div class="flex items-start">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-4 mt-0.5">
                    <i class="fas fa-sms text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">SMS Notification</h3>
                    <p class="text-blue-800 text-sm mb-2">
                        An SMS confirmation will be automatically sent to the member after recording this payment.
                    </p>
                    <ul class="text-blue-800 space-y-1 text-sm">
                        <li>• Payment confirmation with reference number</li>
                        <li>• Amount and payment type details</li>
                        <li>• Thank you message from AAMUSTED Alumni Association</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Payment Types Info -->
        <div class="mt-6 bg-emerald-50 rounded-2xl p-6 border border-emerald-200">
            <div class="flex items-start">
                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-4 mt-0.5">
                    <i class="fas fa-info-circle text-emerald-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-emerald-900 mb-2">Contribution Types</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-emerald-800 text-sm">
                        <div>
                            <p><strong>Alumni Dues:</strong> Annual membership dues</p>
                            <p><strong>General Donation:</strong> General alumni fund</p>
                            <p><strong>Scholarship Fund:</strong> Support for student scholarships</p>
                        </div>
                        <div>
                            <p><strong>Development Fund:</strong> University development projects</p>
                            <p><strong>Event Sponsorship:</strong> Alumni events and programs</p>
                            <p><strong>Special Projects:</strong> Specific alumni initiatives</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom Select2 styling for AAMUSTED brand */
    .select2-container--default .select2-selection--single {
        border: 2px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        height: auto !important;
        padding: 0.75rem 1.25rem !important;
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(8px) !important;
    }
    
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #9E1C60 !important;
        box-shadow: 0 0 0 4px rgba(158, 28, 96, 0.1) !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #334155 !important;
        font-weight: 500 !important;
        line-height: 1.5 !important;
        padding: 0 !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8 !important;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 1rem !important;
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
        border: 2px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        padding: 0.5rem 1rem !important;
    }
    
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #9E1C60 !important;
        outline: none !important;
    }
    
    .select2-results__option {
        padding: 0.75rem 1rem !important;
    }
    
    /* Member info styling in dropdown */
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
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 with custom search
    $('#student_id').select2({
        placeholder: 'Search by name or student ID...',
        allowClear: true,
        width: '100%',
        matcher: function(params, data) {
            // If there are no search terms, return all data
            if ($.trim(params.term) === '') {
                return data;
            }
            
            // Skip if there is no 'children' property
            if (typeof data.text === 'undefined') {
                return null;
            }
            
            // Get the search term
            var term = params.term.toLowerCase();
            
            // Get the option element
            var $option = $(data.element);
            var name = $option.data('name') ? $option.data('name').toLowerCase() : '';
            var index = $option.data('index') ? $option.data('index').toLowerCase() : '';
            var text = data.text.toLowerCase();
            
            // Search in name, index number, or full text
            if (name.indexOf(term) > -1 || index.indexOf(term) > -1 || text.indexOf(term) > -1) {
                return data;
            }
            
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
    
    // Auto-focus on member selection
    setTimeout(function() {
        $('#student_id').select2('open');
    }, 300);
});
</script>
@endpush
@endsection
