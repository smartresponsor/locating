<?php

declare(strict_types=1);

namespace App\Locating\Service\Provider\Location\Runtime\Geo;

use App\Locating\Integration\Provider\Location\Cache\LruCache;
use App\Locating\Integration\Provider\Location\Decorator\AdaptiveMultiCachedLocator;
use App\Locating\Integration\Provider\Location\Decorator\CircuitBreakerLocator;
use App\Locating\Integration\Provider\Location\Decorator\HealthProbeLocator;
use App\Locating\Integration\Provider\Location\Decorator\RetryLocator;
use App\Locating\Integration\Provider\Location\Http\NominatimClient;
use App\Locating\Integration\Provider\Location\Metrics\HealthMetrics;
use App\Locating\Integration\Provider\Location\Provider\Dsn\LocatorDsn;
use App\Locating\Integration\Provider\Location\Provider\LocatorConfig;
use App\Locating\Integration\Provider\Location\Registry\LocatorPluginRegistry;
use App\Locating\Policy\Provider\Location\Cache\AdaptiveTtlPolicy;
use App\Locating\Provider\Location\Integration\FallbackProvider;
use App\Locating\Provider\Location\Integration\OpenStreetMapProvider;
use App\Locating\ServiceInterface\Provider\Location\Runtime\Geo\LocatorInterface;

final class LocatorSelector
{
    private LocatorPluginRegistry $registry;
    /** @var array<int, LruCache> */
    private array $caches = [];
    private HealthMetrics $metrics;
    private AdaptiveTtlPolicy $ttl;

    /** @var array<int, LocatorInterface> */
    private array $active = [];

    public function __construct(
        private readonly LocatorConfig $config,
        string $nominatimBase,
        ?string $nominatimEmail = null,
        ?LocatorPluginRegistry $registry = null,
    ) {
        if ($config->retries < 0 || $config->retries > 8 || $config->retryBaseMs < 1 || $config->retryBaseMs > 1000
            || min($config->cbThreshold, $config->cbCooldownSec, $config->minTtl, $config->negCacheTtl, $config->cacheMax, $config->metricsWindow) < 1
            || $config->minTtl > $config->baseTtl || $config->baseTtl > $config->maxTtl || [] === $config->providers) {
            throw new \InvalidArgumentException('Invalid locator selector configuration');
        }

        $this->registry = $registry ?? new LocatorPluginRegistry();
        if (null === $registry) {
            foreach ($config->providers as $raw) {
                $dsn = new LocatorDsn($raw);
                $priority = filter_var($dsn->get('priority', '0'), FILTER_VALIDATE_INT);
                $timeout = filter_var($dsn->get('timeout', '10'), FILTER_VALIDATE_INT);
                if (false === $priority || false === $timeout || $timeout < 1 || $timeout > 30) {
                    throw new \InvalidArgumentException('Invalid provider priority or timeout');
                }
                $this->registry->register(match ($dsn->scheme) {
                    'osm' => new OpenStreetMapProvider(new NominatimClient($dsn->get('base', $nominatimBase) ?? $nominatimBase, $dsn->get('email', $nominatimEmail), $timeout), $priority),
                    'fallback' => new FallbackProvider($priority),
                    default => throw new \InvalidArgumentException('Unsupported locator provider: '.$dsn->scheme),
                });
            }
        }
        $this->metrics = new HealthMetrics($config->metricsWindow);
        $this->ttl = new AdaptiveTtlPolicy($config->minTtl, $config->baseTtl, $config->maxTtl);
    }

    public function getActive(): LocatorInterface
    {
        $provider = $this->registry->healthiest();
        if (null === $provider) {
            throw new \RuntimeException('No healthy configured locator provider');
        }
        $id = spl_object_id($provider);
        if (!isset($this->active[$id])) {
            $locator = $provider->getLocator();
            if (!$locator instanceof LocatorInterface) {
                throw new \LogicException('Provider does not implement canonical locator interface');
            }
            $locator = new RetryLocator($locator, $this->config->retries, $this->config->retryBaseMs);
            $locator = new CircuitBreakerLocator($locator, $this->config->cbThreshold, $this->config->cbCooldownSec);
            $this->caches[$id] = new LruCache($this->config->cacheMax);
            $locator = new AdaptiveMultiCachedLocator($locator, $this->caches[$id], $this->ttl, $this->metrics, $this->config->negCacheTtl);
            $this->active[$id] = new HealthProbeLocator($locator, $this->metrics);
        }
        return $this->active[$id];
    }

    /** @return array<string, int> */
    public function cacheStats(): array
    {
        $stats = ['items' => 0, 'capacity' => 0, 'hits' => 0, 'misses' => 0];
        foreach ($this->caches as $cache) {
            foreach ($cache->stats() as $name => $value) {
                $stats[$name] += $value;
            }
        }
        return $stats;
    }

    public function metrics(): array
    {
        return $this->metrics->snapshot();
    }

    public function describeProviders(): array
    {
        return array_map(static fn ($p): array => ['name' => $p->getName(), 'priority' => $p->getPriority(), 'healthy' => $p->isHealthy()], $this->registry->all());
    }
}
