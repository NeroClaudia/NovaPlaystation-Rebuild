<?php

namespace App\Http\Controllers\Customer;

use App\Enums\FulfillmentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use stdClass;

class CustomerDashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        return Inertia::render('customer/dashboard', [
            'activeRentals' => fn () => $this->activeRentals(
                $customer->id
            ),
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function activeRentals(int $customerId): array
    {
        $now = CarbonImmutable::now('Asia/Jakarta');

        return DB::table('v_rental as r')
            ->join(
                'bookings as b',
                'b.booking_id',
                '=',
                'r.booking_id'
            )
            ->join(
                'devices as d',
                'd.device_id',
                '=',
                'r.device_id'
            )
            ->where('b.customer_id', $customerId)
            ->where(
                'b.fulfillment_status',
                '<>',
                FulfillmentStatus::Cancelled->value
            )
            ->whereIn('r.rental_status', [
                RentalStatus::Rented->value,
                RentalStatus::Overdue->value,
            ])
            ->whereNull('r.returned_at')
            ->orderBy('r.end_time')
            ->orderBy('r.rental_id')
            ->get([
                'r.rental_id',
                'b.booking_code',
                'd.device_name',
                'r.start_time',
                'r.end_time',
                'r.rental_status',
            ])
            ->map(function (stdClass $rental) use ($now): array {
                $start = CarbonImmutable::parse($rental->start_time)
                    ->setTimezone('Asia/Jakarta');

                $end = CarbonImmutable::parse($rental->end_time)
                    ->setTimezone('Asia/Jakarta');

                return [
                    'id' => $rental->rental_id,
                    'bookingCode' => $rental->booking_code,
                    'device' => $rental->device_name,

                    'start' => $start
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'deadline' => $end
                        ->locale('id')
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'overdue' => $end->lessThanOrEqualTo($now)
                        || $rental->rental_status === RentalStatus::Overdue->value,

                    'endMs' => $end->getTimestamp() * 1000,

                    'asOfMs' => $now->getTimestamp() * 1000,
                ];
            })
            ->all();
    }
}
