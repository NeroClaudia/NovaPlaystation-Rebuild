<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_customer_dashboard(): void
    {
        $this->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()
            ->admin()
            ->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('admin/dashboard')
                    ->where('auth.user.role', 'admin')
            );
    }

    public function test_customer_can_access_customer_dashboard(): void
    {
        $customer = User::factory()
            ->customer()
            ->create();

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/dashboard')
                    ->where('auth.user.role', 'customer')
            );
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()
            ->customer()
            ->create();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_cannot_access_customer_dashboard(): void
    {
        $admin = User::factory()
            ->admin()
            ->create();

        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_unverified_admin_cannot_access_dashboard(): void
    {
        $admin = User::factory()
            ->admin()
            ->unverified()
            ->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_unverified_customer_cannot_access_dashboard(): void
    {
        $customer = User::factory()
            ->customer()
            ->unverified()
            ->create();

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertRedirect(route('verification.notice'));
    }
}
