<?php

namespace Tests\Postgres;

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

class CustomerTransactionTest extends PostgresTestCase
{
    public function test_customer_can_view_own_transaction(): void
    {
        $this->withoutVite();

        $customer = User::query()
            ->where('email', 'customer03@novaps.example')
            ->firstOrFail();

        $this->actingAs($customer)
            ->get(route('customer.transaction', [
                'code' => 'DEMO0003',
            ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/transaction')
                    ->where('booking.code', 'DEMO0003')
                    ->where('booking.payment', 'Lunas')
                    ->where(
                        'booking.shipping',
                        fn ($value) => (float) $value === 10000.0
                    )
                    ->has('units', 1)
                    ->where('units.0.status', 'Dikembalikan')
                    ->where(
                        'units.0.fee',
                        fn ($value) => (float) $value === 15000.0
                    )
                    ->where('units.0.feePaid', true)
            );
    }

    public function test_customer_cannot_view_another_customers_transaction(): void
    {
        $this->withoutVite();

        $customer = User::query()
            ->where('email', 'customer02@novaps.example')
            ->firstOrFail();

        $this->actingAs($customer)
            ->get(route('customer.transaction', [
                'code' => 'DEMO0003',
            ]))
            ->assertNotFound();
    }

    public function test_unknown_transaction_returns_not_found(): void
    {
        $this->withoutVite();

        $customer = User::query()
            ->where('email', 'customer03@novaps.example')
            ->firstOrFail();

        $this->actingAs($customer)
            ->get(route('customer.transaction', [
                'code' => 'NONE0000',
            ]))
            ->assertNotFound();
    }

    public function test_guest_cannot_view_transaction(): void
    {
        $this->withoutVite();

        $this->get(route('customer.transaction', [
            'code' => 'DEMO0003',
        ]))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_customer_transaction_page(): void
    {
        $this->withoutVite();

        $admin = User::query()
            ->where('email', 'admin@novaps.example')
            ->firstOrFail();

        $this->actingAs($admin)
            ->get(route('customer.transaction', [
                'code' => 'DEMO0003',
            ]))
            ->assertForbidden();
    }
}
