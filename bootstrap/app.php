<?php

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\ApiLocale;
use App\Http\Middleware\AuthenticateApiDocs;
use App\Http\Middleware\AuthenticateFromHttpOnlyCookie;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\EnsureOrganizationIsApproved;
use App\Http\Middleware\EnsurePanelSessionIsFresh;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsMentor;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: 'api',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The API token cookie is already an opaque random credential. Sanctum
        // must receive its original value, so Laravel's web-cookie encryption
        // middleware must not transform or discard it.
        $middleware->encryptCookies(except: [
            (string) env('AUTH_COOKIE_NAME', 'skillspan_auth'),
        ]);

        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO
        );

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'admin' => EnsureUserIsAdmin::class,
            'mentor' => EnsureUserIsMentor::class,
            'organization.approved' => EnsureOrganizationIsApproved::class,
            'account.active' => EnsureAccountIsActive::class,
            'panel.session' => EnsurePanelSessionIsFresh::class,
            'api-docs.auth' => AuthenticateApiDocs::class,
        ]);

        $middleware->api(prepend: [AuthenticateFromHttpOnlyCookie::class, ApiLocale::class]);
        $middleware->append(AddSecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // API callers (including Swagger's "Try it out") must receive JSON
        // errors even when they did not explicitly send Accept: application/json.
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request, Throwable $e): bool => $request->is('api/v1/*') || $request->expectsJson()
        );

        $exceptions->report(function (QueryException $e): bool {
            Log::error('Unhandled database query failure.', [
                'connection' => $e->getConnectionName(),
                'code' => (string) $e->getCode(),
                'query_fingerprint' => hash('sha256', $e->getSql()),
            ]);

            return false;
        });
    })->create();
