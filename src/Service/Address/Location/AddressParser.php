<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Service\Address\Location;

use App\Locating\Model\Location\AddressView;
use App\Locating\ModelInterface\Location\AddressInputInterface;
use App\Locating\ModelInterface\Location\AddressViewInterface;
use App\Locating\ServiceInterface\Address\Location\AddressParserInterface;

final class AddressParser implements AddressParserInterface
{
    /** @param iterable<\App\Locating\ServiceInterface\Address\Location\AddressParserCountryStrategyInterface> $strategies */
    public function __construct(private readonly iterable $strategies = [])
    {
    }

    public function parse(AddressInputInterface $input): AddressViewInterface
    {
        $data = $input->data();
        $country = $data['countryCode'] ?? null;
        $country = is_string($country) && '' !== trim($country) ? strtoupper(trim($country)) : null;
        foreach ($this->strategies as $strategy) {
            if ($strategy->supportCountryCode($country)) {
                return $strategy->parse($input);
            }
        }

        if ([] !== $data) {
            return AddressView::fromArray($data);
        }

        $raw = trim($input->raw());
        if ('' === $raw) {
            return new AddressView('', '', '', '', '');
        }

        $parts = array_map('trim', preg_split('/[,\t]/', $raw) ?: []);

        return new AddressView(
            $parts[0],
            $parts[1] ?? '',
            $parts[2] ?? '',
            $parts[3] ?? '',
            strtoupper($parts[4] ?? ''),
        );
    }
}
