<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\AdaptiveProviderOrder;
use PHPUnit\Framework\TestCase;
final class AdaptiveProviderOrderTest extends TestCase {
    public function testRank(): void {
        $r = new AdaptiveProviderOrder();
        $order = $r->rank(['a'=>['p95Ms'=>500,'errorRate'=>0.05,'costAvg'=>1.0],'b'=>['p95Ms'=>250,'errorRate'=>0.02,'costAvg'=>0.5]]);
        self::assertTrue($order[0]==='b');
    }
}
