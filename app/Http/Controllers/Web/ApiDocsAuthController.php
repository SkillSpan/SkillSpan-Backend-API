<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ApiDocsAuthController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        if ($this->hasAccess($request)) {
            return redirect()->route('l5-swagger.default.api');
        }

        return response()->view('api-docs.login')->header('Cache-Control', 'no-store, private');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $expectedUsername = config('api_docs.username');
        $passwordHash = config('api_docs.password_hash');

        if (! is_string($expectedUsername) || ! is_string($passwordHash) || $passwordHash === '') {
            abort(503, 'API documentation access is not configured.');
        }

        $usernameMatches = hash_equals($expectedUsername, $credentials['username']);
        $passwordMatches = password_verify($credentials['password'], $passwordHash);

        if (! $usernameMatches || ! $passwordMatches) {
            return back()->withErrors(['username' => 'Invalid username or password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('api_docs_password_signature', hash('sha256', $passwordHash));

        return redirect()->route('l5-swagger.default.api');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('api_docs_password_signature');
        $request->session()->regenerate();

        return redirect()->route('api-docs.login');
    }

    private function hasAccess(Request $request): bool
    {
        $passwordHash = config('api_docs.password_hash');
        $sessionSignature = $request->session()->get('api_docs_password_signature');

        return is_string($passwordHash) && $passwordHash !== ''
            && is_string($sessionSignature)
            && hash_equals(hash('sha256', $passwordHash), $sessionSignature);
    }
}
