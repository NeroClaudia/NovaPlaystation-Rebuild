<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() === 'sqlite') {
            Schema::create('devices', function (Blueprint $table) {
                $table->id('device_id');
                $table->string('category');
                $table->decimal('price_per_day', 10, 2);
                $table->string('status');
            });
        }
    }

    public function test_homepage_can_be_accessed(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->has('startingPrices')
            );
    }

    public function test_homepage_displays_lowest_operational_device_price(): void
    {
        DB::table('devices')->insert([
            [
                'category' => 'PS3',
                'price_per_day' => 35000,
                'status' => 'Available',
            ],
            [
                'category' => 'PS3',
                'price_per_day' => 30000,
                'status' => 'Available',
            ],
            [
                'category' => 'PS3',
                'price_per_day' => 10000,
                'status' => 'Maintenance',
            ],
            [
                'category' => 'PS4',
                'price_per_day' => 50000,
                'status' => 'Available',
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('welcome')
                ->where('startingPrices.PS3', '30000.00')
                ->where('startingPrices.PS4', '50000.00')
            );
    }

    public function test_homepage_handles_empty_catalog(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('startingPrices.PS3', null)
                    ->where('startingPrices.PS4', null)
            );
    }

    public function test_invalid_rental_duration_is_rejected(): void
    {
        $this->get(route('home', [
            'start' => now()->addDays(7)->format('Y-m-d\TH:i'),
            'days' => 0,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule', null)
                    ->where(
                        'scheduleError',
                        'Durasi sewa minimal 1 hari.'
                    )
            );
    }

    public function test_past_rental_date_is_rejected(): void
    {
        $this->get(route('home', [
            'start' => '2020-01-01T10:00',
            'days' => 1,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule', null)
                    ->where(
                        'scheduleError',
                        'Waktu mulai sewa sudah terlewati.'
                    )
            );
    }

    public function test_zero_console_quantity_is_rejected(): void
    {
        $this->get(route('home', [
            'start' => now('Asia/Jakarta')
                ->addDays(7)
                ->format('Y-m-d\TH:i'),
            'days' => 2,
            'quantity' => 0,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule', null)
                    ->where(
                        'scheduleError',
                        'Jumlah konsol minimal 1 unit.'
                    )
            );
    }

    public function test_excessive_console_quantity_is_rejected(): void
    {
        $this->get(route('home', [
            'start' => now('Asia/Jakarta')
                ->addDays(7)
                ->format('Y-m-d\TH:i'),
            'days' => 2,
            'quantity' => 11,
        ]))
            ->assertOk()
            ->assertInertia(
                fn (Assert $page) => $page
                    ->component('welcome')
                    ->where('schedule', null)
                    ->where(
                        'scheduleError',
                        'Jumlah konsol maksimal 10 unit.'
                    )
            );
    }
}
