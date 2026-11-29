<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use PHPUnit\Framework\TestCase;

final class LocationGovernanceConfigTest extends TestCase
{
    public function testGovernanceRouteAndServiceAliasExist(): void
    {
        $routes = (string) file_get_contents(__DIR__.'/../../config/routes/location_governance.yaml');
        $services = (string) file_get_contents(__DIR__.'/../../config/services.php');

        self::assertStringContainsString('/location/governance', $routes);
        $bindings = (string) file_get_contents(__DIR__.'/../../config/routes/locator_reverse.php');
        self::assertStringContainsString('GovernanceController::class', $bindings);
        self::assertStringContainsString('LocationProviderGovernanceReportServiceInterface::class', $services);
        self::assertStringContainsString('LocationProviderGovernanceReportService::class', $services);
    }
}
