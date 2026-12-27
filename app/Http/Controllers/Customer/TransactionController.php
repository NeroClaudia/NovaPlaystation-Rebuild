<?php

namespace App\Http\Controllers\Customer;

use App\Enums\FulfillmentStatus;
use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use stdClass;

class TransactionController extends Controller
{
    public function __invoke(
        Request $request,
        string $code
    ): Response {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        $now = CarbonImmutable::now('Asia/Jakarta');

        $rows = DB::table('bookings as b')
            ->leftJoin(
                'deliveries as s',
                's.booking_id',
                '=',
                'b.booking_id'
            )
            ->leftJoin(
                'payments as p',
                'p.booking_id',
                '=',
                'b.booking_id'
            )
            ->leftJoin(
                'v_rental as r',
                'r.booking_id',
                '=',
                'b.booking_id'
            )
            ->leftJoin(
                'devices as d',
                'd.device_id',
                '=',
                'r.device_id'
            )
            ->leftJoin(
                'late_fees as f',
                'f.rental_id',
                '=',
                'r.rental_id'
            )
            ->where('b.customer_id', $customer->id)
            ->where('b.booking_code', $code)
            ->select([
                'b.booking_code',
                'b.fulfillment_status',

                'p.payment_method',
                'p.payment_status',

                'r.rental_id',
                'r.rental_status',
                'r.start_time',
                'r.end_time',
                'r.returned_at',
                'r.total_cost',

                'd.device_name',

                'f.late_fee_amount',
                'f.late_fee_paid_at',
            ])
            ->selectRaw('
                COALESCE(s.shipping_cost, 0) AS shipping
            ')
            ->selectRaw('
                COALESCE(SUM(r.total_cost) OVER (), 0)
                + COALESCE(s.shipping_cost, 0) AS total
            ')
            ->orderBy('r.rental_id')
            ->get();

        $booking = $rows->first();

        abort_if($booking === null, 404);

        $units = $rows
            ->whereNotNull('rental_id')
            ->values()
            ->map(function (stdClass $unit) use ($now): array {
                $end = CarbonImmutable::parse($unit->end_time)
                    ->setTimezone('Asia/Jakarta');

                $status = match ($unit->rental_status) {
                    RentalStatus::Booked->value => 'Dipesan',

                    RentalStatus::Rented->value => $end->lessThanOrEqualTo($now)
                            ? 'Terlambat'
                            : 'Sedang disewa',

                    RentalStatus::Overdue->value => 'Terlambat',

                    RentalStatus::Returned->value => 'Dikembalikan',

                    RentalStatus::Cancelled->value => 'Dibatalkan',

                    default => 'Tidak diketahui',
                };

                return [
                    'id' => (int) $unit->rental_id,

                    'name' => $unit->device_name ?? 'Konsol',

                    'status' => $status,

                    'start' => $this->formatDate(
                        $unit->start_time
                    ),

                    'end' => $this->formatDate(
                        $unit->end_time
                    ),

                    'returned' => $unit->returned_at !== null
                        ? $this->formatDate($unit->returned_at)
                        : null,

                    'cost' => (string) $unit->total_cost,

                    'fee' => $unit->late_fee_amount !== null
                        ? (string) $unit->late_fee_amount
                        : null,

                    'feePaid' => $unit->late_fee_paid_at !== null,
                ];
            })
            ->all();

        return Inertia::render('customer/transaction', [
            'booking' => [
                'code' => $booking->booking_code,

                'status' => match ($booking->fulfillment_status) {
                    FulfillmentStatus::Pending->value => 'Menunggu konfirmasi',

                    FulfillmentStatus::Confirmed->value => 'Dikonfirmasi',

                    FulfillmentStatus::Shipped->value => 'Sedang diantar',

                    FulfillmentStatus::Complete->value => 'Sudah diserahkan',

                    FulfillmentStatus::Cancelled->value => 'Dibatalkan',

                    default => 'Tidak diketahui',
                },

                'payment' => match ($booking->payment_status) {
                    PaymentStatus::Pending->value => 'Menunggu pembayaran',

                    PaymentStatus::AwaitingVerification->value => 'Menunggu verifikasi',

                    PaymentStatus::Paid->value => 'Lunas',

                    PaymentStatus::Rejected->value => 'Ditolak',

                    PaymentStatus::Expired->value => 'Kedaluwarsa',

                    PaymentStatus::Cancelled->value => 'Dibatalkan',

                    default => 'Belum tersedia',
                },

                'method' => match ($booking->payment_method) {
                    'Cash' => 'Tunai',
                    'QRIS' => 'QRIS',
                    default => 'Belum dipilih',
                },

                'shipping' => (string) $booking->shipping,

                'total' => (string) $booking->total,
            ],

            'units' => $units,
        ]);
    }

    private function formatDate(string $value): string
    {
        return CarbonImmutable::parse($value)
            ->setTimezone('Asia/Jakarta')
            ->settings(['locale' => 'id'])
            ->translatedFormat('d M Y, H:i').' WIB';
    }
}
