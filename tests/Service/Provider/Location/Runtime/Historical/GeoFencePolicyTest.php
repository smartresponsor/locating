<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Policy\Provider\Location\Runtime\Geo\GeoFencePolicy;
use PHPUnit\Framework\TestCase;
final class GeoFencePolicyTest extends TestCase {
    public function testDecideAllow(): void {
        $p = new GeoFencePolicy();
        $p->add('houston','us', 29.5, -95.8, 30.2, -95.0);
        self::assertTrue($p->decide(29.76, -95.37, 'eu') === 'us');
        self::assertTrue($p->allow(29.76, -95.37, 'us') === true);
        self::assertTrue($p->allow(51.5, -0.1, 'us') === false);
    }
}
