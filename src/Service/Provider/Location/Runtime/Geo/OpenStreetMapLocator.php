<?php

declare(strict_types=1);

namespace App\Locating\Service\Provider\Location\Runtime\Geo;

use App\Locating\Contract\Location\LocatorContract;
use App\Locating\Integration\Provider\Location\Http\NominatimClient;
use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\GeoPoint;
use App\Locating\ServiceInterface\Provider\Location\Runtime\Geo\LocatorInterface;

final class OpenStreetMapLocator implements LocatorInterface, LocatorContract
{
    public function __construct(private readonly NominatimClient $client)
    {
    }

    public function normalize(string $raw): AddressData
    {
        $list = $this->client->search($raw, 1);
        return $this->address($list[0]['address'] ?? []);
    }

    public function geocode(AddressData $a): GeoPoint
    {
        $list = $this->client->search($a->oneLine(), 1);
        $lat = $list[0]['lat'] ?? null;
        $lon = $list[0]['lon'] ?? null;
        if (!is_numeric($lat) || !is_numeric($lon)) {
            return new GeoPoint(0.0, 0.0);
        }
        $lat = (float) $lat;
        $lon = (float) $lon;
        if (!is_finite($lat) || !is_finite($lon) || abs($lat) > 90 || abs($lon) > 180) {
            throw new \UnexpectedValueException('Invalid provider coordinates');
        }
        return new GeoPoint($lat, $lon);
    }

    public function reverse(GeoPoint $p): AddressData
    {
        if (!is_finite($p->latitude) || !is_finite($p->longitude) || abs($p->latitude) > 90 || abs($p->longitude) > 180) {
            throw new \InvalidArgumentException('Coordinates out of bounds');
        }
        $result = $this->client->reverse($p->latitude, $p->longitude);
        return $this->address($result['address'] ?? []);
    }

    private function address(mixed $a): AddressData
    {
        $a = is_array($a) ? $a : [];
        $str = static fn (mixed $v): string => is_string($v) ? trim($v) : '';
        return new AddressData(
            trim($str($a['house_number'] ?? null).' '.$str($a['road'] ?? null)),
            $str($a['city'] ?? $a['town'] ?? $a['village'] ?? null),
            $str($a['state'] ?? null),
            $str($a['postcode'] ?? null),
            strtoupper($str($a['country_code'] ?? null)),
            $str($a['house_number'] ?? null),
            $str($a['unit'] ?? null),
        );
    }
}
