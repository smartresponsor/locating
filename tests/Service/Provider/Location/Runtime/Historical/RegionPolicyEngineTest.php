<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Routing\RegionPolicyEngine;
use PHPUnit\Framework\TestCase;
final class RegionPolicyEngineTest extends TestCase {
    public function testDecide(): void {
        $e = new RegionPolicyEngine();
        $e->set(['when'=>['country'=>'US'], 'region'=>'us']);
        $e->set(['when'=>['country'=>'EU'], 'region'=>'eu']);
        $r = $e->decide(['country'=>'US','lat'=>37.4,'lon'=>-122.0]);
        self::assertTrue($r==='us');
    }
}
