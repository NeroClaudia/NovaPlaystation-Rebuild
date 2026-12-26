<?php

namespace Tests\Postgres;

use App\Enums\ExtensionStatus;
use App\Enums\IdentityStatus;
use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\DeviceCategory;
use App\Models\User;

class ModelRelationshipTest extends PostgresTestCase
{
    public function test_customer_has_verified_identity(): void
    {
        $customer = User::with('identity')
            ->where('email', 'customer01@novaps.example')
            ->firstOrFail();

        $this->assertSame(
            UserRole::Customer,
            $customer->role
        );

        $this->assertNotNull($customer->identity);

        $this->assertSame(
            IdentityStatus::Verified,
            $customer->identity->identity_status
        );
    }

    public function test_category_has_devices(): void
    {
        $category = DeviceCategory::findOrFail('PS4');

        $count = $category->devices()
            ->where('serial_number', 'like', 'DEMO-%')
            ->count();

        $this->assertSame(10, $count);
    }

    public function test_booking_has_correct_relationships(): void
    {
        $booking = Booking::with([
            'customer',
            'staff',
            'delivery',
            'payment',
            'rentals.device',
        ])
            ->where('booking_code', 'DEMO0002')
            ->firstOrFail();

        $this->assertSame(
            'customer02@novaps.example',
            $booking->customer->email
        );

        $this->assertSame(
            UserRole::Admin,
            $booking->staff->role
        );

        $this->assertNotNull($booking->delivery);

        $this->assertSame(
            PaymentStatus::Paid,
            $booking->payment->payment_status
        );

        $this->assertCount(1, $booking->rentals);

        $rental = $booking->rentals->first();

        $this->assertSame(
            RentalStatus::Rented,
            $rental->rental_status
        );

        $this->assertSame(
            'DEMO-PS4-001',
            $rental->device->serial_number
        );
    }

    public function test_rental_has_approved_extension(): void
    {
        $booking = Booking::with('rentals.extensions')
            ->where('booking_code', 'DEMO0002')
            ->firstOrFail();

        $rental = $booking->rentals->first();

        $this->assertCount(1, $rental->extensions);

        $extension = $rental->extensions->first();

        $this->assertSame(1, $extension->extra_days);

        $this->assertSame(
            ExtensionStatus::Approved,
            $extension->status
        );
    }

    public function test_returned_rental_has_late_fee(): void
    {
        $booking = Booking::with('rentals.lateFee')
            ->where('booking_code', 'DEMO0003')
            ->firstOrFail();

        $rental = $booking->rentals->first();

        $this->assertSame(
            RentalStatus::Returned,
            $rental->rental_status
        );

        $this->assertNotNull($rental->lateFee);

        $this->assertSame(
            '15000.00',
            $rental->lateFee->late_fee_amount
        );
    }
}
