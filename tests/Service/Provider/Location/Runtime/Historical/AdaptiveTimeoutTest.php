<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\AdaptiveTimeout;
use PHPUnit\Framework\TestCase;
final class AdaptiveTimeoutTest extends TestCase {
    public function testTimeoutIncreasesWithLatency(): void {
        $a = new AdaptiveTimeout(0.9, 50, 2000);
        foreach([50,60,80,120,150,200] as $v){ $a->observe($v); }
        $t1 = $a->timeout();
        foreach([500,600,700] as $v){ $a->observe($v); }
        $t2 = $a->timeout();
        self::assertTrue($t2 >= $t1);
    }
}
