<?php

namespace Tests\Postgres;

use App\Models\User;
use App\Services\ConsoleAvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

class ConsoleAvailabilityTest extends PostgresTestCase
{
    public function test_maintenance_device_is_unavailable(): void
    {
        $service = app(ConsoleAvailabilityService::class);

        $start = CarbonImmutable::now()->addDays(7);

        $available = $service
            ->availableDevices($start, 1)
            ->where('serial_number', 'DEMO-PS3-010')
            ->exists();

        $this->assertFalse($available);
    }

    public function test_overlapping_booking_is_unavailable(): void
    {
        $service = app(ConsoleAvailabilityService::class);

        $start = CarbonImmutable::now()
            ->addDays(7)
            ->startOfHour();

        $deviceId = DB::table('devices')
            ->where('serial_number', 'DEMO-PS3-001')
            ->value('device_id');

        $this->assertNotNull($deviceId);

        $updated = DB::table('rentals')
            ->where('device_id', $deviceId)
            ->update([
                'start_time' => $start->toIso8601String(),
                'duration_hours' => 48,
            ]);

        $this->assertSame(1, $updated);

        $available = $service
            ->availableDevices($start->addDay(), 1)
            ->where('device_id', $deviceId)
            ->exists();

        $this->assertFalse($available);
    }

    public function test_device_is_available_when_previous_booking_ends(): void
    {
        $service = app(ConsoleAvailabilityService::class);

        $start = CarbonImmutable::now()
            ->addDays(7)
            ->startOfHour();

        $deviceId = DB::table('devices')
            ->where('serial_number', 'DEMO-PS3-001')
            ->value('device_id');

        $this->assertNotNull($deviceId);

        $updated = DB::table('rentals')
            ->where('device_id', $deviceId)
            ->update([
                'start_time' => $start->toIso8601String(),
                'duration_hours' => 24,
            ]);

        $this->assertSame(1, $updated);

        $available = $service
            ->availableDevices($start->addDay(), 1)
            ->where('device_id', $deviceId)
            ->exists();

        $this->assertTrue($available);
    }

    public function test_homepage_displays_available_units(): void
    {
        $this->withoutVite();

        $start = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(7)
            ->setTime(10, 0);

        $deviceId = DB::table('devices')
            ->where('serial_number', 'DEMO-PS3-001')
            ->value('device_id');

        $this->assertNotNull($deviceId);

        $updated = DB::table('rentals')
            ->where('device_id', $deviceId)
            ->update([
                'start_time' => $start->toIso8601String(),
                'duration_hours' => 48,
            ]);

        $this->assertSame(1, $updated);

        $this->get(route('home', [
            'start' => $start->format('Y-m-d\TH:i'),
            'days' => 1,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule.days', 1)
                    ->where('schedule.units.PS3', 8)
                    ->where('startingPrices.PS3', '30000.00')
                    ->where('scheduleError', null)
            );
    }

    public function test_estimate_uses_cheapest_available_devices(): void
    {
        $this->withoutVite();

        DB::table('devices')
            ->where('category', 'PS3')
            ->update([
                'status' => 'Maintenance',
            ]);

        foreach ([
            'DEMO-PS3-003' => 30000,
            'DEMO-PS3-004' => 35000,
            'DEMO-PS3-005' => 40000,
        ] as $serial => $price) {
            DB::table('devices')
                ->where('serial_number', $serial)
                ->update([
                    'status' => 'Available',
                    'price_per_day' => $price,
                ]);
        }

        $start = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(7)
            ->setTime(10, 0);

        $this->get(route('home', [
            'start' => $start->format('Y-m-d\TH:i'),
            'days' => 3,
            'quantity' => 2,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule.units.PS3', 3)
                    ->where('schedule.quantity', 2)
                    ->where(
                        'schedule.estimates.PS3',
                        fn ($value) => (float) $value === 195000.0
                    )
                    ->where('scheduleError', null)
            );
    }

    public function test_insufficient_stock_returns_no_estimate(): void
    {
        $this->withoutVite();

        DB::table('devices')
            ->where('category', 'PS3')
            ->update([
                'status' => 'Maintenance',
            ]);

        DB::table('devices')
            ->where('serial_number', 'DEMO-PS3-003')
            ->update([
                'status' => 'Available',
            ]);

        $start = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(7)
            ->setTime(10, 0);

        $this->get(route('home', [
            'start' => $start->format('Y-m-d\TH:i'),
            'days' => 2,
            'quantity' => 3,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule.units.PS3', 1)
                    ->where('schedule.estimates.PS3', null)
                    ->where('scheduleError', null)
            );
    }

    public function test_customer_can_check_availability_on_dashboard(): void
    {
        $this->withoutVite();

        $customer = User::query()
            ->where('email', 'customer01@novaps.example')
            ->firstOrFail();

        $start = CarbonImmutable::now('Asia/Jakarta')
            ->addDays(14)
            ->setTime(10, 0);

        $this->actingAs($customer)
            ->get(route('customer.dashboard', [
                'start' => $start->format('Y-m-d\TH:i'),
                'days' => 2,
                'quantity' => 2,
            ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('customer/dashboard')
                    ->where('availability.schedule.days', 2)
                    ->where('availability.schedule.quantity', 2)
                    ->has('availability.schedule.units.PS3')
                    ->has('availability.schedule.units.PS4')
                    ->has('availability.schedule.estimates.PS3')
                    ->has('availability.schedule.estimates.PS4')
                    ->where('availability.scheduleError', null)
            );
    }
}
