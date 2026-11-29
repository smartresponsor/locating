<?php

declare(strict_types=1);

namespace App\Locating\Provider\Location\Integration;

use App\Locating\Contract\Location\LocatorContract;
use App\Locating\Contract\Location\LocatorProviderContract;
use App\Locating\Integration\Provider\Location\Http\NominatimClient;
use App\Locating\Service\Provider\Location\Runtime\Geo\OpenStreetMapLocator;

final class OpenStreetMapProvider implements LocatorProviderContract
{
    public function __construct(private readonly NominatimClient $client, private readonly int $priority)
    {
    }

    public function getName(): string
    {
        return 'osm';
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function isHealthy(): bool
    {
        try {
            return $this->client->ping();
        } catch (\Throwable) {
            return false;
        }
    }

    public function getLocator(): LocatorContract
    {
        return new OpenStreetMapLocator($this->client);
    }
}
