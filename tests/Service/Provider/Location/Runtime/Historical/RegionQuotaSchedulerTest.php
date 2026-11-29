<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\RegionQuotaScheduler;
use PHPUnit\Framework\TestCase;
final class RegionQuotaSchedulerTest extends TestCase {
    public function testSplitConsumeAndReset(): void
    {
        $s = new RegionQuotaScheduler();
        $allocation = $s->split(10, ['us' => 2, 'eu' => 1]);
        self::assertSame(['us' => 7, 'eu' => 3], $allocation);
        for ($i = 0; $i < 7; ++$i) {
            self::assertTrue($s->consume('us'));
        }
        self::assertFalse($s->consume('us'));
        self::assertTrue($s->consume('eu'));
        self::assertFalse($s->consume('unknown'));
        $s->reset();
        self::assertFalse($s->consume('eu'));
        self::assertSame([], $s->split(10, ['us' => 0]));
    }
}
