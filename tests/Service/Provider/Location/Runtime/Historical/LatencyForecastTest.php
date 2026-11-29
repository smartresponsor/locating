<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\LatencyForecast;
use PHPUnit\Framework\TestCase;
final class LatencyForecastTest extends TestCase {
    public function testForecast(): void
    {
        $f = new LatencyForecast(8);
        self::assertSame(0.0, $f->predict(0.95));
        $f->update(200);
        $f->update(300);
        self::assertSame(200.0, $f->predict(0.5));
        self::assertSame(300.0, $f->predict(1.0));
        foreach (range(400, 1100, 100) as $latency) {
            $f->update($latency);
        }
        self::assertSame(400.0, $f->predict(0.0));
        self::assertSame(1100.0, $f->predict(1.0));
    }
}
