@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-secondary-50 to-primary-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gradient-to-r from-primary-600 to-secondary-600 rounded-2xl flex items-center justify-center transform rotate-3 hover:rotate-6 transition-transform">
                    <i class="fas fa-cog text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-primary-600 via-secondary-600 to-primary-800 bg-clip-text text-transparent">
                        API Configuration
                    </h1>
                    <p class="text-gray-600 mt-1">Manage SMS and Payment Gateway Settings</p>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-accent-50 border-l-4 border-accent-500 p-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-accent-600 text-xl mr-3"></i>
                    <p class="text-accent-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- SMS Configuration -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden backdrop-blur-sm bg-white/90">
                <!-- Header -->
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-sms text-white text-2xl"></i>
                            <h2 class="text-xl font-bold text-white">SMS Configuration (MNotify)</h2>
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($smsStatus['status'] === 'success')
                                <span class="px-3 py-1 bg-accent-500 text-white text-xs font-semibold rounded-full flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i> Connected
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full flex items-center">
                                    <i class="fas fa-times-circle mr-1"></i> Disconnected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Status Info -->
                <div class="px-6 py-4 bg-gradient-to-r from-primary-50 to-secondary-50 border-b border-gray-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-lg font-semibold {{ $smsStatus['status'] === 'success' ? 'text-accent-600' : 'text-red-600' }}">
                                {{ ucfirst($smsStatus['status']) }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">SMS Balance</p>
                            <p class="text-lg font-semibold text-primary-600">
                                {{ number_format($smsStatus['balance'] ?? 0) }} Credits
                            </p>
                        </div>
                    </div>
                    @if($smsStatus['message'])
                        <p class="text-sm text-gray-600 mt-2">{{ $smsStatus['message'] }}</p>
                    @endif
                </div>

                <!-- Form -->
                <form action="{{ route('admin.api-config.sms.update') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key text-primary-500 mr-2"></i>API Key
                        </label>
                        <input type="text" name="api_key" value="{{ old('api_key', $smsConfig['api_key']) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Enter your MNotify API Key" required>
                        @error('api_key')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-signature text-secondary-500 mr-2"></i>Sender ID
                        </label>
                        <input type="text" name="sender_id" value="{{ old('sender_id', $smsConfig['sender_id']) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500"
                               placeholder="e.g., AAMUSTED" maxlength="11" required>
                        <p class="text-xs text-gray-500 mt-1">Maximum 11 characters</p>
                        @error('sender_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-primary-700 hover:to-primary-800 transition-all transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Save Configuration
                        </button>
                        <button type="button" onclick="testSmsConnection()" class="px-6 py-3 bg-accent-600 text-white rounded-xl font-semibold hover:bg-accent-700 transition-all">
                            <i class="fas fa-vial mr-2"></i>Test
                        </button>
                    </div>
                </form>

                <!-- Test SMS Section -->
                <div class="px-6 pb-6">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fas fa-paper-plane text-primary-500 mr-2"></i>Send Test SMS
                        </h3>
                        <div class="space-y-3">
                            <input type="tel" id="test_phone" placeholder="Phone Number (e.g., 0241234567)" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                            <textarea id="test_message" placeholder="Test message..." rows="2" maxlength="160"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"></textarea>
                            <button onclick="sendTestSms()" class="w-full bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-all">
                                <i class="fas fa-paper-plane mr-2"></i>Send Test SMS
                            </button>
                        </div>
                        <div id="sms-test-result" class="mt-3"></div>
                    </div>
                </div>
            </div>

            <!-- Payment Configuration -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden backdrop-blur-sm bg-white/90">
                <!-- Header -->
                <div class="bg-gradient-to-r from-accent-600 to-accent-700 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-credit-card text-white text-2xl"></i>
                            <h2 class="text-xl font-bold text-white">Payment Configuration (Paystack)</h2>
                        </div>
                        <div class="flex items-center space-x-2">
                            @if($paymentStatus['status'] === 'success')
                                <span class="px-3 py-1 bg-white text-accent-700 text-xs font-semibold rounded-full flex items-center">
                                    <i class="fas fa-check-circle mr-1"></i> Connected
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded-full flex items-center">
                                    <i class="fas fa-times-circle mr-1"></i> Disconnected
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Status Info -->
                <div class="px-6 py-4 bg-gradient-to-r from-accent-50 to-secondary-50 border-b border-gray-200">
                    <div class="grid grid-cols-1 gap-2">
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="text-lg font-semibold {{ $paymentStatus['status'] === 'success' ? 'text-accent-600' : 'text-red-600' }}">
                                {{ ucfirst($paymentStatus['status']) }}
                            </p>
                        </div>
                    </div>
                    @if($paymentStatus['message'])
                        <p class="text-sm text-gray-600 mt-2">{{ $paymentStatus['message'] }}</p>
                    @endif
                </div>

                <!-- Form -->
                <form action="{{ route('admin.api-config.payment.update') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key text-accent-500 mr-2"></i>Public Key
                        </label>
                        <input type="text" name="public_key" value="{{ old('public_key', $paystackConfig['public_key']) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-accent-500 focus:border-accent-500"
                               placeholder="pk_test_..." required>
                        @error('public_key')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-lock text-accent-500 mr-2"></i>Secret Key
                        </label>
                        <input type="password" name="secret_key" value="{{ old('secret_key', $paystackConfig['secret_key']) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-accent-500 focus:border-accent-500"
                               placeholder="sk_test_..." required>
                        @error('secret_key')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-envelope text-secondary-500 mr-2"></i>Merchant Email
                        </label>
                        <input type="email" name="merchant_email" value="{{ old('merchant_email', $paystackConfig['merchant_email']) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-secondary-500 focus:border-secondary-500"
                               placeholder="merchant@aamusted.edu.gh" required>
                        @error('merchant_email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-accent-600 to-accent-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-accent-700 hover:to-accent-800 transition-all transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>Save Configuration
                        </button>
                        <button type="button" onclick="testPaymentConnection()" class="px-6 py-3 bg-primary-600 text-white rounded-xl font-semibold hover:bg-primary-700 transition-all">
                            <i class="fas fa-vial mr-2"></i>Test
                        </button>
                    </div>
                </form>

                <!-- Payment Info -->
                <div class="px-6 pb-6">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                        <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
                            <i class="fas fa-info-circle text-accent-500 mr-2"></i>Setup Instructions
                        </h3>
                        <ol class="text-sm text-gray-600 space-y-1 list-decimal list-inside">
                            <li>Create a Paystack account at <a href="https://paystack.com" target="_blank" class="text-accent-600 hover:underline">paystack.com</a></li>
                            <li>Get your API keys from Settings → API Keys & Webhooks</li>
                            <li>Use test keys for testing, live keys for production</li>
                            <li>Set webhook URL: <code class="bg-gray-200 px-2 py-1 rounded text-xs">{{ url('/api/paystack/webhook') }}</code></li>
                        </ol>
                    </div>
                </div>
            </div>

        </div>

        <!-- Documentation Section -->
        <div class="mt-8 bg-white rounded-2xl shadow-xl p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-book text-primary-600 mr-3"></i>API Documentation
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-primary-50 rounded-xl p-4 border border-primary-200">
                    <h3 class="font-semibold text-primary-800 mb-2 flex items-center">
                        <i class="fas fa-sms text-primary-600 mr-2"></i>MNotify SMS API
                    </h3>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• <strong>Provider:</strong> MNotify (Ghana)</li>
                        <li>• <strong>Documentation:</strong> <a href="https://mnotify.com/docs" target="_blank" class="text-primary-600 hover:underline">mnotify.com/docs</a></li>
                        <li>• <strong>Support:</strong> support@mnotify.com</li>
                        <li>• <strong>Cost:</strong> ~GHS 0.03 per SMS</li>
                    </ul>
                </div>
                <div class="bg-accent-50 rounded-xl p-4 border border-accent-200">
                    <h3 class="font-semibold text-accent-800 mb-2 flex items-center">
                        <i class="fas fa-credit-card text-accent-600 mr-2"></i>Paystack Payment API
                    </h3>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• <strong>Provider:</strong> Paystack (Nigeria/Ghana)</li>
                        <li>• <strong>Documentation:</strong> <a href="https://paystack.com/docs" target="_blank" class="text-accent-600 hover:underline">paystack.com/docs</a></li>
                        <li>• <strong>Support:</strong> support@paystack.com</li>
                        <li>• <strong>Fee:</strong> 1.5% + GHS 0.50 per transaction</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function testSmsConnection() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Testing...';

    fetch('{{ route("admin.api-config.sms.test") }}')
        .then(response => response.json())
        .then(data => {
            alert(data.status === 'success' 
                ? '✅ SMS Connection Successful!\nBalance: ' + data.balance + ' credits'
                : '❌ Connection Failed: ' + data.message
            );
        })
        .catch(error => {
            alert('❌ Error: ' + error.message);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

function testPaymentConnection() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Testing...';

    fetch('{{ route("admin.api-config.payment.test") }}')
        .then(response => response.json())
        .then(data => {
            alert(data.status === 'success' 
                ? '✅ Payment Gateway Connected Successfully!'
                : '❌ Connection Failed: ' + data.message
            );
        })
        .catch(error => {
            alert('❌ Error: ' + error.message);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
        });
}

function sendTestSms() {
    const phone = document.getElementById('test_phone').value;
    const message = document.getElementById('test_message').value;
    const resultDiv = document.getElementById('sms-test-result');

    if (!phone || !message) {
        resultDiv.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg text-sm">Please enter both phone number and message</div>';
        return;
    }

    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';

    fetch('{{ route("admin.api-config.sms.send-test") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ phone, message })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = '<div class="bg-accent-50 border border-accent-200 text-accent-700 px-4 py-2 rounded-lg text-sm"><i class="fas fa-check-circle mr-2"></i>' + data.message + '</div>';
        } else {
            resultDiv.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg text-sm"><i class="fas fa-times-circle mr-2"></i>' + data.message + '</div>';
        }
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg text-sm"><i class="fas fa-times-circle mr-2"></i>Error: ' + error.message + '</div>';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
    });
}
</script>
@endsection
