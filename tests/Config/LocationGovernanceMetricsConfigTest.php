<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use PHPUnit\Framework\TestCase;

final class LocationGovernanceMetricsConfigTest extends TestCase
{
    public function testGovernanceMetricsRouteAndServiceAliasExist(): void
    {
        $routes = (string) file_get_contents(__DIR__.'/../../config/routes/location_governance_metrics.yaml');
        $services = (string) file_get_contents(__DIR__.'/../../config/services.php');

        self::assertStringContainsString('/location/governance/metrics', $routes);
        $bindings = (string) file_get_contents(__DIR__.'/../../config/routes/locator_reverse.php');
        self::assertStringContainsString('GovernanceMetricsController::class', $bindings);
        self::assertStringContainsString('LocationProviderGovernanceMetricsExportServiceInterface::class', $services);
        self::assertStringContainsString('LocationProviderGovernanceMetricsExportService::class', $services);
    }
}
