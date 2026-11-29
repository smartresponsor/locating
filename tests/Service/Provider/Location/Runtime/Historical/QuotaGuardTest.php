<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\QuotaGuard;
use PHPUnit\Framework\TestCase;
final class QuotaGuardTest extends TestCase {
    public function testCharge(): void {
        $q = new QuotaGuard();
        $q->setLimit('t1', 2, 1.0);
        self::assertTrue($q->charge('t1', 0.4) === true);
        self::assertTrue($q->charge('t1', 0.5) === true);
        self::assertTrue($q->charge('t1', 0.2) === false); // cost cap
    }
}
