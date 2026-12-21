<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OpenApiRouteCoverageTest extends TestCase
{
    public function test_unauthenticated_api_request_without_accept_header_returns_json(): void
    {
        $this->get('/api/v1/company/dashboard')
            ->assertStatus(401)
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('message', 'Unauthenticated.');
    }

    public function test_every_registered_v1_api_operation_is_in_the_published_spec(): void
    {
        $spec = json_decode(file_get_contents(storage_path('api-docs/api-docs.json')), true, flags: JSON_THROW_ON_ERROR);
        $documented = [];
        foreach ($spec['paths'] as $path => $operations) {
            foreach (['get', 'post', 'put', 'patch', 'delete'] as $method) {
                if (isset($operations[$method])) {
                    $documented[strtoupper($method).' '.$this->withoutParameterNames($path)] = true;
                }
            }
        }

        $missing = [];
        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/v1/')) {
                continue;
            }
            $path = '/'.substr($route->uri(), 4);
            foreach ($route->methods() as $method) {
                if (! in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                    continue;
                }
                $operation = $method.' '.$this->withoutParameterNames($path);
                if (! isset($documented[$operation])) {
                    $missing[] = $operation;
                }
            }
        }

        sort($missing);
        $this->assertSame([], $missing, 'Add missing operations to the Swagger specification.');
    }

    public function test_every_operation_has_a_typed_success_response_and_protected_routes_declare_auth(): void
    {
        $spec = json_decode(file_get_contents(storage_path('api-docs/api-docs.json')), true, flags: JSON_THROW_ON_ERROR);
        $this->assertArrayHasKey('cookieAuth', $spec['components']['securitySchemes']);

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'api/v1/')) {
                continue;
            }

            $path = '/'.substr($route->uri(), 4);
            foreach ($route->methods() as $method) {
                if (! in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
                    continue;
                }

                $operation = $spec['paths'][$path][strtolower($method)] ?? null;
                $label = $method.' '.$path;
                $this->assertNotNull($operation, $label);
                $responses = $operation['responses'] ?? [];
                $this->assertNotEmpty(array_filter(
                    $responses,
                    static fn (array $response, string $status): bool => str_starts_with($status, '2') && ! empty($response['content']),
                    ARRAY_FILTER_USE_BOTH,
                ), $label.' needs a documented success body.');
                $this->assertNotContains('Response schema not yet documented.', array_column($responses, 'description'), $label);

                if (in_array('auth:sanctum', $route->gatherMiddleware(), true)) {
                    $this->assertContains(['cookieAuth' => []], $operation['security'] ?? [], $label.' needs cookie authentication.');
                    $this->assertContains(['bearerAuth' => []], $operation['security'] ?? [], $label.' needs Bearer authentication.');
                    $this->assertArrayHasKey('401', $responses, $label.' needs an unauthenticated response.');
                }
            }
        }
    }

    private function withoutParameterNames(string $path): string
    {
        return preg_replace('/\{[^{}]+\}/', '{}', $path);
    }
}
