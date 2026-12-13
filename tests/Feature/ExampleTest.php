<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_to_admin(): void
    {
        $this->get('/')->assertRedirect('/admin');
    }

    public function test_guest_cannot_access_session_page(): void
    {
        $this->get('/admin/session-time-simulation')->assertRedirect('/admin/login');
    }

    public function test_old_public_routes_are_removed(): void
    {
        $this->get('/mua-key')->assertNotFound();
        $this->post('/api/mb/payment')->assertNotFound();
    }
}
