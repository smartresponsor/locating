<?php

declare(strict_types=1);

namespace App\Locating\Tests\Service\Address\Location;

use App\Locating\Factory\Address\Location\LocationResultFactory;
use App\Locating\Factory\Http\Location\LocationViewFactory;
use App\Locating\Model\AddressView as HostAddressView;
use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\AddressInput;
use App\Locating\Model\Location\AddressSuggestion;
use App\Locating\Model\Location\AddressView;
use App\Locating\Model\Location\AddressReverseResult;
use App\Locating\Normalizer\Address\Location\AddressNormalizer;
use App\Locating\Normalizer\Provider\Location\AddressReverseResultNormalizer;
use App\Locating\Service\Address\Location\AddressParser;
use App\Locating\Service\Provider\Location\AddressSuggestionRanker;
use PHPUnit\Framework\TestCase;

final class AddressSemanticReconciliationTest extends TestCase
{
    public function testStructuredComponentsSurviveParsingNormalizationAndProjection(): void
    {
        $data = ['street' => 'Main', 'city' => 'Houston', 'region' => 'TX', 'postalCode' => '77001', 'countryCode' => 'US', 'house' => '12', 'unit' => '0'];
        $parsed = (new AddressParser())->parse(new AddressInput('ignored', $data));
        self::assertSame($data, (new AddressNormalizer())->normalize($parsed)->toArray());
        self::assertSame($data, HostAddressView::fromArray($data)->toArray());
        $suggestion = new AddressSuggestion('Main', AddressData::fromArray($data), 'fixture');
        self::assertSame($data, (new LocationViewFactory())->createSuggestionView($suggestion)->toArray()['address']);
        $reverse = new AddressReverseResult('verified', AddressView::fromArray($data), [], null, 'fixture');
        self::assertSame($data, (new AddressReverseResultNormalizer())->normalize($reverse, 1.0, 2.0)->address()?->toArray());
    }

    public function testRankMetadataSurvivesProviderAndHttpProjection(): void
    {
        $address = AddressView::fromArray(['street' => 'Main', 'countryCode' => 'US']);
        $input = (new LocationResultFactory())->createSuggestionResultFromArray(['label' => 'Main', 'address' => $address->toArray(), 'providerKey' => 'fixture']);
        self::assertArrayNotHasKey('score', $input->toArray());
        $ranked = (new AddressSuggestionRanker())->rank('Main', 'US', [$input])[0];
        $payload = $ranked->toArray();
        self::assertEqualsWithDelta(1.196, $payload['score'], 0.000001);
        self::assertEqualsWithDelta($payload['score'], array_sum($payload['rankReason']), 0.000001);
        $rebuilt = (new LocationResultFactory())->createSuggestionResultFromArray($payload);
        self::assertSame($payload, (new LocationViewFactory())->createSuggestionView($rebuilt)->toArray());
        self::assertArrayNotHasKey('score', $input->toArray());
    }
}
