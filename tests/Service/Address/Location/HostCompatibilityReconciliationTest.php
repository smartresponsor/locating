<?php

declare(strict_types=1);

namespace App\Locating\Tests\Service\Address\Location;

use App\Locating\Model\AddressInput;
use App\Locating\Model\Location\AddressView;
use App\Locating\ModelInterface\Location\AddressInputInterface;
use App\Locating\ModelInterface\Location\AddressViewInterface;
use App\Locating\Recorder\InMemoryMetricRecorder;
use App\Locating\Service\Address\Location\AddressParser;
use App\Locating\Service\AddressPipeline;
use App\Locating\Service\Http\Location\LocationAddressReverseHttpService;
use App\Locating\Service\Http\Location\LocationAddressSuggestHttpService;
use App\Locating\ServiceInterface\Address\Location\AddressParserCountryStrategyInterface;
use App\Locating\ServiceInterface\Http\Location\LocationAddressReverseServiceInterface;
use App\Locating\ServiceInterface\Http\Location\LocationAddressSuggestServiceInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class HostCompatibilityReconciliationTest extends TestCase
{
    public function testHostPipelineUsesCanonicalCountryStrategy(): void
    {
        $strategy = new class implements AddressParserCountryStrategyInterface {
            public function supportCountryCode(?string $countryCode): bool
            {
                return 'US' === $countryCode;
            }

            public function parse(AddressInputInterface $input): AddressViewInterface
            {
                return new AddressView('Main', 'Houston', 'TX', '77001', 'US', '12', '0');
            }
        };
        $result = (new AddressPipeline(new AddressParser([$strategy])))->process(new AddressInput('ignored', ['countryCode' => 'us']));
        self::assertSame('verified', $result->status());
        self::assertSame('12', $result->address()?->toArray()['house']);
        self::assertSame('0', $result->address()?->toArray()['unit']);
        self::assertSame('CA', (new AddressPipeline())->process(new AddressInput("Main\tToronto\tON\tM5H\tca"))->address()?->countryCode());
    }

    public function testCompatibilityReverseRejectsNonnumericBeforeProvider(): void
    {
        $service = $this->createMock(LocationAddressReverseServiceInterface::class);
        $service->expects(self::never())->method('reverse');
        $response = (new LocationAddressReverseHttpService($service))(new Request(['lat' => 'invalid', 'lon' => '1']));
        self::assertSame(400, $response->getStatusCode());
    }

    public function testCompatibilitySuggestUsesDefaultForInvalidLimit(): void
    {
        $service = $this->createMock(LocationAddressSuggestServiceInterface::class);
        $service->expects(self::once())->method('suggest')->with('Main', 'US', 5)->willReturn([]);
        $response = (new LocationAddressSuggestHttpService($service))(new Request(['query' => 'Main', 'country' => 'US', 'limit' => '12bad']));
        self::assertSame(200, $response->getStatusCode());
    }

    public function testMixedMetricCountUsesLargerSampleCount(): void
    {
        $recorder = new InMemoryMetricRecorder();
        $recorder->recordLatency('reverse', 10.0);
        $recorder->recordLatency('reverse', 30.0);
        $recorder->incrementCounter('reverse', 'error');
        $recorder->incrementCounter('suggest', 'ok');
        $snapshot = $recorder->snapshot();
        self::assertSame(2, $snapshot['reverse']['count']);
        self::assertEqualsWithDelta(20.0, $snapshot['reverse']['avgMs'], 0.001);
        self::assertEqualsWithDelta(0.5, $snapshot['reverse']['errorRate'], 0.001);
        self::assertSame(1, $snapshot['suggest']['count']);
    }
}
