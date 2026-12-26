<?php

namespace Tests\Postgres;

use Illuminate\Support\Facades\DB;

class RentalFinancialTest extends PostgresTestCase
{
    public function test_extension_is_not_counted_twice(): void
    {
        $financial = DB::table('v_rental_financials as r')
            ->join(
                'bookings as b',
                'b.booking_id',
                '=',
                'r.booking_id'
            )
            ->where('b.booking_code', 'DEMO0002')
            ->select('r.*')
            ->first();

        $this->assertNotNull($financial);

        $this->assertSame(1, (int) $financial->initial_days);

        $this->assertSame(1, (int) $financial->extension_days);

        $this->assertSame(
            '50000.00',
            (string) $financial->initial_cost
        );

        $this->assertSame(
            '50000.00',
            (string) $financial->extension_cost
        );

        $this->assertSame(
            '100000.00',
            (string) $financial->total_cost
        );
    }

    public function test_booking_total_includes_shipping(): void
    {
        $booking = DB::table('v_booking_summary')
            ->where('booking_code', 'DEMO0002')
            ->first();

        $this->assertNotNull($booking);

        $this->assertSame(
            '100000.00',
            (string) $booking->rental_subtotal
        );

        $this->assertSame(
            10000,
            (int) $booking->shipping_cost
        );

        $this->assertSame(
            '110000.00',
            (string) $booking->total_cost
        );
    }

    public function test_device_price_change_preserves_rental_price(): void
    {
        DB::table('devices')
            ->where('serial_number', 'DEMO-PS4-001')
            ->update([
                'price_per_day' => 75000,
            ]);

        $booking = DB::table('v_booking_summary')
            ->where('booking_code', 'DEMO0002')
            ->first();

        $this->assertNotNull($booking);

        $this->assertSame(
            '110000.00',
            (string) $booking->total_cost
        );
    }
}
