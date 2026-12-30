<?php

namespace Tests\Unit;

use App\Services\RentalTimeService;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class ConsoleAvailabilityTimeTest extends TestCase
{
    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

    public function test_current_minute_is_allowed(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:20:45',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 14:20:00');

        $this->assertFalse(
            $time->isPastRentalTime($start)
        );
    }

    public function test_previous_minute_is_rejected_for_new_search(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:21:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 14:20:00');

        $this->assertTrue(
            $time->isPastRentalTime($start)
        );
    }

    public function test_checkout_can_open_after_one_minute(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:21:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 14:20:00');

        $this->assertTrue(
            $time->canOpenCheckout($start)
        );
    }

    public function test_old_checkout_schedule_is_rejected(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:36:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 14:20:00');

        $this->assertFalse(
            $time->canOpenCheckout($start)
        );
    }

    public function test_effective_start_moves_forward(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:23:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 14:20:00');

        $this->assertSame(
            '2026-12-29 14:23:00',
            $time->effectiveStart($start)
                ->format('Y-m-d H:i:s')
        );
    }

    public function test_future_schedule_is_preserved(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-29 14:23:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $start = $time->parse('2026-12-29 18:00:00');

        $this->assertSame(
            '2026-12-29 18:00:00',
            $time->effectiveStart($start)
                ->format('Y-m-d H:i:s')
        );
    }

    public function test_rental_keeps_full_duration_across_midnight(): void
    {
        $this->travelTo(
            CarbonImmutable::parse(
                '2026-12-30 00:02:00',
                'Asia/Jakarta'
            )
        );

        $time = app(RentalTimeService::class);

        $requested = $time->parse('2026-12-29 23:59:00');

        $start = $time->effectiveStart($requested);

        $end = $start->addDay();

        $this->assertSame(
            '2026-12-31 00:02:00',
            $end->format('Y-m-d H:i:s')
        );
    }
}
