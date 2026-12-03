<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Services\MNotifyService;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes methods for sending these notifications from your application
    | to your users.
    |
    */

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    
    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }
    
    /**
     * Send a reset link. Accepts an email (alumni, admin or staff) or a phone number (alumni).
     * The response is always the same so the form cannot be used to discover who has an account.
     */
    public function sendResetLinkEmail(Request $request, MNotifyService $sms)
    {
        $data = $request->validate(['login' => 'required|string|max:120']);
        $login = trim($data['login']);
        $generic = back()->with('status', 'If an account matches, a reset link is on its way. It expires in 60 minutes.');

        try {
            if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
                $member = Member::where('email', $login)->where('is_active', true)->first();
                if ($member) {
                    Password::broker('members')->sendResetLink(['email' => $login]);
                } elseif (User::where('email', $login)->exists()) {
                    Password::broker('users')->sendResetLink(['email' => $login]);
                }

                return $generic;
            }

            // Phone number: alumni who never gave an email can still reset by SMS.
            $phone = Phone::clean($login);
            if ($phone && strlen($phone) === 10) {
                // Phones are stored in free formats ("+233 24 123 4567", "024-123-4567"), so compare digits only.
                $variants = [$phone, '233' . substr($phone, 1), substr($phone, 1)];
                $matches = Member::where('is_active', true)
                    ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone,' ',''),'+',''),'-',''),'(',''),')','') IN (?,?,?)", $variants)
                    ->limit(2)->get();
                $member = $matches->count() === 1 ? $matches->first() : null; // ambiguous numbers are never reset by SMS

                if ($member && $this->throttleOk($member)) {
                    $token = Str::random(48);
                    DB::table('password_reset_tokens')->updateOrInsert(
                        ['email' => 'sms:' . $member->id],
                        ['token' => Hash::make($token), 'created_at' => now()]
                    );
                    $url = route('password.reset', ['token' => $token, 'ref' => 'sms:' . $member->id]);
                    $sms->sendSMS($member->phone, "USTED Alumni: reset your password here (valid 60 min): {$url} If you did not ask for this, ignore it.");
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $generic;
    }

    /** One SMS reset per member per minute. */
    private function throttleOk(Member $member): bool
    {
        $row = DB::table('password_reset_tokens')->where('email', 'sms:' . $member->id)->first();

        return ! $row || now()->diffInSeconds(\Illuminate\Support\Carbon::parse($row->created_at), true) >= 60;
    }
}
