<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\CostAwareness;
use PHPUnit\Framework\TestCase;
final class CostAwarenessTest extends TestCase {
    public function testBudgetEffect(): void {
        $c = new CostAwareness();
        $a = $c->score(120, 0.8, 0.02, 0.0);
        $b = $c->score(120, 0.8, 0.02, 0.5);
        self::assertTrue($b > $a);
    }
}
