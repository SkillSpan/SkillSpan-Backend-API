<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OpenApiRouteCoverageTest extends TestCase
{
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

    private function withoutParameterNames(string $path): string
    {
        return preg_replace('/\{[^{}]+\}/', '{}', $path);
    }
}
