<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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
                    ->has('activeRentals', 0)
                    ->has('upcomingBookings.items', 0)
                    ->where('upcomingBookings.previous', null)
                    ->where('upcomingBookings.next', null)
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

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('
                CREATE TABLE bookings (
                    booking_id INTEGER PRIMARY KEY,
                    booking_code TEXT,
                    customer_id INTEGER,
                    fulfillment_status TEXT
                )
            ');

            DB::statement('
                CREATE TABLE devices (
                    device_id INTEGER PRIMARY KEY,
                    device_name TEXT
                )
            ');

            DB::statement('
                CREATE TABLE v_rental (
                    rental_id INTEGER PRIMARY KEY,
                    booking_id INTEGER,
                    device_id INTEGER,
                    start_time TEXT,
                    end_time TEXT,
                    rental_status TEXT,
                    returned_at TEXT
                )
            ');
        }
    }

    public function test_customer_only_sees_own_active_rentals(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required.');
        }

        $customer = User::factory()->customer()->create();

        $otherCustomer = User::factory()->customer()->create();

        DB::table('devices')->insert([
            'device_id' => 1,
            'device_name' => 'PlayStation 4',
        ]);

        DB::table('bookings')->insert([
            [
                'booking_id' => 1,
                'booking_code' => 'TEST0001',
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Complete',
            ],
            [
                'booking_id' => 2,
                'booking_code' => 'TEST0002',
                'customer_id' => $otherCustomer->id,
                'fulfillment_status' => 'Complete',
            ],
        ]);

        foreach ([1, 2] as $id) {
            DB::table('v_rental')->insert([
                'rental_id' => $id,
                'booking_id' => $id,
                'device_id' => 1,
                'start_time' => now()->subHour()->toIso8601String(),
                'end_time' => now()->addHours(23)->toIso8601String(),
                'rental_status' => 'Rented',
                'returned_at' => null,
            ]);
        }

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/dashboard')
                    ->has('activeRentals', 1)
                    ->where('activeRentals.0.bookingCode', 'TEST0001')
                    ->where('activeRentals.0.overdue', false)
                    ->has('activeRentals.0.endMs')
                    ->has('activeRentals.0.asOfMs')
                    ->missing('activeRentals.0.remaining')
            );
    }

    public function test_dashboard_running_query_count_is_constant(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required.');
        }

        $customer = User::factory()->customer()->create();

        $this->actingAs($customer);

        DB::table('bookings')->insert([
            'booking_id' => 1,
            'booking_code' => 'PERF0001',
            'customer_id' => $customer->id,
            'fulfillment_status' => 'Complete',
        ]);

        $devices = [];

        $rentals = [];

        for ($i = 1; $i <= 20; $i++) {
            $devices[] = [
                'device_id' => $i,
                'device_name' => "PlayStation {$i}",
            ];

            $rentals[] = [
                'rental_id' => $i,
                'booking_id' => 1,
                'device_id' => $i,
                'start_time' => now()->subHour()->toIso8601String(),
                'end_time' => now()->addHours(23)->toIso8601String(),
                'rental_status' => 'Rented',
                'returned_at' => null,
            ];
        }

        DB::table('devices')->insert($devices);

        DB::table('v_rental')->insert($rentals);

        DB::enableQueryLog();

        DB::flushQueryLog();

        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has('activeRentals', 20)
            );

        $queries = collect(DB::getQueryLog())
            ->filter(function (array $query): bool {
                return preg_match(
                    '/\b(v_rental|devices|bookings|rentals)\b/i',
                    $query['query']
                ) === 1;
            });

        DB::disableQueryLog();

        $this->assertCount(2, $queries);
    }

    public function test_customer_only_sees_own_upcoming_bookings(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required');
        }

        $customer = User::factory()->customer()->create();

        $otherCustomer = User::factory()->customer()->create();

        DB::table('bookings')->insert([
            [
                'booking_id' => 1,
                'booking_code' => 'TEST0001',
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Confirmed',
            ],
            [
                'booking_id' => 2,
                'booking_code' => 'TEST0002',
                'customer_id' => $otherCustomer->id,
                'fulfillment_status' => 'Pending',
            ],
            [
                'booking_id' => 3,
                'booking_code' => 'TEST0003',
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Cancelled',
            ],
        ]);

        $start = now()->utc()->addDays(2);

        $end = $start->copy()->addDay();

        $rentals = [];

        foreach ([1, 1, 2, 3] as $index => $bookingId) {
            $rentals[] = [
                'rental_id' => $index + 1,
                'booking_id' => $bookingId,
                'device_id' => $index + 1,
                'start_time' => $start->toIso8601String(),
                'end_time' => $end->toIso8601String(),
                'rental_status' => 'Booked',
                'returned_at' => null,
            ];
        }

        DB::table('v_rental')->insert($rentals);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/dashboard')
                    ->has('upcomingBookings.items', 1)
                    ->where('upcomingBookings.items.0.code', 'TEST0001')
                    ->where('upcomingBookings.items.0.units', 2)
                    ->where('upcomingBookings.items.0.status', 'Dikonfirmasi')
            );
    }

    public function test_upcoming_bookings_are_paginated(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required.');
        }

        $customer = User::factory()->customer()->create();

        $bookings = [];

        $rentals = [];

        for ($i = 1; $i <= 5; $i++) {
            $start = now()->utc()->addDays($i);

            $bookings[] = [
                'booking_id' => $i,
                'booking_code' => sprintf('PAGE%04d', $i),
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Confirmed',
            ];

            $rentals[] = [
                'rental_id' => $i,
                'booking_id' => $i,
                'device_id' => $i,
                'start_time' => $start->toIso8601String(),
                'end_time' => $start->copy()->addDay()->toIso8601String(),
                'rental_status' => 'Booked',
                'returned_at' => null,
            ];
        }

        DB::table('bookings')->insert($bookings);

        DB::table('v_rental')->insert($rentals);

        $this->actingAs($customer);

        $this->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has('upcomingBookings.items', 3)
                    ->where('upcomingBookings.items.0.code', 'PAGE0001')
                    ->where('upcomingBookings.previous', null)
                    ->where('upcomingBookings.next', fn ($url) => is_string($url))
            );

        $this->get(route('customer.dashboard', [
            'upcomingPage' => 2,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has('upcomingBookings.items', 2)
                    ->where('upcomingBookings.items.0.code', 'PAGE0004')
                    ->where('upcomingBookings.next', null)
            );
    }

    public function test_guest_cannot_access_rental_history(): void
    {
        $this->get(route('customer.history'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_customer_history(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('customer.history'))
            ->assertForbidden();
    }

    public function test_customer_can_access_empty_rental_history(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('customer.history'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/history')
                    ->has('rentals', 0)
                    ->where('previous', null)
                    ->where('next', null)
            );
    }

    public function test_customer_can_only_search_own_rental_history(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required.');
        }

        $customer = User::factory()->customer()->create();

        $otherCustomer = User::factory()->customer()->create();

        DB::table('devices')->insert([
            'device_id' => 1,
            'device_name' => 'PlayStation 4',
        ]);

        DB::table('bookings')->insert([
            [
                'booking_id' => 1,
                'booking_code' => 'HIST0001',
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Complete',
            ],
            [
                'booking_id' => 2,
                'booking_code' => 'HIST0002',
                'customer_id' => $otherCustomer->id,
                'fulfillment_status' => 'Complete',
            ],
        ]);

        $rentals = [];

        foreach ([1, 2] as $id) {
            $rentals[] = [
                'rental_id' => $id,
                'booking_id' => $id,
                'device_id' => 1,
                'start_time' => now()->subDays(3)->toIso8601String(),
                'end_time' => now()->subDays(2)->toIso8601String(),
                'rental_status' => 'Returned',
                'returned_at' => now()->subDays(2)->toIso8601String(),
            ];
        }

        DB::table('v_rental')->insert($rentals);

        $this->actingAs($customer);

        $this->get(route('customer.history', [
            'q' => 'hist',
            'status' => 'Returned',
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has('rentals', 1)
                    ->where('rentals.0.code', 'HIST0001')
                    ->where('rentals.0.status', 'Dikembalikan')
            );

        $this->get(route('customer.history', [
            'q' => 'HIST0002',
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->has('rentals', 0)
            );
    }

    public function test_invalid_history_date_range_is_rejected(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)
            ->get(route('customer.history', [
                'from' => '2026-12-25',
                'to' => '2026-12-20',
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_booked_rental_remains_visible_after_scheduled_start(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('SQLite fixture required');
        }

        $customer = User::factory()
            ->customer()
            ->create();

        DB::table('bookings')->insert([
            'booking_id' => 1,
            'booking_code' => 'LATE0001',
            'customer_id' => $customer->id,
            'fulfillment_status' => 'Confirmed',
        ]);

        DB::table('v_rental')->insert([
            'rental_id' => 1,
            'booking_id' => 1,
            'device_id' => 1,
            'start_time' => now()
                ->subHour()
                ->toIso8601String(),
            'end_time' => now()
                ->addHours(23)
                ->toIso8601String(),
            'rental_status' => 'Booked',
            'returned_at' => null,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/dashboard')
                    ->has('activeRentals', 0)
                    ->has('upcomingBookings.items', 1)
                    ->where(
                        'upcomingBookings.items.0.code',
                        'LATE0001'
                    )
            );
    }
}
