<?php

namespace App\Http\Controllers;

use App\Enums\DeviceStatus;
use App\Models\Device;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $prices = Device::query()
            ->select('category')
            ->selectRaw('MIN(price_per_day) AS price_per_day')
            ->where('status', DeviceStatus::Available->value)
            ->whereIn('category', ['PS3', 'PS4'])
            ->groupBy('category')
            ->get()
            ->pluck('price_per_day', 'category');

        return Inertia::render('welcome', [
            'startingPrices' => [
                'PS3' => $prices->get('PS3'),
                'PS4' => $prices->get('PS4'),
            ],
        ]);
    }
}
