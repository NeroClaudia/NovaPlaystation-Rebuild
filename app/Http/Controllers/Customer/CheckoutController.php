<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ConsoleAvailabilityService;
use App\Services\RentalTimeService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly ConsoleAvailabilityService $availability,
        private readonly RentalTimeService $time
    ) {}

    public function show(Request $request): Response
    {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        $validator = Validator::make($request->query(), [
            'category' => ['required', 'string', 'in:PS3,PS4'],
            'start' => ['required', 'string', 'date_format:Y-m-d\TH:i'],
            'days' => ['required', 'integer', 'between:1,30'],
            'quantity' => ['required', 'integer', 'between:1,10'],
        ]);

        if ($validator->fails()) {
            return $this->unavailable(
                'Informasi pesanan tidak valid. Silakan pilih jadwal kembali.'
            );
        }

        $category = $request->string('category')->toString();

        $requestedStart = $this->time->parse(
            $request->string('start')->toString()
        );

        $days = $request->integer('days');

        $quantity = $request->integer('quantity');

        if (! $this->time->canOpenCheckout($requestedStart)) {
            return $this->unavailable(
                'Jadwal yang dipilih sudah terlalu lama. Silakan periksa kembali ketersediaan konsol.'
            );
        }

        $start = $this->time->effectiveStart(
            $requestedStart
        );

        $expiresAt = $this->time->checkoutExpiresAt();

        $devices = $this->selectDevices(
            $category,
            $start,
            $days,
            $quantity
        );

        if (count($devices) !== $quantity) {
            return $this->unavailable(
                'Stok konsol sudah berubah. Silakan pilih jadwal lain.'
            );
        }

        $subtotal = $this->subtotal($devices, $days);

        $shipping = $this->shippingCost();

        $end = $start->addDays($days);

        $action = URL::temporarySignedRoute(
            'customer.placeOrder',
            $expiresAt,
            [
                'customer' => $customer->id,
                'category' => $category,
                'start' => $start->toIso8601String(),
                'days' => $days,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'code' => strtoupper(bin2hex(random_bytes(4))),
            ]
        );

        return Inertia::render('customer/checkout', [
            'unavailable' => null,

            'checkout' => [
                'category' => $category,

                'source' => $request->query('source') === 'dashboard'
                    ? 'dashboard'
                    : 'home',

                'startInput' => $start->format('Y-m-d\TH:i'),

                'start' => $this->time->format($start),

                'end' => $this->time->format($end),

                'days' => $days,

                'quantity' => $quantity,

                'subtotal' => $subtotal,

                'shipping' => $shipping,

                'total' => $subtotal + ($shipping * 100),

                'address' => $customer->address ?? '',

                'action' => $action,

                'expiresAt' => $this->time->format($expiresAt),

                'expiresAtMs' => $expiresAt->getTimestamp() * 1000,

                'serverNowMs' => $this->time->now()->getTimestamp() * 1000,
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $customer = $request->user();

        abort_unless($customer instanceof User, 401);

        abort_unless(
            (int) $request->query('customer') === $customer->id,
            403
        );

        $request->validate(
            [
                'address' => [
                    'required',
                    'string',
                    'min:10',
                    'max:500',
                ],
            ],
            [
                'address.required' => 'Alamat pengiriman wajib diisi.',

                'address.min' => 'Alamat pengiriman minimal 10 karakter.',

                'address.max' => 'Alamat pengiriman maksimal 500 karakter.',
            ]
        );

        $address = $request->string('address')->trim()->toString();

        $category = (string) $request->query('category');

        $start = $this->time->parse(
            (string) $request->query('start')
        );

        $days = (int) $request->query('days');

        $quantity = (int) $request->query('quantity');

        $expectedSubtotal = (int) $request->query('subtotal');

        $expectedShipping = (int) $request->query('shipping');

        $code = (string) $request->query('code');

        DB::transaction(function () use (
            $customer,
            $address,
            $category,
            $start,
            $days,
            $quantity,
            $expectedSubtotal,
            $expectedShipping,
            $code
        ): void {
            $categoryRow = DB::table('device_categories')
                ->where('category', $category)
                ->lockForUpdate()
                ->first();

            abort_if($categoryRow === null, 404);

            $existing = DB::table('bookings')
                ->where('booking_code', $code)
                ->first();

            if ($existing !== null) {
                if ((int) $existing->customer_id === $customer->id) {
                    return;
                }

                throw ValidationException::withMessages([
                    'order' => 'Silakan muat ulang halaman checkout.',
                ]);
            }

            $start = $this->time->effectiveStart($start);

            $devices = $this->selectDevices(
                $category,
                $start,
                $days,
                $quantity,
                true
            );

            if (count($devices) !== $quantity) {
                throw ValidationException::withMessages([
                    'order' => 'Stok konsol sudah berubah. Silakan periksa kembali jadwal sewa.',
                ]);
            }

            $subtotal = $this->subtotal($devices, $days);

            $shipping = $this->shippingCost();

            if (
                $subtotal !== $expectedSubtotal
                || $shipping !== $expectedShipping
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Biaya sewa berubah. Periksa kembali total pesanan.',
                ]);
            }

            $bookingId = DB::table('bookings')->insertGetId([
                'booking_code' => $code,
                'customer_id' => $customer->id,
                'fulfillment_status' => 'Pending',
                'scheduled_at' => $start->toIso8601String(),
            ], 'booking_id');

            DB::table('deliveries')->insert([
                'booking_id' => $bookingId,
                'address_snapshot' => $address,
                'shipping_cost' => $shipping,
            ]);

            $rentals = [];

            foreach ($devices as $device) {
                $rentals[] = [
                    'booking_id' => $bookingId,
                    'device_id' => $device['id'],
                    'start_time' => $start->toIso8601String(),
                    'duration_hours' => $days * 24,
                    'price_per_day' => $device['price'],
                    'rental_status' => 'Booked',
                ];
            }

            DB::table('rentals')->insert($rentals);

            DB::table('payments')->insert([
                'booking_id' => $bookingId,
                'payment_method' => 'Cash',
                'payment_status' => 'Pending',
            ]);
        }, 3);

        return to_route('customer.transaction', [
            'code' => $code,
        ]);
    }

    /**
     * @return list<array{id: int, price: string, cents: int}>
     */
    private function selectDevices(
        string $category,
        CarbonImmutable $start,
        int $days,
        int $quantity,
        bool $lock = false
    ): array {
        $query = $this->availability
            ->availableDevices($start, $days)
            ->where('category', $category)
            ->orderBy('price_per_day')
            ->orderBy('device_id')
            ->limit($quantity)
            ->select([
                'device_id',
                'price_per_day',
            ])
            ->selectRaw(
                'CAST(price_per_day * 100 AS BIGINT) AS price_cents'
            );

        if ($lock) {
            $query->lockForUpdate();
        }

        $devices = [];

        foreach ($query->get() as $device) {
            $devices[] = [
                'id' => (int) $device->device_id,
                'price' => $device->price_per_day,
                'cents' => (int) $device->getAttribute('price_cents'),
            ];
        }

        return $devices;
    }

    /**
     * @param  list<array{id: int, price: string, cents: int}>  $devices
     */
    private function subtotal(array $devices, int $days): int
    {
        $subtotal = 0;

        foreach ($devices as $device) {
            $subtotal += $device['cents'] * $days;
        }

        return $subtotal;
    }

    private function shippingCost(): int
    {
        $shipping = filter_var(
            config('novaps.shipping_cost'),
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                    'max_range' => 2147483647,
                ],
            ]
        );

        abort_unless(
            is_int($shipping),
            503,
            'Tarif pengiriman belum tersedia.'
        );

        return $shipping;
    }

    private function formatDate(CarbonImmutable $date): string
    {
        return $date
            ->settings(['locale' => 'id'])
            ->translatedFormat('d M Y, H:i').' WIB';
    }

    private function unavailable(string $message): Response
    {
        $request = request();

        $fromDashboard = $request->query('source') === 'dashboard';

        $retryUrl = $fromDashboard
            ? route('customer.dashboard').'#booking'
            : route('home').'#consoles';

        return Inertia::render('customer/checkout', [
            'checkout' => null,
            'unavailable' => $message,
            'retryUrl' => $retryUrl,
        ]);
    }
}
