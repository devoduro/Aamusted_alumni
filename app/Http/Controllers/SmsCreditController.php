<?php

namespace App\Http\Controllers;

use App\Models\SmsCredit;
use App\Models\SmsCreditTransaction;
use App\Services\SmsCreditService;
use App\Services\SpesoClient;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SmsCreditController extends Controller
{
    /**
     * Display SMS credit dashboard.
     */
    public function index()
    {
        $userCredit = SmsCredit::getOrCreateForUser(Auth::id());
        $recentTransactions = SmsCreditTransaction::where('user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();

        return view('sms.credits.index', compact('userCredit', 'recentTransactions'));
    }

    /**
     * Buying happens from the plans on the index page.
     */
    public function purchase()
    {
        return redirect()->route('message.credits.index');
    }

    /**
     * Get (or create) this user's Speso payment link for buying SMS credits.
     */
    public function link(SmsCreditService $credits)
    {
        if (! SpesoClient::configured()) {
            return response()->json(['status' => false, 'message' => 'Online payment is not set up yet (SPESO_API_KEY).'], 503);
        }
        try {
            $link = $credits->link(Auth::id(), route('message.credits.index'));
        } catch (\Throwable $e) {
            Log::error('SMS credit payment link failed: ' . $e->getMessage());

            return response()->json(['status' => false, 'message' => 'Could not get the purchase link: ' . $e->getMessage()], 502);
        }
        if (empty($link['pay_url'])) {
            return response()->json(['status' => false, 'message' => 'Speso did not return a payment link.'], 502);
        }

        return response()->json(['status' => true, 'url' => $link['pay_url'], 'rate' => (float) config('services.speso.credits_per_ghs', 10)]);
    }

    /**
     * Old links.
     */
    public function verify(Request $request)
    {
        return redirect()->route('message.credits.index');
    }

    /**
     * Admin: Speso sender IDs and SMS wallet balance (JSON for the panel on the credits page).
     */
    public function senderIds()
    {
        $out = ['configured' => SpesoClient::configured(), 'current' => config('services.speso_sms.sender_id'), 'sender_ids' => [], 'wallet' => null, 'error' => null];
        if (! $out['configured']) {
            return response()->json($out);
        }
        try {
            $client = SpesoClient::make();
            $out['sender_ids'] = $client->senderIds()['data'] ?? [];
            $out['wallet'] = $client->wallet()['data']['sms_wallet'] ?? null;
        } catch (\Throwable $e) {
            $out['error'] = $e->getMessage();
        }

        return response()->json($out);
    }

    /**
     * Admin: submit a new sender ID to Speso for approval.
     */
    public function registerSenderId(Request $request)
    {
        $data = $request->validate(['sender_id' => ['required', 'string', 'max:11', 'regex:/^[A-Za-z0-9 ._-]+$/']]);
        try {
            $r = SpesoClient::make()->registerSenderId(trim($data['sender_id']));
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['status' => true, 'message' => $r['message'] ?? 'Submitted.', 'sender_id' => $r['sender_id'] ?? $data['sender_id'], 'state' => $r['status'] ?? 'pending']);
    }

    /**
     * Display transaction history.
     */
    public function transactions(Request $request)
    {
        $userCredit = SmsCredit::getOrCreateForUser(Auth::id());
        $query = SmsCreditTransaction::where('user_id', Auth::id());

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(20);

        // Calculate statistics
        $allTransactions = SmsCreditTransaction::where('user_id', Auth::id())->where('status', 'completed');
        $totalPurchased = $allTransactions->where('type', 'purchase')->sum('credits');
        $totalUsed = $allTransactions->where('type', 'usage')->sum('credits');
        $totalSpent = $allTransactions->where('type', 'purchase')->sum('amount');

        return view('sms.credits.transactions', compact('transactions', 'userCredit', 'totalPurchased', 'totalUsed', 'totalSpent'));
    }

    /**
     * Get current user's credit balance.
     */
    public function balance()
    {
        $userCredit = SmsCredit::getOrCreateForUser(Auth::id());
        
        return response()->json([
            'credits' => $userCredit->credits,
            'balance' => $userCredit->balance
        ]);
    }

    /**
     * Admin: Manually add credits to user.
     */
    public function addCredits(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'credits' => 'required|integer|min:1',
            'description' => 'required|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $userCredit = SmsCredit::getOrCreateForUser($request->user_id);
            $userCredit->addCredits($request->credits, $request->description);

            return response()->json([
                'success' => true,
                'message' => 'Credits added successfully!',
                'new_balance' => $userCredit->credits
            ]);

        } catch (\Exception $e) {
            Log::error('Manual credit addition failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to add credits. Please try again.'
            ], 500);
        }
    }
}
