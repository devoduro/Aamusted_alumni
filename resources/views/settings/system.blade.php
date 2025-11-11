@extends('components.app-layout')

@section('title', 'System Settings')
@section('subtitle', 'Configure general system settings and preferences')

@section('content')
<!-- Enhanced System Settings with AAMUSTED Brand -->
<div class="relative min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-gradient-to-br from-primary-100 to-secondary-200 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -top-5 -right-5 w-32 h-32 bg-gradient-to-br from-secondary-100 to-accent-200 rounded-full opacity-20 blur-2xl"></div>
    </div>
    
    <div class="relative z-10 px-4 sm:px-6 lg:px-8 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Enhanced Header -->
            <div class="backdrop-blur-sm bg-white/80 rounded-3xl shadow-xl p-8 border border-white/20 mb-8">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 rounded-2xl flex items-center justify-center shadow-2xl transform rotate-3 hover:rotate-6 transition-transform duration-300">
                        <i class="fas fa-cogs text-white text-2xl"></i>
                    </div>
                    
                    <!-- Settings Badge -->
                    <div class="inline-flex items-center px-4 py-2 bg-secondary-100 text-secondary-800 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-wrench mr-2"></i>
                        System Configuration
                    </div>
                    
                    <div>
                        <h2 class="text-3xl font-bold mb-2" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">System Settings</h2>
                        <p class="text-gray-600">Configure general system settings and preferences for the AAMUSTED Alumni management system.</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-accent-50 border-l-4 border-accent-500 text-accent-700 rounded-xl shadow-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

    <form action="{{ route('settings.system.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

            <!-- Enhanced Institution Information -->
            <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-8 border border-white/20 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-600 to-primary-800 rounded-2xl flex items-center justify-center shadow-xl mr-4">
                        <i class="fas fa-university text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Institution Information</h3>
                        <p class="text-gray-600 text-sm">Configure basic institution details</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="institution_name" class="block text-sm font-bold text-gray-800 mb-2">Institution Name</label>
                        <input type="text" name="institution_name" id="institution_name" value="{{ $settings->where('key', 'institution_name')->first()->value ?? old('institution_name') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20 transition-all duration-300">
                    </div>
                    
                    <div>
                        <label for="institution_code" class="block text-sm font-bold text-gray-800 mb-2">Institution Code</label>
                        <input type="text" name="institution_code" id="institution_code" value="{{ $settings->where('key', 'institution_code')->first()->value ?? old('institution_code') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-secondary-500 focus:ring-4 focus:ring-secondary-500/20 transition-all duration-300">
                    </div>
                    
                    <div>
                        <label for="institution_address" class="block text-sm font-bold text-gray-800 mb-2">Address</label>
                        <textarea name="institution_address" id="institution_address" rows="3" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-accent-500 focus:ring-4 focus:ring-accent-500/20 transition-all duration-300">{{ $settings->where('key', 'institution_address')->first()->value ?? old('institution_address') }}</textarea>
                    </div>
                    
                    <div>
                        <label for="institution_contact" class="block text-sm font-bold text-gray-800 mb-2">Contact Information</label>
                        <textarea name="institution_contact" id="institution_contact" rows="3" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20 transition-all duration-300">{{ $settings->where('key', 'institution_contact')->first()->value ?? old('institution_contact') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Enhanced Print Settings -->
            <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-8 border border-white/20 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-secondary-600 to-secondary-800 rounded-2xl flex items-center justify-center shadow-xl mr-4">
                        <i class="fas fa-print text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Print Settings</h3>
                        <p class="text-gray-600 text-sm">Configure document printing preferences</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="transcript_prefix" class="block text-sm font-bold text-gray-800 mb-2">Print Number Prefix</label>
                        <input type="text" name="transcript_prefix" id="transcript_prefix" value="{{ $settings->where('key', 'transcript_prefix')->first()->value ?? old('transcript_prefix') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-secondary-500 focus:ring-4 focus:ring-secondary-500/20 transition-all duration-300">
                        <p class="mt-2 text-xs text-gray-500">Prefix for Print numbers (e.g., TR-)</p>
                    </div>
                    
                    <div>
                        <label for="transcript_footer" class="block text-sm font-bold text-gray-800 mb-2">Print Footer Text</label>
                        <input type="text" name="transcript_footer" id="transcript_footer" value="{{ $settings->where('key', 'transcript_footer')->first()->value ?? old('transcript_footer') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-accent-500 focus:ring-4 focus:ring-accent-500/20 transition-all duration-300">
                    </div>
                    
                    <div>
                        <label for="transcript_signature" class="block text-sm font-bold text-gray-800 mb-2">Signature Title</label>
                        <input type="text" name="transcript_signature" id="transcript_signature" value="{{ $settings->where('key', 'transcript_signature')->first()->value ?? old('transcript_signature') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20 transition-all duration-300">
                        <p class="mt-2 text-xs text-gray-500">Title of the person signing transcripts</p>
                    </div>
                    
                    <div>
                        <label for="transcript_watermark" class="block text-sm font-bold text-gray-800 mb-2">Watermark Text</label>
                        <input type="text" name="transcript_watermark" id="transcript_watermark" value="{{ $settings->where('key', 'transcript_watermark')->first()->value ?? old('transcript_watermark') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-secondary-500 focus:ring-4 focus:ring-secondary-500/20 transition-all duration-300">
                    </div>
                </div>
            </div>
            
            <!-- Enhanced Email Settings -->
            <div class="backdrop-blur-sm bg-white/90 rounded-3xl shadow-xl p-8 border border-white/20 mb-6">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-accent-600 to-accent-800 rounded-2xl flex items-center justify-center shadow-xl mr-4">
                        <i class="fas fa-envelope text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold" style="background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 50%, #9E1C60 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Email Settings</h3>
                        <p class="text-gray-600 text-sm">Configure email communication settings</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email_from_address" class="block text-sm font-bold text-gray-800 mb-2">From Email Address</label>
                        <input type="email" name="email_from_address" id="email_from_address" value="{{ $settings->where('key', 'email_from_address')->first()->value ?? old('email_from_address') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-accent-500 focus:ring-4 focus:ring-accent-500/20 transition-all duration-300">
                    </div>
                    
                    <div>
                        <label for="email_from_name" class="block text-sm font-bold text-gray-800 mb-2">From Name</label>
                        <input type="text" name="email_from_name" id="email_from_name" value="{{ $settings->where('key', 'email_from_name')->first()->value ?? old('email_from_name') }}" class="w-full px-4 py-3 rounded-xl border-2 border-gray-300 shadow-lg focus:border-primary-500 focus:ring-4 focus:ring-primary-500/20 transition-all duration-300">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-primary-600 to-secondary-600 text-white font-semibold rounded-2xl hover:from-primary-700 hover:to-secondary-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-save mr-3"></i>
                    Save Settings
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection
