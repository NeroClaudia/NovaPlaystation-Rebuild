<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DevelopmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException('DevelopmentSeeder hanya untuk local dan testing');
        }

        if (DB::getDriverName() !== 'pgsql') {
            throw new RuntimeException('DevelopmentSeeder membutuhkan PostgreSQL');
        }

        $schema = DB::selectOne(
            'SELECT current_schema() AS schema_name'
        );

        if ($schema->schema_name !== 'novaps_v2') {
            throw new RuntimeException('Schema Database tidak sesuai');
        }

        DB::transaction(function () {
            $hasDemoUsers = User::where(
                'email',
                'like',
                '%@novaps.example'
            )->exists();

            $hasDemoDevices = Device::where(
                'serial_number',
                'like',
                'DEMO-%'
            )->exists();

            $hasDemoBookings = Booking::whereIn(
                'booking_code',
                [
                    'DEMO0001',
                    'DEMO0002',
                    'DEMO0003',
                ]
            )->exists();

            if ($hasDemoUsers || $hasDemoDevices || $hasDemoBookings) {
                throw new RuntimeException('Data demo sudah tersedia. Seeding dibatalkan');
            }

            $this->call([
                DemoUserSeeder::class,
                DemoDeviceSeeder::class,
                DemoTransactionSeeder::class,
            ]);
        });
    }
}
