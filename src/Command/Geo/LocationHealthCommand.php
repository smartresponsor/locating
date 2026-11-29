<?php

declare(strict_types=1);

namespace App\Locating\Command\Geo;

use App\Locating\Service\Provider\Location\Runtime\Geo\LocatorSelector;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'location:health', description: 'Probe configured locator providers.', aliases: ['locator:health'])]
final class LocationHealthCommand extends Command
{
    public function __construct(private readonly LocatorSelector $selector)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $providers = $this->selector->describeProviders();
        $output->writeln(json_encode(['providers' => $providers], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        return array_filter($providers, static fn (array $p): bool => $p['healthy'] && 'fallback' !== $p['name']) ? Command::SUCCESS : Command::FAILURE;
    }
}
