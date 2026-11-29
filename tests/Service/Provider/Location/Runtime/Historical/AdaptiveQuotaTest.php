<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\AdaptiveQuota;
use PHPUnit\Framework\TestCase;
final class AdaptiveQuotaTest extends TestCase {
    public function testTightenAndLoosen(): void {
        $q = new AdaptiveQuota();
        $tight = $q->compute('t', 900, 90.0, 1000, 100.0, 0.10);
        self::assertTrue($tight['req_limit'] < 1000 && $tight['cost_limit'] < 100.0);
        $loose = $q->compute('t', 100, 10.0, 1000, 100.0, 0.005);
        self::assertTrue($loose['req_limit'] >= 1000 && $loose['cost_limit'] >= 100.0);
    }
}
