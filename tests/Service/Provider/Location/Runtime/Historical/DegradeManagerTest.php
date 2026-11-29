<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\DegradeManager;
use PHPUnit\Framework\TestCase;
final class DegradeManagerTest extends TestCase {
    public function testDecide(): void {
        $d = new DegradeManager();
        self::assertTrue($d->decide('geocode', 0.9, 0.01, true)==='none');
        self::assertTrue($d->decide('geocode', 0.5, 0.2, true)==='cache-stale');
        self::assertTrue($d->decide('reverse', 0.4, 0.05, false)==='reduced-precision');
    }
}
