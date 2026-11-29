<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use App\Locating\Contract\Location\LocatorContract;
use App\Locating\Contract\Location\LocatorProviderContract;
use App\Locating\Integration\Provider\Location\Provider\LocatorConfig;
use App\Locating\Integration\Provider\Location\Registry\LocatorPluginRegistry;
use App\Locating\Kernel;
use App\Locating\Model\Location\AddressData;
use App\Locating\Model\Location\GeoPoint;
use App\Locating\Service\Provider\Location\Runtime\Geo\LocatorSelector;
use App\Locating\ServiceInterface\Provider\Location\Runtime\Geo\LocatorInterface;
use PHPUnit\Framework\TestCase;

final class LocationSelectorRuntimeTest extends TestCase
{
    public function testContainerSelectorAndHistoricalDsnDefaults(): void
    {
        $previous = getenv('APP_SECRET');
        putenv('APP_SECRET='.bin2hex(random_bytes(32)));
        $kernel = new Kernel('test', true);
        try {
            $kernel->boot();
            self::assertInstanceOf(LocatorSelector::class, $kernel->getContainer()->get(LocatorSelector::class));
            $selector = new LocatorSelector(new LocatorConfig(providers: ['fallback://?priority=5']), 'http://127.0.0.1:1');
            self::assertSame([['name' => 'fallback', 'priority' => 5, 'healthy' => true]], $selector->describeProviders());
            self::assertSame('Main', $selector->getActive()->normalize('Main,Houston')->street);
        } finally {
            $kernel->shutdown();
            putenv($previous === false ? 'APP_SECRET' : 'APP_SECRET='.$previous);
        }
    }

    public function testPriorityAndCacheIsolationAndStateRetention(): void
    {
        $high = new SelectorFixtureProvider(100, 'high');
        $low = new SelectorFixtureProvider(0, 'low');
        $registry = new LocatorPluginRegistry();
        $registry->register($low);
        $registry->register($high);
        $selector = new LocatorSelector(new LocatorConfig(retries: 0, cacheMax: 4, metricsWindow: 2), 'http://127.0.0.1:1', null, $registry);
        $first = $selector->getActive();
        self::assertSame('high', $first->normalize('q')->street);
        self::assertSame($first, $selector->getActive());
        self::assertSame('high', $selector->getActive()->normalize('q')->street);
        self::assertSame(1, $high->calls);
        $high->healthy = false;
        self::assertSame('low', $selector->getActive()->normalize('q')->street);
        self::assertSame(1, $low->calls);
        $high->healthy = true;
        self::assertSame('high', $selector->getActive()->normalize('q')->street);
        self::assertSame(2, $selector->cacheStats()['hits']);
        self::assertSame(4, $selector->metrics()['ok']);
    }

    public function testRealOsmClientAndRestoredCommandsOnLoopback(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        $root = dirname(__DIR__, 2);
        $log = tempnam(sys_get_temp_dir(), 'locating-osm-');
        $process = proc_open(
            [PHP_BINARY, '-S', $address, '-t', $root.'/public', $root.'/tests/Locator/Fixture/nominatim-router.php'],
            [0 => ['pipe', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']],
            $pipes, $root, array_merge(getenv(), ['LOCATING_TEST_FIXTURE' => '1']),
        );
        self::assertIsResource($process);
        fclose($pipes[0]);
        try {
            $base = 'http://'.$address;
            $ready = false;
            for ($i = 0; $i < 60; ++$i) {
                if ('{}' === @file_get_contents($base.'/')) {
                    $ready = true;
                    break;
                }
                usleep(50000);
            }
            self::assertTrue($ready);
            $selector = new LocatorSelector(new LocatorConfig(retries: 0), $base);
            $locator = $selector->getActive();
            self::assertSame('12', $locator->normalize('Main')->house);
            self::assertSame('0', $locator->reverse(new GeoPoint(1.0, 2.0))->unit);
            $geocode = new \Symfony\Component\Console\Tester\CommandTester(new \App\Locating\Command\Geo\LocationGeocodeCommand($selector));
            self::assertSame(0, $geocode->execute(['street' => 'Main', 'city' => 'Houston']));
            self::assertEquals(['lat' => 29.76, 'lon' => -95.36], json_decode($geocode->getDisplay(), true, 512, JSON_THROW_ON_ERROR));
            $health = new \Symfony\Component\Console\Tester\CommandTester(new \App\Locating\Command\Geo\LocationHealthCommand($selector));
            self::assertSame(0, $health->execute([]));
            self::assertTrue(json_decode($health->getDisplay(), true, 512, JSON_THROW_ON_ERROR)['providers'][0]['healthy']);
            $selfTest = new \Symfony\Component\Console\Tester\CommandTester(new \App\Locating\Command\Geo\LocationSelfTestCommand($selector));
            self::assertSame(0, $selfTest->execute([]));
            self::assertCount(4, json_decode($selfTest->getDisplay(), true, 512, JSON_THROW_ON_ERROR)['results']);
            $fallback = new LocatorSelector(new LocatorConfig(providers: ['fallback://?priority=0']), $base);
            $negative = new \Symfony\Component\Console\Tester\CommandTester(new \App\Locating\Command\Geo\LocationGeocodeCommand($fallback));
            self::assertSame(1, $negative->execute(['street' => 'Main']));
        } finally {
            proc_terminate($process);
            proc_close($process);
            unlink($log);
        }
    }

    public function testRetryBreakerAndNegativeCache(): void
    {
        $provider = new SelectorFixtureProvider(1, 'fixture');
        $registry = new LocatorPluginRegistry();
        $registry->register($provider);
        $selector = new LocatorSelector(new LocatorConfig(retries: 1, retryBaseMs: 1, cbThreshold: 1, cbCooldownSec: 60, negCacheTtl: 5), 'http://127.0.0.1:1', null, $registry);
        $provider->failures = 1;
        self::assertSame('fixture', $selector->getActive()->normalize('retry')->street);
        self::assertSame(2, $provider->calls);
        self::assertSame('', $selector->getActive()->normalize('empty')->street);
        self::assertSame('', $selector->getActive()->normalize('empty')->street);
        self::assertSame(3, $provider->calls);
        $provider->failures = 10;
        foreach (['fail', 'blocked'] as $query) {
            try {
                $selector->getActive()->normalize($query);
                self::fail('Expected provider or circuit failure');
            } catch (\RuntimeException $e) {
                self::assertSame($query === 'fail' ? 'fixture-failure' : 'circuit-open', $e->getMessage());
            }
        }
        self::assertSame(5, $provider->calls);
        self::assertSame(2, $selector->metrics()['fail']);
    }
}

final class SelectorFixtureProvider implements LocatorProviderContract, LocatorContract, LocatorInterface
{
    public bool $healthy = true;
    public int $calls = 0;
    public int $failures = 0;

    public function __construct(private int $priority, private string $name)
    {
    }

    public function getName(): string { return $this->name; }
    public function getPriority(): int { return $this->priority; }
    public function isHealthy(): bool { return $this->healthy; }
    public function getLocator(): LocatorContract { return $this; }

    public function normalize(string $raw): AddressData
    {
        ++$this->calls;
        if ($this->failures > 0) {
            --$this->failures;
            throw new \RuntimeException('fixture-failure');
        }
        return new AddressData($raw === 'empty' ? '' : $this->name, '', '', '', '');
    }
    public function geocode(AddressData $a): GeoPoint { return new GeoPoint(1.0, 2.0); }
    public function reverse(GeoPoint $p): AddressData { return $this->normalize('reverse'); }
}
