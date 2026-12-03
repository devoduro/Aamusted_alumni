<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple implementation to handle this behavior.
    |
    */

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset')->with(['token' => $token, 'email' => $request->email, 'ref' => $request->query('ref')]);
    }

    public function reset(Request $request)
    {
        $isSms = str_starts_with((string) $request->input('ref'), 'sms:');
        $rules = [
            'token' => 'required',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ];
        $rules += $isSms ? ['ref' => 'required|string'] : ['email' => 'required|email'];
        $request->validate($rules, [
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.letters' => 'Password must contain at least one letter.',
            'password.numbers' => 'Password must contain at least one number.',
        ]);

        $invalid = back()->withInput($request->only('email'))->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);

        try {
            if ($isSms) {
                $member = $this->memberFromSmsToken($request->input('ref'), $request->input('token'));
                if (! $member) {
                    return $invalid;
                }
                $this->applyMemberPassword($member, $request->password);
                DB::table('password_reset_tokens')->where('email', 'sms:' . $member->id)->delete();

                return redirect()->route('login')->with('status', 'Your password has been reset. You can now sign in.');
            }

            $isMember = Member::where('email', $request->email)->exists();
            $status = Password::broker($isMember ? 'members' : 'users')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) use ($isMember) {
                    $isMember ? $this->applyMemberPassword($user, $password) : $this->applyUserPassword($user, $password);
                    event(new PasswordReset($user));
                }
            );

            return $status === Password::PASSWORD_RESET
                ? redirect()->route('login')->with('status', 'Your password has been reset. You can now sign in.')
                : $invalid;
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['email' => 'An error occurred while resetting your password. Please try again.']);
        }
    }

    private function memberFromSmsToken(string $ref, string $token): ?Member
    {
        $row = DB::table('password_reset_tokens')->where('email', $ref)->first();
        if (! $row || now()->diffInMinutes(Carbon::parse($row->created_at), true) > 60 || ! Hash::check($token, $row->token)) {
            return null;
        }

        return Member::find((int) substr($ref, 4));
    }

    private function applyMemberPassword(Member $member, string $password): void
    {
        $member->forceFill([
            'password' => Hash::make($password),
            'is_first_login' => false,
            'force_password_change' => false,
            'last_password_change' => now(),
        ]); // members have no remember_token column
        $member->save();
    }

    private function applyUserPassword(User $user, string $password): void
    {
        $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
        $user->save();
        // Sign the account out everywhere else: whoever held the old password loses access.
        DB::table('sessions')->where('user_id', $user->id)->delete();
    }
}
