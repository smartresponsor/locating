<?php
# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);
/**
 * App Canon: single-hyphen naming, mirror interfaces, singular names only.
 * Comments in English only. Postgres = Data, MySQL = Infrastructure.
 */

namespace App\Locating\Tests\Service\Provider\Location\Runtime\Historical;
use App\Locating\Service\Provider\Location\Runtime\Resilience\FailoverMatrix;
use PHPUnit\Framework\TestCase;
final class FailoverMatrixTest extends TestCase {
    public function testCandidate(): void {
        $m = new FailoverMatrix();
        $m->set('us','p1',['p2','p3','p2']);
        $c = $m->candidate('us','p1');
        self::assertTrue($c[0]==='p1' && in_array('p2',$c,true) && in_array('p3',$c,true));
    }
}
