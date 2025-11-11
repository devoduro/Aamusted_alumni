<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class ApiConfigController extends Controller
{
    /**
     * Show API configuration page
     */
    public function index()
    {
        // Get current configurations
        $smsConfig = [
            'provider' => config('services.mnotify.provider', 'mnotify'),
            'api_key' => config('services.mnotify.api_key'),
            'sender_id' => config('services.mnotify.sender_id'),
            'base_url' => config('services.mnotify.base_url'),
        ];

        $paystackConfig = [
            'public_key' => config('services.paystack.public_key'),
            'secret_key' => config('services.paystack.secret_key'),
            'merchant_email' => config('services.paystack.merchant_email'),
            'callback_url' => config('services.paystack.callback_url'),
        ];

        // Test connection status
        $smsStatus = $this->testSmsConnection();
        $paymentStatus = $this->testPaymentConnection();

        return view('admin.api-config.index', compact(
            'smsConfig',
            'paystackConfig',
            'smsStatus',
            'paymentStatus'
        ));
    }

    /**
     * Update SMS configuration
     */
    public function updateSmsConfig(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
            'sender_id' => 'required|string|max:11',
        ]);

        try {
            $this->updateEnvFile([
                'MNOTIFY_API_KEY' => $request->api_key,
                'MNOTIFY_SENDER_ID' => $request->sender_id,
            ]);

            // Clear config cache
            Artisan::call('config:clear');

            return redirect()->back()->with('success', 'SMS configuration updated successfully!');
        } catch (\Exception $e) {
            Log::error('SMS Config Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update SMS configuration: ' . $e->getMessage());
        }
    }

    /**
     * Update Payment configuration
     */
    public function updatePaymentConfig(Request $request)
    {
        $request->validate([
            'public_key' => 'required|string',
            'secret_key' => 'required|string',
            'merchant_email' => 'required|email',
        ]);

        try {
            $this->updateEnvFile([
                'PAYSTACK_PUBLIC_KEY' => $request->public_key,
                'PAYSTACK_SECRET_KEY' => $request->secret_key,
                'PAYSTACK_MERCHANT_EMAIL' => $request->merchant_email,
            ]);

            // Clear config cache
            Artisan::call('config:clear');

            return redirect()->back()->with('success', 'Payment configuration updated successfully!');
        } catch (\Exception $e) {
            Log::error('Payment Config Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update payment configuration: ' . $e->getMessage());
        }
    }

    /**
     * Test SMS API connection
     */
    public function testSms()
    {
        $result = $this->testSmsConnection();
        
        return response()->json($result);
    }

    /**
     * Test Payment API connection
     */
    public function testPayment()
    {
        $result = $this->testPaymentConnection();
        
        return response()->json($result);
    }

    /**
     * Send test SMS
     */
    public function sendTestSms(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:160',
        ]);

        try {
            $apiKey = config('services.mnotify.api_key');
            $senderId = config('services.mnotify.sender_id');
            $baseUrl = config('services.mnotify.base_url', 'https://sms.pastechsolutions.com');

            if (!$apiKey) {
                return response()->json([
                    'success' => false,
                    'message' => 'SMS API key not configured'
                ], 400);
            }

            $url = $baseUrl . '/smsapi?' . http_build_query([
                'key' => $apiKey,
                'to' => $this->formatPhoneNumber($request->phone),
                'msg' => $request->message,
                'sender_id' => $senderId
            ]);

            $response = Http::timeout(30)->get($url);
            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === '1000') {
                return response()->json([
                    'success' => true,
                    'message' => 'Test SMS sent successfully!',
                    'data' => $data
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $data['message'] ?? 'Failed to send test SMS',
                'data' => $data
            ], 400);

        } catch (\Exception $e) {
            Log::error('Test SMS Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test SMS connection
     */
    private function testSmsConnection()
    {
        try {
            $apiKey = config('services.mnotify.api_key');
            $baseUrl = config('services.mnotify.base_url', 'https://sms.pastechsolutions.com');

            if (!$apiKey) {
                return [
                    'status' => 'error',
                    'message' => 'API key not configured',
                    'balance' => 0
                ];
            }

            // Get balance to test connection
            $url = $baseUrl . '/smsapi?key=' . $apiKey . '&action=balance';
            $response = Http::timeout(10)->get($url);
            $data = $response->json();

            if ($response->successful() && isset($data['balance'])) {
                return [
                    'status' => 'success',
                    'message' => 'Connected successfully',
                    'balance' => $data['balance']
                ];
            }

            return [
                'status' => 'error',
                'message' => 'Invalid API credentials',
                'balance' => 0
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Connection failed: ' . $e->getMessage(),
                'balance' => 0
            ];
        }
    }

    /**
     * Test Payment connection
     */
    private function testPaymentConnection()
    {
        try {
            $secretKey = config('services.paystack.secret_key');

            if (!$secretKey) {
                return [
                    'status' => 'error',
                    'message' => 'Secret key not configured'
                ];
            }

            // Test Paystack connection
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
            ])->get('https://api.paystack.co/transaction');

            if ($response->successful()) {
                return [
                    'status' => 'success',
                    'message' => 'Connected successfully'
                ];
            }

            return [
                'status' => 'error',
                'message' => 'Invalid API credentials'
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Connection failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update .env file
     */
    private function updateEnvFile(array $data)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        foreach ($data as $key => $value) {
            // Escape special characters in value
            $value = str_replace('"', '\"', $value);
            
            // Check if key exists
            if (preg_match("/^{$key}=.*/m", $envContent)) {
                // Update existing key
                $envContent = preg_replace(
                    "/^{$key}=.*/m",
                    "{$key}=\"{$value}\"",
                    $envContent
                );
            } else {
                // Add new key
                $envContent .= "\n{$key}=\"{$value}\"";
            }
        }

        File::put($envPath, $envContent);
    }

    /**
     * Format phone number
     */
    private function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if not present
        if (strlen($phone) == 10 && substr($phone, 0, 1) == '0') {
            $phone = '233' . substr($phone, 1);
        } elseif (strlen($phone) == 9) {
            $phone = '233' . $phone;
        }
        
        return $phone;
    }
}
