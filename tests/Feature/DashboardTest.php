<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_is_redirected_to_customer_dashboard(): void
    {
        $customer = User::factory()
            ->customer()
            ->create();

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertRedirect(route('customer.dashboard'));
    }

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()
            ->admin()
            ->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_unverified_user_is_redirected_to_verification(): void
    {
        $customer = User::factory()
            ->customer()
            ->unverified()
            ->create();

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
    }
}
