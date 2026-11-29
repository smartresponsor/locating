<?php

declare(strict_types=1);

namespace App\Locating\Service\Address\Location;

use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\AddressResult;
use App\Locating\Model\Location\AddressStatus;
use App\Locating\Service\Provider\Location\AddressProviderRouter;
use App\Locating\ServiceInterface\Address\Location\AddressQuotaGuardServiceInterface;

/**
 * Opt-in enrichment. The default address pipeline performs no external lookup.
 */
final class AddressGeocodeBridge
{
    public function __construct(
        private readonly AddressProviderRouter $router,
        private readonly AddressQuotaGuardServiceInterface $quotaGuard,
    ) {
    }

    public function enrich(AddressData $address, AddressResult $result): AddressResult
    {
        if (AddressStatus::REJECTED->value === $result->status()
            || null === $result->address()
            || null !== $result->geoPoint()
            || !$this->quotaGuard->isAllowed(AddressQuotaGuard::OPERATION_GEOCODE)) {
            return $result;
        }

        $point = $this->router->geocode($address->toComponentMap());
        $providerKey = $this->router->providerKey();

        return null !== $point && null !== $providerKey
            ? $result->withGeocode($point, $providerKey)
            : $result;
    }
}
