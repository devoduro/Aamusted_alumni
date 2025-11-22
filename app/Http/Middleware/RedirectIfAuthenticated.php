<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // Check if user is authenticated on web guard (admin/staff)
        if (Auth::guard('web')->check()) {
            // Always redirect to main dashboard, never to user dashboard
            return redirect('/dashboard');
        }
        
        // Check if user is authenticated on member guard (alumni)
        if (Auth::guard('member')->check()) {
            // Always redirect to main dashboard
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
