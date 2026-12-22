<?php

namespace Database\Seeders;

use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Database\Seeder;

class DemoDeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['PS3', 'PS4'] as $category) {
            for ($i = 1; $i <= 10; $i++) {
                $factory = match ($category) {
                    'PS3' => Device::factory()->ps3(),
                    'PS4' => Device::factory()->ps4(),
                };

                $factory->create([
                    'device_name' => sprintf('%s Unit %02d', $category, $i),
                    'serial_number' => sprintf('DEMO-%s-%03d', $category, $i),
                    'status' => $i === 10
                        ? DeviceStatus::Maintenance
                        : DeviceStatus::Available,
                ]);
            }
        }
    }
}
