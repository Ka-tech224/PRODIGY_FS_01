<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_homepage_redirects_to_registration(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/register');
    }

    public function test_the_registration_page_loads_successfully(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
    }

    public function test_the_login_page_loads_successfully(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }
}