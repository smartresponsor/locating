<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Policy\Provider\Location\Runtime\Resilience\HedgePolicy;
use PHPUnit\Framework\TestCase;
final class HedgePolicyTest extends TestCase {
    public function testDelay(): void {
        $h = new HedgePolicy(0.8, 10, 2000);
        $d = $h->delayMs([50,60,70,80,90,100,200,400,800]);
        self::assertTrue($d >= 10 && $d <= 2000);
    }
}
