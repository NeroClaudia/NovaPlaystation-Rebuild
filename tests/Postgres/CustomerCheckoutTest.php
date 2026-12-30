<?php

namespace Tests\Postgres;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

class CustomerCheckoutTest extends PostgresTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        config()->set('novaps.shipping_cost', 10000);
    }

    public function test_guest_cannot_access_checkout(): void
    {
        $this->get(route('customer.checkout', $this->schedule()))
            ->assertRedirect(route('login'));
    }

    public function test_customer_can_view_checkout(): void
    {
        $this->actingAs($this->customer())
            ->get(route('customer.checkout', $this->schedule()))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/checkout')
                    ->where('checkout.category', 'PS3')
                    ->where('checkout.quantity', 2)
                    ->where('checkout.days', 3)
                    ->where('checkout.shipping', 10000)
                    ->where('unavailable', null)
                    ->has('checkout.action')
            );
    }

    public function test_customer_can_create_cash_booking(): void
    {
        $customer = $this->customer();

        $response = $this->actingAs($customer)
            ->get(route('customer.checkout', $this->schedule()));

        $response->assertOk();

        $action = $response->inertiaProps('checkout.action');

        $this->assertIsString($action);

        $before = DB::table('bookings')->count();

        $this->post($action, [
            'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
        ])->assertRedirect();

        $this->assertDatabaseCount('bookings', $before + 1);

        $booking = DB::table('bookings')
            ->where('customer_id', $customer->id)
            ->orderByDesc('booking_id')
            ->first();

        $this->assertNotNull($booking);

        $this->assertSame(
            'Pending',
            $booking->fulfillment_status
        );

        $this->assertDatabaseHas('deliveries', [
            'booking_id' => $booking->booking_id,
            'shipping_cost' => 10000,
        ]);

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->booking_id,
            'payment_method' => 'Cash',
            'payment_status' => 'Pending',
        ]);

        $this->assertSame(
            2,
            DB::table('rentals')
                ->where('booking_id', $booking->booking_id)
                ->where('rental_status', 'Booked')
                ->count()
        );

        $this->post($action, [
            'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
        ])->assertRedirect();

        $this->assertDatabaseCount('bookings', $before + 1);
    }

    public function test_checkout_rejects_unavailable_devices(): void
    {
        $customer = $this->customer();

        $response = $this->actingAs($customer)
            ->get(route('customer.checkout', $this->schedule()));

        $action = $response->inertiaProps('checkout.action');

        $this->assertIsString($action);

        DB::table('devices')
            ->where('category', 'PS3')
            ->update([
                'status' => 'Maintenance',
            ]);

        $before = DB::table('bookings')->count();

        $this->post($action, [
            'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
        ])->assertSessionHasErrors('order');

        $this->assertDatabaseCount('bookings', $before);
    }

    public function test_unsigned_checkout_request_is_rejected(): void
    {
        $this->actingAs($this->customer())
            ->post(route('customer.placeOrder'), [
                'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
            ])
            ->assertForbidden();
    }

    private function customer(): User
    {
        return User::query()
            ->where('email', 'customer01@novaps.example')
            ->firstOrFail();
    }

    /**
     * @return array<string, int|string>
     */
    private function schedule(): array
    {
        return [
            'category' => 'PS3',
            'start' => CarbonImmutable::now('Asia/Jakarta')
                ->addDays(14)
                ->setTime(10, 0)
                ->format('Y-m-d\TH:i'),
            'days' => 3,
            'quantity' => 2,
        ];
    }

    public function test_unavailable_checkout_returns_to_dashboard(): void
    {
        DB::table('devices')
            ->where('category', 'PS3')
            ->update([
                'status' => 'Maintenance',
            ]);

        $schedule = $this->schedule();

        $schedule['source'] = 'dashboard';

        $this->actingAs($this->customer())
            ->get(route('customer.checkout', $schedule))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/checkout')
                    ->where('checkout', null)
                    ->where(
                        'retryUrl',
                        route('customer.dashboard').'#booking'
                    )
            );
    }

    public function test_unavailable_checkout_returns_to_homepage(): void
    {
        DB::table('devices')
            ->where('category', 'PS3')
            ->update([
                'status' => 'Maintenance',
            ]);

        $this->actingAs($this->customer())
            ->get(route(
                'customer.checkout',
                $this->schedule()
            ))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/checkout')
                    ->where('checkout', null)
                    ->where(
                        'retryUrl',
                        route('home').'#consoles'
                    )
            );
    }

    public function test_customer_can_complete_checkout_after_start_minute_passes(): void
    {
        $customer = $this->customer();

        $start = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(14)
            ->setTime(14, 20, 0);

        try {
            $this->travelTo($start);

            $response = $this->actingAs($customer)
                ->get(route('customer.checkout', [
                    'category' => 'PS3',
                    'start' => $start->format('Y-m-d\TH:i'),
                    'days' => 1,
                    'quantity' => 1,
                ]));

            $response->assertOk();

            $action = $response->inertiaProps('checkout.action');

            $this->assertIsString($action);

            $confirmation = $start->addMinute();

            $this->travelTo($confirmation);

            $before = DB::table('bookings')->count();

            $this->post($action, [
                'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
            ])
                ->assertSessionHasNoErrors()
                ->assertRedirect();

            $this->assertDatabaseCount(
                'bookings',
                $before + 1
            );

            $booking = DB::table('bookings')
                ->where('customer_id', $customer->id)
                ->orderByDesc('booking_id')
                ->first();

            $this->assertNotNull($booking);

            $rental = DB::table('v_rental')
                ->where('booking_id', $booking->booking_id)
                ->first();

            $this->assertNotNull($rental);

            $actualStart = CarbonImmutable::parse(
                $rental->start_time
            )->setTimezone('Asia/Jakarta');

            $actualEnd = CarbonImmutable::parse(
                $rental->end_time
            )->setTimezone('Asia/Jakarta');

            $this->assertTrue(
                $actualStart->equalTo($confirmation)
            );

            $this->assertTrue(
                $actualEnd->equalTo(
                    $confirmation->addDay()
                )
            );
        } finally {
            $this->travelBack();
        }
    }

    public function test_expired_checkout_cannot_create_booking(): void
    {
        $customer = $this->customer();

        $now = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(14)
            ->startOfHour();

        try {
            $this->travelTo($now);

            $response = $this->actingAs($customer)
                ->get(route('customer.checkout', [
                    'category' => 'PS3',
                    'start' => $now->format('Y-m-d\TH:i'),
                    'days' => 1,
                    'quantity' => 1,
                ]));

            $action = $response->inertiaProps('checkout.action');

            $this->assertIsString($action);

            $before = DB::table('bookings')->count();

            $this->travelTo(
                $now->addMinutes(16)
            );

            $this->post($action, [
                'address' => 'Jalan Soekarno Hatta Nomor 10, Malang',
            ])->assertForbidden();

            $this->assertDatabaseCount(
                'bookings',
                $before
            );
        } finally {
            $this->travelBack();
        }
    }
}
