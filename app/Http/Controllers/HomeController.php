<?php

namespace App\Http\Controllers;

use App\Enums\DeviceStatus;
use App\Models\Device;
use App\Services\ConsoleAvailabilityService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(
        Request $request,
        ConsoleAvailabilityService $availabilityService
    ): Response {
        $schedule = null;
        $scheduleError = null;

        $devices = Device::query()
            ->where('status', DeviceStatus::Available->value);

        if ($request->hasAny(['start', 'days'])) {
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
                ],
                [
                    'start.required' => 'Tanggal dan jam mulai wajib diisi.',
                    'start.string' => 'Tanggal sewa tidak valid.',
                    'start.date_format' => 'Format tanggal sewa tidak valid.',
                    'days.required' => 'Durasi sewa wajib diisi.',
                    'days.integer' => 'Durasi sewa harus berupa bilangan bulat.',
                    'days.min' => 'Durasi sewa minimal 1 hari.',
                    'days.max' => 'Durasi sewa maksimal 30 hari.',
                ]
            );

            if ($validator->fails()) {
                $scheduleError = $validator->errors()->first();
            } else {
                $start = CarbonImmutable::parse(
                    $request->string('start')->toString(),
                    'Asia/Jakarta'
                );

                $days = $request->integer('days');

                if ($start->isPast()) {
                    $scheduleError = 'Waktu mulai sewa sudah terlewati.';
                } else {
                    $devices = $availabilityService
                        ->availableDevices($start, $days);

                    $schedule = [
                        'start' => $start->format('Y-m-d\TH:i'),
                        'days' => $days,
                    ];
                }
            }
        }

        $catalog = $devices
            ->whereIn('category', ['PS3', 'PS4'])
            ->select('category')
            ->selectRaw('MIN(price_per_day) AS price_per_day')
            ->selectRaw('COUNT(*) AS available_units')
            ->groupBy('category')
            ->get();

        $prices = $catalog->pluck('price_per_day', 'category');

        $units = $catalog->pluck('available_units', 'category');

        if ($schedule !== null) {
            $schedule['units'] = [
                'PS3' => (int) $units->get('PS3', 0),
                'PS4' => (int) $units->get('PS4', 0),
            ];
        }

        return Inertia::render('welcome', [
            'startingPrices' => [
                'PS3' => $prices->get('PS3'),
                'PS4' => $prices->get('PS4'),
            ],
            'schedule' => $schedule,
            'scheduleError' => $scheduleError,
        ]);
    }
}
