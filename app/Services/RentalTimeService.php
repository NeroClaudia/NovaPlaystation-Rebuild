<?php

namespace App\Services;

use Carbon\CarbonImmutable;

class RentalTimeService
{
    public function timezone(): string
    {
        return config()->string('novaps.timezone');
    }

    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now($this->timezone());
    }

    public function parse(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse(
            $value,
            $this->timezone()
        )->setTimezone($this->timezone());
    }

    public function isPastRentalTime(
        CarbonImmutable $startTime
    ): bool {
        return $startTime
            ->setTimezone($this->timezone())
            ->startOfMinute()
            ->lessThan(
                $this->now()->startOfMinute()
            );
    }

    public function canOpenCheckout(
        CarbonImmutable $requestedStart
    ): bool {
        $graceMinutes = config()->integer(
            'novaps.checkout_start_grace_minutes'
        );

        return $requestedStart->greaterThanOrEqualTo(
            $this->now()->subMinutes($graceMinutes)
        );
    }

    public function effectiveStart(
        CarbonImmutable $requestedStart
    ): CarbonImmutable {
        $now = $this->now()->startOfSecond();

        $requestedStart = $requestedStart
            ->setTimezone($this->timezone());

        return $requestedStart->greaterThan($now)
            ? $requestedStart
            : $now;
    }

    public function checkoutExpiresAt(): CarbonImmutable
    {
        return $this->now()->addMinutes(
            config()->integer(
                'novaps.checkout_expiration_minutes'
            )
        );
    }

    public function format(
        CarbonImmutable $value
    ): string {
        return $value
            ->setTimezone($this->timezone())
            ->settings(['locale' => 'id'])
            ->translatedFormat('d M Y, H:i').' WIB';
    }
}
