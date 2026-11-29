<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Factory\Address\Location;

use App\Locating\FactoryInterface\Address\Location\LocationResultFactoryInterface;
use App\Locating\Model\Location\AddressReverseResult;
use App\Locating\Model\Location\AddressSuggestionResult;
use App\Locating\Model\Location\AddressView;
use App\Locating\ModelInterface\Location\AddressReverseResultInterface;
use App\Locating\ModelInterface\Location\AddressSuggestionResultInterface;

final class LocationResultFactory implements LocationResultFactoryInterface
{
    public function createSuggestionResultFromArray(array $suggestion): AddressSuggestionResultInterface
    {
        return new AddressSuggestionResult(
            (string) $suggestion['label'],
            AddressView::fromArray($suggestion['address']),
            (string) $suggestion['providerKey'],
            is_numeric($suggestion['score'] ?? null) && is_finite((float) $suggestion['score']) ? (float) $suggestion['score'] : null,
            array_filter(is_array($suggestion['rankReason'] ?? null) ? $suggestion['rankReason'] : [], static fn (mixed $value): bool => (is_int($value) || is_float($value)) && is_finite((float) $value)),
        );
    }

    public function createReverseResultFromArray(array $result): AddressReverseResultInterface
    {
        return new AddressReverseResult(
            (string) $result['status'],
            is_array($result['address'] ?? null) ? AddressView::fromArray($result['address']) : null,
            $result['issues'],
            is_array($result['geoPoint'] ?? null) ? $result['geoPoint'] : null,
            isset($result['providerKey']) ? (string) $result['providerKey'] : null,
        );
    }
}
