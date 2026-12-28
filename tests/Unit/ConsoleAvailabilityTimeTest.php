<?php

namespace Tests\Unit;

use App\Services\ConsoleAvailabilityService;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class ConsoleAvailabilityTimeTest extends TestCase
{
    protected function tearDown(): void
    {
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_current_minute_is_allowed(): void
    {
        CarbonImmutable::setTestNow(
            CarbonImmutable::parse(
                '2026-12-28 15:27:45',
                'Asia/Jakarta'
            )
        );

        $service = new ConsoleAvailabilityService;

        $start = CarbonImmutable::parse(
            '2026-12-28 15:27:00',
            'Asia/Jakarta'
        );

        $this->assertFalse(
            $service->isPastRentalTime($start)
        );
    }

    public function test_previous_minute_is_rejected(): void
    {
        CarbonImmutable::setTestNow(
            CarbonImmutable::parse(
                '2026-12-28 15:27:45',
                'Asia/Jakarta'
            )
        );

        $service = new ConsoleAvailabilityService;

        $start = CarbonImmutable::parse(
            '2026-12-28 15:26:00',
            'Asia/Jakarta'
        );

        $this->assertTrue(
            $service->isPastRentalTime($start)
        );
    }

    public function test_future_minute_is_allowed(): void
    {
        CarbonImmutable::setTestNow(
            CarbonImmutable::parse(
                '2026-12-28 15:27:45',
                'Asia/Jakarta'
            )
        );

        $service = new ConsoleAvailabilityService;

        $start = CarbonImmutable::parse(
            '2026-12-28 15:28:00',
            'Asia/Jakarta'
        );

        $this->assertFalse(
            $service->isPastRentalTime($start)
        );
    }
}
