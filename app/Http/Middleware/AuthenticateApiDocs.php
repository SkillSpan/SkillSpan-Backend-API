<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiDocs
{
    public function handle(Request $request, Closure $next): Response
    {
        $passwordHash = config('api_docs.password_hash');
        $sessionSignature = $request->session()->get('api_docs_password_signature');

        if (! is_string($passwordHash) || $passwordHash === ''
            || ! is_string($sessionSignature)
            || ! hash_equals(hash('sha256', $passwordHash), $sessionSignature)) {
            if ($request->is('docs')) {
                return response()->json(['message' => 'API documentation authentication required.'], 401)
                    ->header('Cache-Control', 'no-store, private');
            }

            return redirect()->route('api-docs.login');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
