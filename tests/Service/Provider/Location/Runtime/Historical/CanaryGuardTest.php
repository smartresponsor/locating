<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Experiment\CanaryGuard;
use PHPUnit\Framework\TestCase;
final class CanaryGuardTest extends TestCase {
    public function testDecide(): void {
        $g = new CanaryGuard(0.02, 800, 1.2);
        self::assertTrue($g->decide(0.03, 700, 1.0)==='pause');
        self::assertTrue($g->decide(0.03, 900, 1.3)==='rollback');
        self::assertTrue($g->decide(0.005, 600, 0.9)==='continue');
    }
}
