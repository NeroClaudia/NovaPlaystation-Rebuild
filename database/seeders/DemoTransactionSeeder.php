<?php

namespace Database\Seeders;

use App\Enums\ExtensionStatus;
use App\Enums\FulfillmentStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where(
            'email',
            'admin@novaps.example'
        )->firstOrFail();

        $now = now();

        $scenarios = [
            [
                'code' => 'DEMO0001',
                'customer' => 'customer01@novaps.example',
                'device' => 'DEMO-PS3-001',
                'start' => $now->copy()->addDay(),
                'duration' => 24,
                'status' => RentalStatus::Booked,
            ],
            [
                'code' => 'DEMO0002',
                'customer' => 'customer02@novaps.example',
                'device' => 'DEMO-PS4-001',
                'start' => $now->copy()->subHours(12),
                'duration' => 48,
                'status' => RentalStatus::Rented,
            ],
            [
                'code' => 'DEMO0003',
                'customer' => 'customer03@novaps.example',
                'device' => 'DEMO-PS3-002',
                'start' => $now->copy()->subDays(5),
                'duration' => 24,
                'status' => RentalStatus::Returned,
            ],
        ];

        $customers = User::query()
            ->whereIn('email', array_unique(
                array_column($scenarios, 'customer')
            ))
            ->get([
                'id',
                'email',
                'address',
            ])
            ->keyBy('email');

        $devices = Device::query()
            ->whereIn('serial_number', array_unique(
                array_column($scenarios, 'device')
            ))
            ->get([
                'device_id',
                'serial_number',
                'price_per_day',
            ])
            ->keyBy('serial_number');

        foreach ($scenarios as $scenario) {
            $customer = $customers->get($scenario['customer']);

            $device = $devices->get($scenario['device']);

            if ($customer === null || $device === null) {
                throw new RuntimeException(
                    "Data skenario {$scenario['code']} tidak lengkap."
                );
            }

            $start = $scenario['start'];

            $isBooked = $scenario['status']
                === RentalStatus::Booked;

            $isReturned = $scenario['status']
                === RentalStatus::Returned;

            $createdAt = $isBooked
                ? $now->copy()
                : $start->copy()->subHours(2);

            $paidAt = $isBooked
                ? null
                : $createdAt->copy()->addMinutes(10);

            $returnedAt = $isReturned
                ? $start->copy()->addHours(27)
                : null;

            // 1. Booking
            $booking = $customer->bookings()->create([
                'booking_code' => $scenario['code'],

                'staff_id' => $isBooked
                    ? null
                    : $admin->id,

                'fulfillment_status' => $isBooked
                    ? FulfillmentStatus::Pending
                    : FulfillmentStatus::Complete,

                'scheduled_at' => $start,

                'completed_at' => $isBooked
                    ? null
                    : $start,

                'created_at' => $createdAt,

                'additional_notes' => 'NovaPS demo transaction',
            ]);

            // 2. Delivery
            $booking->delivery()->create([
                'address_snapshot' => $customer->address,

                'shipping_cost' => 10000,

                'delivery_distance_meters' => 3500,

                'delivery_duration_seconds' => 900,

                'shipped_at' => $isBooked
                    ? null
                    : $start->copy()->subMinutes(15),
            ]);

            // 3. Payment
            $booking->payment()->create([
                'payment_method' => PaymentMethod::QRIS,

                'payment_status' => $isBooked
                    ? PaymentStatus::Pending
                    : PaymentStatus::Paid,

                'payment_expires_at' => $createdAt
                    ->copy()
                    ->addMinutes(30),

                'payment_verified_at' => $paidAt,

                'paid_at' => $paidAt,

                'payment_proof_url' => $isBooked
                    ? null
                    : 'demo/payments/'.$scenario['code'].'.jpg',
            ]);

            // 4. Rental
            $rental = $booking->rentals()->create([
                'device_id' => $device->device_id,

                'start_time' => $start,

                'duration_hours' => $scenario['duration'],

                'price_per_day' => $device->price_per_day,

                'rental_status' => $scenario['status'],

                'rented_at' => $isBooked
                    ? null
                    : $start,

                'overdue_at' => $isReturned
                    ? $start->copy()->addHours(24)
                    : null,

                'returned_at' => $returnedAt,

                'condition_at_return' => $isReturned
                    ? 'Good'
                    : null,
            ]);

            // 5. Approved extension
            if ($scenario['code'] === 'DEMO0002') {
                $rental->extensions()->create([
                    'extra_days' => 1,

                    'status' => ExtensionStatus::Approved,

                    'payment_proof_url' => 'demo/extensions/DEMO0002.jpg',

                    'created_at' => $start
                        ->copy()
                        ->addHours(4),

                    'reviewed_at' => $start
                        ->copy()
                        ->addHours(5),

                    'reviewed_by' => $admin->id,
                ]);
            }

            // 6. Paid late fee
            if ($isReturned) {
                $rental->lateFee()->create([
                    'late_fee_amount' => 15000,

                    'late_fee_paid_at' => $returnedAt,

                    'late_fee_payment_method' => PaymentMethod::Cash,
                ]);
            }
        }
    }
}
