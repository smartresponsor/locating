<?php

declare(strict_types=1);

namespace App\Locating\Command\Geo;

use App\Locating\Model\Location\AddressData;
use App\Locating\Service\Provider\Location\Runtime\Geo\LocatorSelector;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'location:geocode', description: 'Geocode a structured address using the configured selector.', aliases: ['locator:geocode'])]
final class LocationGeocodeCommand extends Command
{
    public function __construct(private readonly LocatorSelector $selector)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        foreach (['street', 'city', 'region', 'postalCode', 'countryCode'] as $name) {
            $this->addArgument($name, InputArgument::OPTIONAL, '', '');
        }
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $address = AddressData::fromArray($input->getArguments());
        if ('' === trim($address->street) && '' === trim($address->city) && '' === trim($address->postalCode)) {
            throw new \InvalidArgumentException('Provide an address to geocode.');
        }
        $point = $this->selector->getActive()->geocode($address);
        $output->writeln(json_encode($point->toArray(), JSON_THROW_ON_ERROR));
        return $point->isZero() ? Command::FAILURE : Command::SUCCESS;
    }
}
