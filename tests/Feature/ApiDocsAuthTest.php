<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiDocsAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('api_docs.username', 'WesamAwad');
        config()->set('api_docs.password_hash', password_hash('a-test-only-secret', PASSWORD_BCRYPT));
    }

    public function test_documentation_routes_require_their_own_login(): void
    {
        $this->get('/api/documentation/login')->assertOk()->assertSee('Username')->assertSee('Password');
        $this->get('/api/documentation')->assertRedirect(route('api-docs.login'));
        $this->get('/docs')->assertUnauthorized()->assertJsonPath('message', 'API documentation authentication required.');
        $this->get('/docs/asset/swagger-ui.css')->assertRedirect(route('api-docs.login'));
    }

    public function test_correct_credentials_unlock_documentation_and_logout_closes_it(): void
    {
        $this->post('/api/documentation/login', [
            'username' => 'WesamAwad',
            'password' => 'a-test-only-secret',
        ])->assertRedirect(route('l5-swagger.default.api'));

        $this->get('/api/documentation')->assertOk()->assertSee('swagger-ui')->assertSee('Sign out');
        $this->get('/docs')->assertOk()->assertHeader('Content-Type', 'application/json');
        $this->get('/docs/asset/swagger-ui.css')->assertOk();

        $this->post('/api/documentation/logout')->assertRedirect(route('api-docs.login'));
        $this->get('/api/documentation')->assertRedirect(route('api-docs.login'));
        $this->get('/docs')->assertUnauthorized();
    }

    public function test_wrong_credentials_do_not_unlock_documentation(): void
    {
        $this->post('/api/documentation/login', [
            'username' => 'WesamAwad',
            'password' => 'wrong-secret',
        ])->assertSessionHasErrors('username');

        $this->post('/api/documentation/login', [
            'username' => 'SomeoneElse',
            'password' => 'a-test-only-secret',
        ])->assertSessionHasErrors('username');

        $this->get('/api/documentation')->assertRedirect(route('api-docs.login'));
    }

    public function test_changing_password_revokes_existing_documentation_sessions(): void
    {
        $this->post('/api/documentation/login', [
            'username' => 'WesamAwad',
            'password' => 'a-test-only-secret',
        ])->assertRedirect(route('l5-swagger.default.api'));

        config()->set('api_docs.password_hash', password_hash('another-secret', PASSWORD_BCRYPT));

        $this->get('/api/documentation')->assertRedirect(route('api-docs.login'));
        $this->get('/docs')->assertUnauthorized();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/api/documentation/login', [
                'username' => 'WesamAwad',
                'password' => 'wrong-secret',
            ])->assertSessionHasErrors('username');
        }

        $this->post('/api/documentation/login', [
            'username' => 'WesamAwad',
            'password' => 'a-test-only-secret',
        ])->assertTooManyRequests();
    }

    public function test_missing_server_password_keeps_documentation_closed(): void
    {
        config()->set('api_docs.password_hash', null);

        $this->post('/api/documentation/login', [
            'username' => 'WesamAwad',
            'password' => 'a-test-only-secret',
        ])->assertServiceUnavailable();

        $this->get('/docs')->assertUnauthorized();
    }
}
