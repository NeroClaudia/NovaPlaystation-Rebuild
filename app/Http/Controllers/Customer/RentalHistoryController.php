<?php

namespace App\Http\Controllers\Customer;

use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use stdClass;

class RentalHistoryController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:8',
                'regex:/^[a-zA-Z0-9]+$/',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    RentalStatus::Returned->value,
                    RentalStatus::Cancelled->value,
                ]),
            ],

            'from' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'to' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when(
                    $request->filled('from'),
                    ['after_or_equal:from']
                ),
            ],

            'cursor' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'q.regex' => 'Kode booking hanya boleh berisi huruf dan angka.',
            'q.max' => 'Kode booking maksimal 8 karakter.',
            'status.in' => 'Status penyewaan tidak valid.',
            'from.date_format' => 'Tanggal awal tidak valid.',
            'to.date_format' => 'Tanggal akhir tidak valid.',
            'to.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
        ]);

        $filters = [
            'q' => strtoupper(trim($request->string('q')->toString())),
            'status' => $request->string('status')->toString(),
            'from' => $request->string('from')->toString(),
            'to' => $request->string('to')->toString(),
        ];

        $query = DB::table('v_rental as r')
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
            ->where('b.customer_id', $customer->id)
            ->whereIn('r.rental_status', [
                RentalStatus::Returned->value,
                RentalStatus::Cancelled->value,
            ]);

        if ($filters['q'] !== '') {
            $query->where(
                'b.booking_code',
                'like',
                $filters['q'].'%'
            );
        }

        if ($filters['status'] !== '') {
            $query->where(
                'r.rental_status',
                $filters['status']
            );
        }

        if ($filters['from'] !== '') {
            $from = CarbonImmutable::parse(
                $filters['from'],
                'Asia/Jakarta'
            )->startOfDay()->utc();

            $query->where(
                'r.start_time',
                '>=',
                $from->toIso8601String()
            );
        }

        if ($filters['to'] !== '') {
            $to = CarbonImmutable::parse(
                $filters['to'],
                'Asia/Jakarta'
            )->startOfDay()->addDay()->utc();

            $query->where(
                'r.start_time',
                '<',
                $to->toIso8601String()
            );
        }

        $rentals = $query
            ->select([
                'r.rental_id',
                'r.start_time',
                'r.rental_status',
                'b.booking_code',
                'd.device_name',
            ])
            ->orderByDesc('r.start_time')
            ->orderByDesc('r.rental_id')
            ->cursorPaginate(10);

        $rentals->appends($filters);

        $items = array_map(
            function (stdClass $rental): array {
                $start = CarbonImmutable::parse($rental->start_time)
                    ->setTimezone('Asia/Jakarta');

                return [
                    'id' => (int) $rental->rental_id,

                    'code' => $rental->booking_code,

                    'device' => $rental->device_name,

                    'start' => $start
                        ->settings(['locale' => 'id'])
                        ->translatedFormat('d M Y, H:i').' WIB',

                    'status' => match ($rental->rental_status) {
                        RentalStatus::Returned->value => 'Dikembalikan',
                        RentalStatus::Cancelled->value => 'Dibatalkan',
                        default => 'Tidak diketahui',
                    },
                ];
            },
            $rentals->items()
        );

        return Inertia::render('customer/history', [
            'filters' => $filters,
            'rentals' => $items,
            'previous' => $rentals->previousPageUrl(),
            'next' => $rentals->nextPageUrl(),
        ]);
    }
}
