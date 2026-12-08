<?php

namespace App\Http\Middleware;

use App\Models\Member;
use Closure;
use Illuminate\Http\Request;

/** Some member benefits (jobs, mentors) are for members whose alumni dues are paid. Staff are not affected. */
class EnsureDuesPaid
{
    public function handle(Request $request, Closure $next, string $feature = 'this section')
    {
        $web = auth()->guard('web')->user();
        $member = auth()->guard('member')->user();

        if (! $web && ! $member) {
            return redirect()->guest(route('login'));
        }
        if ($web && ($web->isAdmin() || (method_exists($web, 'hasRole') && $web->hasRole(['admin', 'super-admin'])))) {
            return $next($request);
        }
        $member ??= Member::where('email', $web->email)->first();

        if ($member && $member->hasPaidDues()) {
            return $next($request);
        }

        return response()->view('dues-required', ['feature' => $feature, 'member' => $member, 'home' => $member && ! $web ? route('member.dashboard') : route('dashboard')], 403);
    }
}
