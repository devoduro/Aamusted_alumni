<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/** Logs full page views after the response is built. Never breaks a request: logging errors are only reported. */
class TrackVisits
{
    private const SKIP = ['webhooks/*', 'up', 'livewire/*', '_debugbar/*', 'storage/*', 'build/*', '*/status', 'dues/topup/*', 'api/*'];

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson() || $request->is(self::SKIP)
            || $response->getStatusCode() >= 400 || ! str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            || $this->looksLikeBot($request)) {
            return;
        }

        try {
            SiteVisit::create([
                'member_id' => Auth::guard('member')->id(),
                'user_id' => Auth::guard('web')->id(),
                'visitor' => substr(hash('sha256', $request->hasSession() ? $request->session()->getId() : $request->ip() . $request->userAgent()), 0, 40),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
                'path' => Str::limit('/' . ltrim($request->path(), '/'), 250, ''),
                'route_name' => Str::limit((string) $request->route()?->getName(), 118, '') ?: null,
                'referrer' => Str::limit((string) $request->headers->get('referer'), 250, '') ?: null,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function looksLikeBot(Request $request): bool
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|curl|wget|python-requests|headless/i', (string) $request->userAgent());
    }
}
