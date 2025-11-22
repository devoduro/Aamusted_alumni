<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm()
    {
        // If already logged in as admin, redirect to dashboard
        if (Auth::guard('web')->check() && Auth::user()->isAdmin()) {
            return redirect('/dashboard');
        }
        
        return view('auth.admin-login');
    }
    
    /**
     * Handle admin login request.
     */
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);
        
        // Trim whitespace from email
        $email = trim($request->input('email'));
        $password = $request->input('password');
        
        // Log the attempt for debugging
        \Log::info('Admin login attempt', ['email' => $email]);
        
        // Attempt to authenticate
        $credentials = ['email' => $email, 'password' => $password];
        
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::guard('web')->user();
            
            \Log::info('Authentication successful', ['user' => $user->email, 'role' => $user->role]);
            
            // Check if user is actually an admin
            if (!$user->isAdmin()) {
                \Log::warning('Non-admin tried to access admin portal', ['user' => $user->email, 'role' => $user->role]);
                
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                throw ValidationException::withMessages([
                    'email' => ['Access denied. This portal is for administrators only.'],
                ]);
            }
            
            // Regenerate session
            $request->session()->regenerate();
            
            \Log::info('Admin logged in successfully', ['user' => $user->email]);
            
            // Log successful admin login
            try {
                app(\App\Services\ActivityLogger::class)->log(
                    'admin_login', 
                    'Admin logged in successfully: ' . $user->name
                );
            } catch (\Exception $e) {
                \Log::error('Activity logging failed: ' . $e->getMessage());
            }
            
            return redirect()->intended('/dashboard');
        }
        
        // Authentication failed
        \Log::warning('Admin authentication failed', ['email' => $email]);
        
        throw ValidationException::withMessages([
            'email' => ['These credentials do not match our records or you do not have admin access.'],
        ]);
    }
    
    /**
     * Log the admin out.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}
