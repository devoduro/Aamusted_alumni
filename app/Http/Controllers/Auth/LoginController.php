<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen.
    |
    */

    /**
     * Get the post-login redirect path for the user.
     *
     * @return string
     */
    protected function redirectTo()
    {
        // All users (admin, staff, alumni) go to /dashboard
        return '/dashboard';
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
    /**
     * Show the application's login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        // If user is already logged in, redirect to dashboard
        if (Auth::guard('web')->check() || Auth::guard('member')->check()) {
            return redirect('/dashboard');
        }
        
        return view('auth.login');
    }
    
    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        // If already logged in, redirect to dashboard
        if (Auth::guard('web')->check() || Auth::guard('member')->check()) {
            return redirect('/dashboard')->with('info', 'You are already logged in.');
        }
        
        $this->validateLogin($request);

        if ($this->attemptLogin($request)) {
            // Clear login attempts on successful login
            $this->clearLoginAttempts($request);
            return $this->sendLoginResponse($request);
        }

        return $this->sendFailedLoginResponse($request);
    }
    
    /**
     * Validate the user login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|string', // Allow both email and student_id
            'password' => 'required|string',
        ]);
    }
    
    /**
     * Attempt to log the user into the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        // Trim whitespace from inputs to prevent login issues
        $loginField = trim($request->input('email'));
        $password = $request->input('password');
        
        // First, try to authenticate as a User (admin/staff) with email
        $credentials = ['email' => $loginField, 'password' => $password];
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return true;
        }
        
        // Try to authenticate as a Member (alumni) with email
        if (Auth::guard('member')->attempt($credentials, $request->boolean('remember'))) {
            return true;
        }
        
        // If email fails, try with student_id for members
        $studentCredentials = ['student_id' => $loginField, 'password' => $password];
        if (Auth::guard('member')->attempt($studentCredentials, $request->boolean('remember'))) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Send the response after the user was authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendLoginResponse(Request $request)
    {
        // Regenerate session to prevent fixation attacks
        $request->session()->regenerate();
        
        // Set last activity timestamp
        $request->session()->put('last_activity', time());
        
        // Check which guard was used for authentication
        $user = Auth::guard('web')->user() ?? Auth::guard('member')->user();
        
        if (!$user) {
            // If no user found, something went wrong
            return $this->sendFailedLoginResponse($request);
        }
        
        $redirectPath = $this->redirectTo();
        
        // Log successful login
        try {
            if (Auth::guard('web')->check()) {
                $userRole = $user->role === \App\Models\User::ROLE_ADMIN ? 'Admin' : 'User';
                app(ActivityLogger::class)->log('login', $userRole . ' logged in successfully. Role: ' . $user->role . ', Redirecting to: ' . $redirectPath);
            } else {
                app(ActivityLogger::class)->log('login', 'Member logged in successfully. Email: ' . $user->email . ', Redirecting to: ' . $redirectPath);
            }
        } catch (\Exception $e) {
            // Log error but don't fail login
            \Log::error('Activity logging failed: ' . $e->getMessage());
        }

        return redirect()->intended($redirectPath);
    }
    
    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'email' => ['These credentials do not match our records. Please check your email/student ID and password.'],
        ]);
    }
    
    /**
     * Clear the login locks for the given user credentials.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function clearLoginAttempts(Request $request)
    {
        // Clear any throttling if implemented
    }
    
    /**
     * Determine if the user has too many failed login attempts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function hasTooManyLoginAttempts(Request $request)
    {
        return false; // Implement throttling if needed
    }
    
    /**
     * Increment the login attempts for the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function incrementLoginAttempts(Request $request)
    {
        // Implement if using throttling
    }
    
    /**
     * Redirect the user after determining they are locked out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendLockoutResponse(Request $request)
    {
        // Implement if using throttling
        return back();
    }
    
    /**
     * Fire an event when a lockout occurs.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function fireLockoutEvent(Request $request)
    {
        // Implement if using throttling
    }
    
    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Log logout activity before logging out
        if (Auth::guard('web')->check()) {
            app(ActivityLogger::class)->log('logout', 'User logged out');
            Auth::guard('web')->logout();
        } elseif (Auth::guard('member')->check()) {
            app(ActivityLogger::class)->log('logout', 'Member logged out');
            Auth::guard('member')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
