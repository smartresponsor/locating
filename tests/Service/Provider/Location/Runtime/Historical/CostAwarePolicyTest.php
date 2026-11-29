<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Policy\Provider\Location\Runtime\Routing\CostAwarePolicy;
use PHPUnit\Framework\TestCase;
final class CostAwarePolicyTest extends TestCase {
    public function testScore(): void {
        $p = new CostAwarePolicy();
        $s1 = $p->score(0.9, 0.5);
        $s2 = $p->score(0.5, 2.0);
        self::assertTrue($s1 > $s2);
    }
}
