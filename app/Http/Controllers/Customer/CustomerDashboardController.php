<?php

namespace App\Http\Controllers\Customer;

use App\Enums\FulfillmentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ConsoleCatalogService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use stdClass;

class CustomerDashboardController extends Controller
{
    public function __invoke(
        Request $request,
        ConsoleCatalogService $catalog
    ): Response {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        return Inertia::render('customer/dashboard', [
            'activeRentals' => fn () => $this->activeRentals(
                $customer->id
            ),

            'upcomingBookings' => fn () => $this->upcomingBookings(
                $customer->id
            ),

            'availability' => fn () => $catalog->search(
                $request,
                false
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
                        ->settings(['locale' => 'id'])
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'deadline' => $end
                        ->settings(['locale' => 'id'])
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'overdue' => $end->lessThanOrEqualTo($now)
                        || $rental->rental_status === RentalStatus::Overdue->value,

                    'endMs' => $end->getTimestamp() * 1000,

                    'asOfMs' => $now->getTimestamp() * 1000,
                ];
            })
            ->all();
    }

    /**
     * @return array{
     *     items: array<int, array<string, mixed>>,
     *     previous: string|null,
     *     next: string|null
     * }
     */
    private function upcomingBookings(int $customerId): array
    {
        $bookings = DB::table('bookings as b')
            ->join(
                'v_rental as r',
                'r.booking_id',
                '=',
                'b.booking_id'
            )
            ->where('b.customer_id', $customerId)
            ->whereIn('b.fulfillment_status', [
                FulfillmentStatus::Pending->value,
                FulfillmentStatus::Confirmed->value,
                FulfillmentStatus::Shipped->value,
            ])
            ->where(
                'r.rental_status',
                RentalStatus::Booked->value
            )
            ->whereNull('r.returned_at')
            ->select([
                'b.booking_id',
                'b.booking_code',
                'b.fulfillment_status',
            ])
            ->selectRaw('MIN(r.start_time) AS starts_at')
            ->selectRaw('COUNT(*) AS units')
            ->groupBy([
                'b.booking_id',
                'b.booking_code',
                'b.fulfillment_status',
            ])
            ->orderBy('starts_at')
            ->orderBy('b.booking_id')
            ->simplePaginate(
                3,
                ['*'],
                'upcomingPage'
            );

        $items = array_map(
            function (stdClass $booking): array {
                $start = CarbonImmutable::parse($booking->starts_at)
                    ->setTimezone('Asia/Jakarta');

                return [
                    'id' => (int) $booking->booking_id,

                    'code' => $booking->booking_code,

                    'units' => (int) $booking->units,

                    'start' => $start
                        ->settings(['locale' => 'id'])
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'status' => match ($booking->fulfillment_status) {
                        FulfillmentStatus::Pending->value => 'Menunggu konfirmasi',
                        FulfillmentStatus::Confirmed->value => 'Dikonfirmasi',
                        FulfillmentStatus::Shipped->value => 'Sedang diantar',
                        default => 'Diproses',
                    },
                ];
            },
            $bookings->items()
        );

        return [
            'items' => $items,
            'previous' => $bookings->previousPageUrl(),
            'next' => $bookings->nextPageUrl(),
        ];
    }
}
