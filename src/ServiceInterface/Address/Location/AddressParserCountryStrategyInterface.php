<?php

declare(strict_types=1);

namespace App\Locating\ServiceInterface\Address\Location;

use App\Locating\ModelInterface\Location\AddressInputInterface;
use App\Locating\ModelInterface\Location\AddressViewInterface;

interface AddressParserCountryStrategyInterface
{
    public function supportCountryCode(?string $countryCode): bool;

    public function parse(AddressInputInterface $input): AddressViewInterface;
}
