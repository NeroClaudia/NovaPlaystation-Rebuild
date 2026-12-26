<?php

namespace Tests\Unit;

use App\Support\PhoneNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhoneNumberTest extends TestCase
{
    #[DataProvider('phoneNumbers')]
    public function test_phone_number_normalization(
        string $input,
        string $expected
    ): void {
        $this->assertSame(
            $expected,
            PhoneNumber::normalize($input)
        );
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function phoneNumbers(): array
    {
        return [
            'local format' => [
                '081234567890',
                '081234567890',
            ],

            'international format' => [
                '+6281234567890',
                '081234567890',
            ],

            'country code without plus' => [
                '6281234567890',
                '081234567890',
            ],

            'spaces and dashes' => [
                '+62 812-3456-7890',
                '081234567890',
            ],

            'leading and trailing spaces' => [
                ' 081234567890 ',
                '081234567890',
            ],
        ];
    }
}
