<?php

declare(strict_types=1);

namespace App\Locating\Tests\Service\Address\Location;

use App\Locating\Service\Address\Location\AddressCanonicalizerService;
use PHPUnit\Framework\TestCase;

final class AddressCanonicalizerServiceTest extends TestCase
{
    public function testNormalizeTrimsCityStateAndCountryLikeTheOtherAddressFields(): void
    {
        $normalized = (new AddressCanonicalizerService())->normalize([
            'street' => '  1   main  ',
            'city' => '  austin  ',
            'state' => ' tx ',
            'postal' => ' 78 701 ',
            'country' => ' us ',
        ], 'en');

        self::assertSame('1 main', $normalized['street']);
        self::assertSame('Austin', $normalized['city']);
        self::assertSame('TX', $normalized['state']);
        self::assertSame('78701', $normalized['postal']);
        self::assertSame('US', $normalized['country']);
        self::assertSame('en', $normalized['locale']);
        self::assertSame('New York', (new AddressCanonicalizerService())->normalize(['city' => 'new york'])['city']);
    }
}
