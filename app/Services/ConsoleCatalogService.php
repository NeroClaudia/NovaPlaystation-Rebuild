<?php

namespace App\Services;

use App\Enums\DeviceStatus;
use App\Models\Device;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ConsoleCatalogService
{
    public function __construct(
        private readonly ConsoleAvailabilityService $availability
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function search(
        Request $request,
        bool $withDefaultPrices = true
    ): array {
        $schedule = null;

        $scheduleError = null;

        if ($request->hasAny(['start', 'days', 'quantity'])) {
            $validator = Validator::make(
                $request->query(),
                [
                    'start' => [
                        'required',
                        'string',
                        'date_format:Y-m-d\TH:i',
                    ],

                    'days' => [
                        'required',
                        'integer',
                        'min:1',
                        'max:30',
                    ],

                    'quantity' => [
                        'sometimes',
                        'required',
                        'integer',
                        'min:1',
                        'max:10',
                    ],
                ],
                [
                    'start.required' => 'Tanggal dan jam mulai wajib diisi.',

                    'start.string' => 'Tanggal sewa tidak valid.',

                    'start.date_format' => 'Format tanggal sewa tidak valid.',

                    'days.required' => 'Durasi sewa wajib diisi.',

                    'days.integer' => 'Durasi sewa harus berupa bilangan bulat.',

                    'days.min' => 'Durasi sewa minimal 1 hari.',

                    'days.max' => 'Durasi sewa maksimal 30 hari.',

                    'quantity.required' => 'Jumlah konsol wajib diisi.',

                    'quantity.integer' => 'Jumlah konsol harus berupa bilangan bulat.',

                    'quantity.min' => 'Jumlah konsol minimal 1 unit.',

                    'quantity.max' => 'Jumlah konsol maksimal 10 unit.',
                ]
            );

            if ($validator->fails()) {
                $scheduleError = $validator->errors()->first();
            } else {
                $start = CarbonImmutable::parse(
                    $request->string('start')->toString(),
                    'Asia/Jakarta'
                );

                if ($this->availability->isPastRentalTime($start)) {
                    $scheduleError = 'Waktu mulai sewa sudah terlewati.';
                } else {
                    $schedule = [
                        'start' => $start->format('Y-m-d\TH:i'),
                        'days' => $request->integer('days'),
                        'quantity' => $request->integer('quantity', 1),
                    ];
                }
            }
        }

        if ($schedule === null) {
            if (! $withDefaultPrices) {
                return [
                    'startingPrices' => [],
                    'schedule' => null,
                    'scheduleError' => $scheduleError,
                ];
            }

            $prices = Device::query()
                ->where('status', DeviceStatus::Available->value)
                ->whereIn('category', ['PS3', 'PS4'])
                ->select('category')
                ->selectRaw('MIN(price_per_day) AS price_per_day')
                ->groupBy('category')
                ->get()
                ->pluck('price_per_day', 'category');
        } else {
            $start = CarbonImmutable::parse(
                $schedule['start'],
                'Asia/Jakarta'
            );

            $days = $schedule['days'];

            $quantity = $schedule['quantity'];

            $rankedDevices = $this->availability
                ->availableDevices($start, $days)
                ->whereIn('category', ['PS3', 'PS4'])
                ->select([
                    'category',
                    'price_per_day',
                ])
                ->selectRaw('
                    ROW_NUMBER() OVER (
                        PARTITION BY category
                        ORDER BY price_per_day, device_id
                    ) AS unit_rank
                ');

            $catalog = DB::query()
                ->fromSub($rankedDevices->toBase(), 'ranked')
                ->select('category')
                ->selectRaw('MIN(price_per_day) AS price_per_day')
                ->selectRaw('COUNT(*) AS available_units')
                ->selectRaw(
                    '
                    CASE
                        WHEN COUNT(*) >= ?
                        THEN CAST(
                            SUM(
                                CASE
                                    WHEN unit_rank <= ?
                                    THEN price_per_day
                                    ELSE 0
                                END
                            ) * CAST(? AS INTEGER)
                            AS TEXT
                        )
                    END AS estimate
                    ',
                    [
                        $quantity,
                        $quantity,
                        $days,
                    ]
                )
                ->groupBy('category')
                ->get();

            $prices = $catalog->pluck(
                'price_per_day',
                'category'
            );

            $units = $catalog->pluck(
                'available_units',
                'category'
            );

            $estimates = $catalog->pluck(
                'estimate',
                'category'
            );

            $schedule['units'] = [
                'PS3' => (int) $units->get('PS3', 0),
                'PS4' => (int) $units->get('PS4', 0),
            ];

            $schedule['estimates'] = [
                'PS3' => $estimates->get('PS3'),
                'PS4' => $estimates->get('PS4'),
            ];
        }

        return [
            'startingPrices' => [
                'PS3' => $prices->get('PS3'),
                'PS4' => $prices->get('PS4'),
            ],

            'schedule' => $schedule,

            'scheduleError' => $scheduleError,
        ];
    }
}
