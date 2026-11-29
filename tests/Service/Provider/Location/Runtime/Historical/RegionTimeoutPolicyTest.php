<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Policy\Provider\Location\Runtime\Resilience\RegionTimeoutPolicy;
use PHPUnit\Framework\TestCase;
final class RegionTimeoutPolicyTest extends TestCase {
    public function testTimeout(): void {
        $p = new RegionTimeoutPolicy();
        $p->add('p','us','geocode', 800);
        $p->add('p','*','geocode', 900);
        self::assertTrue($p->timeout('p','us','geocode', 1000)===800);
        self::assertTrue($p->timeout('p','eu','geocode', 1000)===900);
        self::assertTrue($p->timeout('x','eu','reverse', 1200)===1200);
    }
}
