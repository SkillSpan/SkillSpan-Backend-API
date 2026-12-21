<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelSessionIsFresh
{
    private const IDLE_SECONDS = 2 * 60 * 60;

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return $next($request);
        }

        $lastActivity = $request->session()->get('panel_last_activity_at');
        $expired = Auth::guard('web')->viaRemember()
            || (is_numeric($lastActivity) && now()->timestamp - (int) $lastActivity >= self::IDLE_SECONDS);

        if ($expired) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            if (! $request->routeIs('login')) {
                return redirect()->route('login');
            }

            return $next($request);
        }

        $request->session()->put('panel_last_activity_at', now()->timestamp);

        return $next($request);
    }
}
