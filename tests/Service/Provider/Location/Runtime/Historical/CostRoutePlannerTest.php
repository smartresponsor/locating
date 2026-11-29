<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\CostRoutePlanner;
use PHPUnit\Framework\TestCase;
final class CostRoutePlannerTest extends TestCase {
    public function testOrder(): void {
        $p = new CostRoutePlanner();
        $rank = $p->order(['a','b'], ['a'=>1.0,'b'=>0.4], ['a'=>['latencyMs'=>500,'errorRate'=>0.05],'b'=>['latencyMs'=>250,'errorRate'=>0.02]]);
        self::assertTrue($rank[0]==='b');
    }
}
