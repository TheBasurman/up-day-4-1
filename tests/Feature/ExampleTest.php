<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_unified_login_redirects_admin_to_panel(): void
    {
        $response = $this->post('/auth', [
            'login' => 'Admin26',
            'password' => 'Demo20',
        ]);

        $response->assertRedirect('/admin/panel');
        $this->assertTrue(session('is_admin'));
    }

    public function test_admin_route_redirects_to_unified_login(): void
    {
        $this->get('/admin')->assertRedirect('/auth');
    }
}
