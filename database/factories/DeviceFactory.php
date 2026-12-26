<?php

namespace Database\Factories;

use App\Enums\DeviceStatus;
use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Device>
 */
class DeviceFactory extends Factory
{
    protected $model = Device::class;

    public function definition(): array
    {
        /** @var 'PS3'|'PS4' $category */
        $category = fake()->randomElement([
            'PS3',
            'PS4',
        ]);

        return [
            'device_name' => $category.' Unit',
            'category' => $category,
            'serial_number' => fake()->unique()->bothify('DEMO-??-########'),
            'price_per_day' => match ($category) {
                'PS3' => 30000,
                'PS4' => 50000,
            },
            'status' => DeviceStatus::Available,
        ];
    }

    public function ps3(): static
    {
        return $this->state([
            'category' => 'PS3',
            'device_name' => 'PlayStation 3',
            'price_per_day' => 30000,
        ]);
    }

    public function ps4(): static
    {
        return $this->state([
            'category' => 'PS4',
            'device_name' => 'PlayStation 4',
            'price_per_day' => 50000,
        ]);
    }

    public function maintenance(): static
    {
        return $this->state([
            'status' => DeviceStatus::Maintenance,
        ]);
    }
}
