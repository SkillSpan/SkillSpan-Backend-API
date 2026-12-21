<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_home_redirects_to_admin_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
    }
}
