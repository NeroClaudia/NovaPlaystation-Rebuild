<?php

namespace Tests\Postgres;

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
}
