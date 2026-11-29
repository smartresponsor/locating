<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\TimeoutCalibrator;
use PHPUnit\Framework\TestCase;
final class TimeoutCalibratorTest extends TestCase {
    public function testCalibrate(): void {
        $c = new TimeoutCalibrator(200, 3000);
        self::assertTrue($c->calibrate(800, 1200, 0.01) >= 900);
        self::assertTrue($c->calibrate(800, 500, 0.0) <= 800);
    }
}
