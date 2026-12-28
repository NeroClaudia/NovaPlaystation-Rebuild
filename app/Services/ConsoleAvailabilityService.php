<?php

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Enums\FulfillmentStatus;
use App\Enums\RentalStatus;
use App\Models\Device;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ConsoleAvailabilityService
{
    public function isPastRentalTime(
        CarbonImmutable $startTime
    ): bool {
        $now = CarbonImmutable::now('Asia/Jakarta')
            ->startOfMinute();

        return $startTime
            ->setTimezone('Asia/Jakarta')
            ->startOfMinute()
            ->lessThan($now);
    }

    /**
     * @return Builder<Device>
     */
    public function availableDevices(CarbonImmutable $startTime, int $durationDays): Builder
    {
        if ($durationDays < 1) {
            throw new InvalidArgumentException('Durasi sewa minimal satu hari');
        }

        $startTime = $startTime->utc();

        $endTime = $startTime->addDays($durationDays);

        $conflictingRentals = DB::table('v_rental as r')
            ->join(
                'bookings as b',
                'b.booking_id',
                '=',
                'r.booking_id'
            )
            ->selectRaw('1')
            ->whereColumn('r.device_id', 'devices.device_id')
            ->whereNull('r.returned_at')
            ->whereRaw(
                <<<'SQL'
                (
                    r.rental_status = ?

                    OR (
                        r.rental_status = ?
                        AND r.end_time <= CURRENT_TIMESTAMP
                    )

                    OR (
                        (
                            r.rental_status = ?

                            OR (
                                r.rental_status = ?
                                AND b.fulfillment_status <> ?
                            )
                        )
                        AND r.start_time < ?
                        AND r.end_time > ?
                    )
                )
            SQL,
                [
                    RentalStatus::Overdue->value,
                    RentalStatus::Rented->value,
                    RentalStatus::Rented->value,
                    RentalStatus::Booked->value,
                    FulfillmentStatus::Cancelled->value,
                    $endTime->toIso8601String(),
                    $startTime->toIso8601String(),
                ]
            );

        return Device::query()
            ->where('status', DeviceStatus::Available->value)
            ->whereNotExists($conflictingRentals);
    }
}
