<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\AcceptHeader;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class ApiLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $previous = app()->getLocale();
        $locale = $this->resolve($request);
        app()->setLocale($locale);

        try {
            $response = $next($request);
            $response->setVary('Accept-Language', false);
            $response->headers->set('Content-Language', $locale);

            // Only translate the API envelope. Never rewrite submitted text,
            // nested data, model attributes or assessment answers.
            if ($locale === 'ar' && $response instanceof JsonResponse && ! $response->getEtag()
                && $response->getStatusCode() !== 304 && ! $request->isMethod('HEAD')) {
                $this->translateEnvelope($response);
            }

            return $response;
        } finally {
            app()->setLocale($previous);
        }
    }

    private function resolve(Request $request): string
    {
        foreach (AcceptHeader::fromString($request->header('Accept-Language'))->all() as $item) {
            $language = strtolower(explode('-', $item->getValue())[0]);
            if ($item->getQuality() > 0 && in_array($language, ['ar', 'en'], true)) {
                return $language;
            }
        }

        // Public reference responses must not vary with the signed-in user.
        if (trim((string) $request->header('Accept-Language')) === ''
            && in_array('auth:sanctum', $request->route()->gatherMiddleware(), true)) {
            return $request->user('sanctum')?->locale === 'ar' ? 'ar' : 'en';
        }

        return 'en';
    }

    private function translateEnvelope(JsonResponse $response): void
    {
        $payload = json_decode($response->getContent());
        if (! is_object($payload) || ! is_string($payload->message ?? null)) {
            return;
        }

        $messages = trans('api');
        $original = $payload->message;
        $payload->message = $messages[$original] ?? $original;
        $changed = $original !== $payload->message;
        if ($response->getStatusCode() === 422 && is_object($payload->errors ?? null)
            && count((array) $payload->errors) > 1 && ! $changed) {
            $payload->message = trans('The given data was invalid.');
            $changed = true;
        }

        if ($response->getStatusCode() >= 400 && is_object($payload->errors ?? null)) {
            foreach ($payload->errors as $field => $errors) {
                if (is_array($errors)) {
                    foreach ($errors as $i => $error) {
                        if (is_string($error) && isset($messages[$error])) {
                            $payload->errors->{$field}[$i] = $messages[$error];
                            $changed = true;
                        }
                    }
                }
            }
        }

        if ($changed) {
            $response->setData($payload);
        }
    }
}
