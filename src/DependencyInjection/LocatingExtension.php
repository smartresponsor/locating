<?php

declare(strict_types=1);

namespace App\Locating\DependencyInjection;

use App\Locating\Bundle\DependencyInjection\Configuration;
use App\Locating\Service\Provider\Location\Runtime\Geo\LocationDistanceService;
use App\Locating\ServiceInterface\Provider\Location\Runtime\Geo\LocationDistanceServiceInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;

final class LocatingExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        /** @var array{redis_dsn:string,rate_per_minute:int,nominatim_base:string,nominatim_email:string} $config */
        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->setParameter('locating.redis_dsn', $config['redis_dsn']);
        $container->setParameter('locating.rate_per_minute', $config['rate_per_minute']);
        $container->setParameter('locating.nominatim_base', $config['nominatim_base']);
        $container->setParameter('locating.nominatim_email', $config['nominatim_email']);

        $selector = $config['selector'];
        $container->register(\App\Locating\Integration\Provider\Location\Provider\LocatorConfig::class)
            ->setArguments([
                $selector['providers'], $selector['retries'], $selector['retry_base_ms'],
                $selector['cb_threshold'], $selector['cb_cooldown_sec'], $selector['min_ttl'],
                $selector['base_ttl'], $selector['max_ttl'], $selector['neg_cache_ttl'],
                $selector['cache_max'], $selector['metrics_window'],
            ]);
        $container->register(\App\Locating\Service\Provider\Location\Runtime\Geo\LocatorSelector::class)
            ->setArguments([
                new \Symfony\Component\DependencyInjection\Reference(\App\Locating\Integration\Provider\Location\Provider\LocatorConfig::class),
                '%locating.nominatim_base%', '%locating.nominatim_email%',
            ])
            ->setPublic(true);

        $container
            ->register(LocationDistanceService::class)
            ->setAutowired(true)
            ->setAutoconfigured(true);

        $container
            ->setAlias(LocationDistanceServiceInterface::class, LocationDistanceService::class)
            ->setPublic(false);
    }
}
