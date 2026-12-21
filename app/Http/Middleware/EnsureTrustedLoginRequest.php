<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTrustedLoginRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        // HTML forms can submit across sites without CORS. Login accepts JSON
        // only, so a cross-site browser request must pass a CORS preflight.
        if (! $request->isJson()) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Login requires a JSON request.',
                'code' => 'LOGIN_JSON_REQUIRED',
            ], 415);
        }

        $origin = rtrim((string) $request->header('Origin', ''), '/');

        // Non-browser API clients commonly omit Origin. A browser sending
        // cross-site JSON must include Origin for its preflight and request.
        if ($origin !== '') {
            $allowed = array_map(
                static fn (string $value): string => rtrim($value, '/'),
                array_filter(config('cors.allowed_origins', []), 'is_string')
            );
            $allowed[] = $request->getSchemeAndHttpHost();

            if (! in_array($origin, $allowed, true)) {
                return new JsonResponse([
                    'success' => false,
                    'message' => 'The request origin could not be verified.',
                    'code' => 'CSRF_ORIGIN_MISMATCH',
                ], 419);
            }
        }

        return $next($request);
    }
}
