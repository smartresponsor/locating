<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Policy\Provider\Location\Runtime\Experiment\BanditPolicy;
use PHPUnit\Framework\TestCase;
final class BanditPolicyTest extends TestCase {
    public function testUpdateAndSelect(): void {
        $b = new BanditPolicy(0.0);
        $b->update('p1', 0.3);
        $b->update('p2', 0.7);
        $sel = $b->select(['p1'=>1,'p2'=>1]);
        self::assertTrue($sel === 'p2');
    }
}
