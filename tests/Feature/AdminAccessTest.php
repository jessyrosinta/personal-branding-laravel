<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_open_in_local_or_testing_when_no_password_is_set(): void
    {
        config(['admin.password' => '']);

        $this->get('/admin/portfolios')->assertOk();
    }

    public function test_admin_is_forbidden_in_production_when_no_password_is_set(): void
    {
        config(['admin.password' => '']);
        $this->app['env'] = 'production';

        $this->get('/admin/portfolios')->assertForbidden();
    }

    public function test_admin_asks_for_credentials_when_a_password_is_set(): void
    {
        config(['admin.username' => 'jessy', 'admin.password' => 'rahasia']);

        $this->get('/admin/portfolios')->assertUnauthorized();

        $this->withHeaders(['Authorization' => 'Basic '.base64_encode('jessy:salah')])
            ->get('/admin/portfolios')->assertUnauthorized();

        $this->withHeaders(['Authorization' => 'Basic '.base64_encode('jessy:rahasia')])
            ->get('/admin/portfolios')->assertOk();
    }
}
