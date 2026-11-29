<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use PHPUnit\Framework\TestCase;

final class LocationGovernanceRecommendationConfigTest extends TestCase
{
    public function testGovernanceRecommendationRouteTargetsAppService(): void
    {
        $route = file_get_contents(__DIR__.'/../../config/routes/location_governance_recommendations.yaml');

        self::assertIsString($route);
        self::assertStringContainsString('/location/governance/recommendations', $route);
        $bindings = (string) file_get_contents(__DIR__.'/../../config/routes/locator_reverse.php');
        self::assertStringContainsString('GovernanceRecommendationController::class', $bindings);
    }
}
