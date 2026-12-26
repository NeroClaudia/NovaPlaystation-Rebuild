<?php

namespace Tests\Feature;

use App\Enums\DeviceStatus;
use App\Enums\ExtensionStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Enums\UserRole;
use App\Models\Device;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Tests\TestCase;

class EnumCastingTest extends TestCase
{
    public function test_user_role_is_cast_to_enum(): void
    {
        $user = new User;

        $user->role = 'admin';

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertTrue($user->role->isAdmin());
    }

    public function test_device_status_is_cast_to_enum(): void
    {
        $device = new Device;

        $device->status = 'Maintenance';

        $this->assertSame(
            DeviceStatus::Maintenance,
            $device->status
        );

        $this->assertTrue(
            $device->status->isUnderMaintenance()
        );
    }

    public function test_payment_enums_are_cast_correctly(): void
    {
        $payment = new Payment;

        $payment->payment_method = 'QRIS';
        $payment->payment_status = 'Paid';

        $this->assertSame(
            PaymentMethod::QRIS,
            $payment->payment_method
        );

        $this->assertSame(
            PaymentStatus::Paid,
            $payment->payment_status
        );

        $this->assertTrue(
            $payment->payment_status->isPaid()
        );
    }

    public function test_rental_status_is_cast_to_enum(): void
    {
        $rental = new Rental;

        $rental->rental_status = 'Overdue';

        $this->assertSame(
            RentalStatus::Overdue,
            $rental->rental_status
        );

        $this->assertTrue(
            $rental->rental_status->isOverdue()
        );
    }

    public function test_active_extension_statuses(): void
    {
        $this->assertTrue(
            ExtensionStatus::PendingPayment->isActive()
        );

        $this->assertTrue(
            ExtensionStatus::AwaitingVerification->isActive()
        );

        $this->assertFalse(
            ExtensionStatus::Approved->isActive()
        );

        $this->assertFalse(
            ExtensionStatus::Rejected->isActive()
        );

        $this->assertFalse(
            ExtensionStatus::Expired->isActive()
        );
    }

    public function test_invalid_status_returns_null(): void
    {
        $this->assertNull(
            RentalStatus::tryFrom('InvalidStatus')
        );
    }
}
