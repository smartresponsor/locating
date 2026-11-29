<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use App\Locating\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

final class LocationConsoleRuntimeTest extends TestCase
{
    public function testRegisteredCanonicalAndCompatibilityCommands(): void
    {
        $previousSecret = getenv('APP_SECRET');
        putenv('APP_SECRET='.bin2hex(random_bytes(32)));
        $kernel = new Kernel('test', true);
        try {
            $application = new Application($kernel);
            $application->setAutoExit(false);
            foreach (['location:normalize', 'locator:normalize'] as $name) {
                $tester = new CommandTester($application->find($name));
                self::assertSame(0, $tester->execute(['raw' => 'Main,Houston,TX,77001,US']));
                $result = json_decode($tester->getDisplay(), true, 512, JSON_THROW_ON_ERROR);
                self::assertSame('Houston', $result['address']['city']);
                self::assertSame('US', $result['address']['countryCode']);
            }
            foreach (['location:reverse', 'locator:reverse'] as $name) {
                $tester = new CommandTester($application->find($name));
                try {
                    $tester->execute(['lat' => '91', 'lon' => '1']);
                    self::fail('Out-of-range input reached provider dispatch.');
                } catch (\InvalidArgumentException $exception) {
                    self::assertStringContainsString('out of bounds', $exception->getMessage());
                }
            }
        } finally {
            $kernel->shutdown();
            putenv($previousSecret === false ? 'APP_SECRET' : 'APP_SECRET='.$previousSecret);
        }
    }
}
