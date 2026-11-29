<?php

declare(strict_types=1);

namespace App\Locating\Command\Geo;

use App\Locating\Model\Location\GeoPoint;
use App\Locating\Service\Provider\Location\Runtime\Geo\LocatorSelector;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'location:self-test', description: 'Run configured providers against historical address samples.', aliases: ['locator:self-test'])]
final class LocationSelfTestCommand extends Command
{
    public function __construct(private readonly LocatorSelector $selector)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $fixture = dirname(__DIR__, 3).'/tests/fixtures/selftest.json';
        $data = json_decode((string) file_get_contents($fixture), true, 512, JSON_THROW_ON_ERROR);
        $locator = $this->selector->getActive();
        $results = [];
        $success = true;
        foreach ($data['normalize'] as $raw) {
            $normalized = $locator->normalize($raw);
            $results[] = ['raw' => $raw, 'norm' => $normalized->toArray()];
            $success = $success && '' !== trim($normalized->street);
        }
        foreach ($data['reverse'] as $pair) {
            $address = $locator->reverse(new GeoPoint((float) $pair['lat'], (float) $pair['lon']));
            $results[] = ['pt' => $pair, 'rev' => $address->toArray()];
            $success = $success && ('' !== trim($address->street) || '' !== trim($address->city));
        }
        $output->writeln(json_encode(['results' => $results], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        return $success ? Command::SUCCESS : Command::FAILURE;
    }
}
