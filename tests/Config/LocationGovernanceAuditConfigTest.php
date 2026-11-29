<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use PHPUnit\Framework\TestCase;

final class LocationGovernanceAuditConfigTest extends TestCase
{
    public function testGovernanceAuditRouteExists(): void
    {
        $contents = file_get_contents(__DIR__.'/../../config/routes/location_governance_audit.yaml');
        self::assertIsString($contents);
        self::assertStringContainsString('/location/governance/audit', $contents);
        $bindings = (string) file_get_contents(__DIR__.'/../../config/routes/locator_reverse.php');
        self::assertStringContainsString('GovernanceAuditController::class', $bindings);
    }
}
