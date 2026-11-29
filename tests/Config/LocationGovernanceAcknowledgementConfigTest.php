<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use PHPUnit\Framework\TestCase;

final class LocationGovernanceAcknowledgementConfigTest extends TestCase
{
    public function testGovernanceAcknowledgementRouteExists(): void
    {
        $contents = file_get_contents(__DIR__.'/../../config/routes/location_governance_acknowledgements.yaml');
        self::assertIsString($contents);
        self::assertStringContainsString('/location/governance/acknowledgements', $contents);
        $bindings = (string) file_get_contents(__DIR__.'/../../config/routes/locator_reverse.php');
        self::assertStringContainsString('GovernanceAcknowledgementController::class', $bindings);
    }
}
