<?php

namespace Tests\Postgres;

use App\Services\ConsoleAvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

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
}
