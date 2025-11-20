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
        // Check if user is authenticated on web guard
        if (Auth::guard('web')->check()) {
            return redirect('/dashboard');
        }
        
        // Check if user is authenticated on member guard
        if (Auth::guard('member')->check()) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
