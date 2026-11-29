<?php

declare(strict_types=1);

namespace App\Locating\Tests\Service\Provider\Location;

use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\AddressResult;
use App\Locating\Model\Location\AddressStatus;
use App\Locating\Service\Address\Location\AddressGeocodeBridge;
use App\Locating\Service\Provider\Location\AddressProviderRouter;
use App\Locating\ServiceInterface\Address\Location\AddressQuotaGuardServiceInterface;
use App\Locating\ServiceInterface\Provider\Location\GeocodeLocationProviderInterface;
use PHPUnit\Framework\TestCase;

final class AddressGeocodeBridgeTest extends TestCase
{
    public function testOrderedFailoverAndImmutableEnrichment(): void
    {
        $failed = $this->provider('unavailable');
        $failed->expects(self::once())->method('geocode')->willThrowException(new \RuntimeException('unavailable'));
        $bad = $this->provider('invalid');
        $bad->expects(self::once())->method('geocode')->willReturn([['lat' => 999, 'lon' => 2]]);
        $good = $this->provider('configured-provider');
        $good->expects(self::once())->method('geocode')
            ->with('Main, Houston, TX, 77001', 'US')
            ->willReturn([['lat' => null, 'lon' => 1], ['lat' => '29.76', 'lon' => '-95.36']]);
        $unused = $this->provider('unused');
        $unused->expects(self::never())->method('geocode');
        $quota = $this->createMock(AddressQuotaGuardServiceInterface::class);
        $quota->expects(self::once())->method('isAllowed')->with('geocode')->willReturn(true);

        $address = new AddressData('Main', 'Houston', 'TX', '77001', 'US', null, '0');
        $original = AddressResult::create(AddressStatus::PARTIAL, $address);
        $router = new AddressProviderRouter([$failed, $bad, $good, $unused]);
        $result = (new AddressGeocodeBridge($router, $quota))->enrich($address, $original);

        self::assertNotSame($original, $result);
        self::assertNull($original->geoPoint());
        self::assertSame(['latitude' => 29.76, 'longitude' => -95.36], $result->geoPoint());
        self::assertSame('configured-provider', $result->providerKey());
        self::assertSame($original->status(), $result->status());
        self::assertSame($original->address()?->toArray(), $result->address()?->toArray());
        self::assertSame($original->issues(), $result->issues());
        self::assertSame(array_keys($original->toArray()), array_keys($result->toArray()));
    }

    public function testDeniedOrRejectedDoesNotCallProvider(): void
    {
        $provider = $this->provider('configured-provider');
        $provider->expects(self::never())->method('geocode');
        $quota = $this->createMock(AddressQuotaGuardServiceInterface::class);
        $quota->expects(self::once())->method('isAllowed')->with('geocode')->willReturn(false);
        $bridge = new AddressGeocodeBridge(new AddressProviderRouter([$provider]), $quota);
        $address = new AddressData('Main', '', '', '', 'US');
        $rejected = AddressResult::create(AddressStatus::REJECTED, $address);
        self::assertSame($rejected, $bridge->enrich($address, $rejected));
        $verified = AddressResult::create(AddressStatus::VERIFIED, $address);
        self::assertSame($verified, $bridge->enrich($address, $verified));
    }

    public function testEmptyResultAndProviderKeyReset(): void
    {
        $mock = $this->provider('mock');
        $mock->expects(self::never())->method('geocode');
        $provider = $this->provider('configured-provider');
        $provider->expects(self::exactly(2))->method('geocode')->willReturnOnConsecutiveCalls(
            [['lat' => 0, 'lon' => 0]],
            [],
        );
        $router = new AddressProviderRouter([$mock, $provider]);
        self::assertNotNull($router->geocode(['street' => 'Main']));
        self::assertSame('configured-provider', $router->providerKey());
        self::assertNull($router->geocode(['street' => 'Main']));
        self::assertNull($router->providerKey());
        self::assertNull($router->geocode(['countryCode' => 'US']));
    }

    private function provider(string $name): GeocodeLocationProviderInterface
    {
        $provider = $this->createMock(GeocodeLocationProviderInterface::class);
        $provider->method('nameEntity')->willReturn($name);

        return $provider;
    }
}
