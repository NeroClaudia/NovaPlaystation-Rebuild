<?php

namespace Tests\Postgres;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSchemaTest extends PostgresTestCase
{
    public function test_all_business_table_exist(): void
    {
        $tables = [
            'users',
            'user_identities',
            'device_categories',
            'devices',
            'bookings',
            'deliveries',
            'payments',
            'refunds',
            'rentals',
            'late_fees',
            'rental_extensions',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table {$table} does not exist.");
        }
    }

    public function test_all_business_views_exist(): void
    {
        $expectedViews = [
            'legacy_users',
            'legacy_device',
            'legacy_booking',
            'legacy_payment',
            'legacy_rental',
            'legacy_rental_extension',
            'v_rental',
            'v_rental_financials',
            'v_booking_summary',
        ];

        $views = DB::table('information_schema.views')->where('table_schema', 'novaps_v2')->pluck('table_name')->all();

        foreach ($expectedViews as $view) {
            $this->assertContains($view, $views);
        }
    }

    public function test_device_categories_are_seeded(): void
    {
        $this->assertDatabaseHas('device_categories', [
            'category' => 'PS3',
        ]);

        $this->assertDatabaseHas('device_categories', [
            'category' => 'PS4',
        ]);
    }

    public function test_demo_devices_are_seeded(): void
    {
        $count = DB::table('devices')->where('serial_number', 'like', 'DEMO-%')->count();

        $this->assertSame(20, $count);
    }

    public function test_demo_bookings_are_seeded(): void
    {
        $count = DB::table('bookings')->whereIn('booking_code', [
            'DEMO0001',
            'DEMO0002',
            'DEMO0003',
        ])->count();

        $this->assertSame(3, $count);
    }
}
