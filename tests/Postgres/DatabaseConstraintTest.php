<?php

namespace Tests\Postgres;

use App\Models\Booking;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class DatabaseConstraintTest extends PostgresTestCase
{
    public function test_duplicate_serial_number_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionCode(23505);

        DB::table('devices')->insert([
            'device_name' => 'Duplicate Device',
            'category' => 'PS4',
            'serial_number' => 'DEMO-PS4-001',
            'price_per_day' => 50000,
            'status' => 'Available',
        ]);
    }

    public function test_negative_device_price_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionCode(23514);

        DB::table('devices')->insert([
            'device_name' => 'Invalid Price',
            'category' => 'PS4',
            'serial_number' => 'TEST-NEGATIVE-001',
            'price_per_day' => -50000,
            'status' => 'Available',
        ]);
    }

    public function test_invalid_device_category_is_rejected(): void
    {
        $this->expectException(QueryException::class);
        $this->expectExceptionCode(23503);

        DB::table('devices')->insert([
            'device_name' => 'Invalid Category',
            'category' => 'UNKNOWN',
            'serial_number' => 'TEST-INVALID-001',
            'price_per_day' => 50000,
            'status' => 'Available',
        ]);
    }

    public function test_invalid_rental_duration_is_rejected(): void
    {
        $booking = Booking::where(
            'booking_code',
            'DEMO0001'
        )->firstOrFail();

        $this->expectException(QueryException::class);
        $this->expectExceptionCode(23514);

        DB::table('rentals')
            ->where('booking_id', $booking->booking_id)
            ->update([
                'duration_hours' => 12,
            ]);
    }

    public function test_booking_without_delivery_is_rejected(): void
    {
        $booking = Booking::where(
            'booking_code',
            'DEMO0001'
        )->firstOrFail();

        DB::table('deliveries')
            ->where('booking_id', $booking->booking_id)
            ->delete();

        $this->expectException(QueryException::class);
        $this->expectExceptionCode(23503);

        DB::statement(
            'SET CONSTRAINTS booking_requires_delivery IMMEDIATE'
        );
    }
}
