<?php

declare(strict_types=1);

namespace App\Locating\Service\Provider\Location;

use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\GeoPoint;
use App\Locating\ServiceInterface\Provider\Location\GeocodeLocationProviderInterface;

/**
 * Explicit, ordered forward-geocoding composition. No provider is implicit.
 */
final class AddressProviderRouter
{
    /** @var list<GeocodeLocationProviderInterface> */
    private array $providers = [];

    private ?string $lastProviderKey = null;

    /** @param iterable<GeocodeLocationProviderInterface> $providers */
    public function __construct(iterable $providers)
    {
        foreach ($providers as $provider) {
            if (!$provider instanceof GeocodeLocationProviderInterface) {
                throw new \InvalidArgumentException('Invalid geocoding provider');
            }
            $this->providers[] = $provider;
        }
    }

    public function geocode(array $componentMap): ?GeoPoint
    {
        $this->lastProviderKey = null;
        $address = AddressData::fromArray($componentMap);
        $parts = $address->toComponentMap();
        unset($parts['countryCode'], $parts['unit']);
        if ([] === $parts) {
            return null;
        }

        $query = implode(', ', $parts);
        foreach ($this->providers as $provider) {
            try {
                $key = trim($provider->nameEntity());
                if ('' === $key || in_array(strtolower($key), ['mock', 'fallback', 'fixture', 'local-fixture'], true)) {
                    continue;
                }
                foreach ($provider->geocode($query, $address->countryCode) as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $lat = $row['lat'] ?? null;
                    $lon = $row['lon'] ?? null;
                    if (!is_numeric($lat) || !is_numeric($lon)) {
                        continue;
                    }
                    $lat = (float) $lat;
                    $lon = (float) $lon;
                    if (!is_finite($lat) || !is_finite($lon) || abs($lat) > 90 || abs($lon) > 180) {
                        continue;
                    }
                    $this->lastProviderKey = $key;

                    return new GeoPoint($lat, $lon);
                }
            } catch (\Exception) {
                continue;
            }
        }

        return null;
    }

    public function providerKey(): ?string
    {
        return $this->lastProviderKey;
    }
}
