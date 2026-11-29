<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\AdaptiveTimeoutCalibrator;
use PHPUnit\Framework\TestCase;
final class AdaptiveTimeoutCalibratorTest extends TestCase {
    public function testCalibrate(): void {
        $c = new AdaptiveTimeoutCalibrator(200, 1500);
        $x = $c->calibrate(600, 0.05, 400);
        self::assertTrue($x >= 400 && $x <= 1500);
        $y = $c->calibrate(1200, 0.3, $x);
        self::assertTrue($y > $x);
    }
}
