<?php

declare(strict_types=1);

namespace App\Locating\Tests\Infrastructure\Batch\Location;

use App\Locating\Service\Batch\Location\AddressBatchResultBackend;
use PHPUnit\Framework\TestCase;

final class AddressBatchResultBackendTest extends TestCase
{
    public function testCreateBuildsRecordArray(): void
    {
        $backend = new AddressBatchResultBackend();

        $record = $backend->create('verified', ['street' => '1 Main'], [
            ['field' => 'street', 'code' => 'normalized', 'message' => 'ok'],
        ]);

        self::assertSame('verified', $record->toArray()['status']);
        self::assertSame('rejected', $backend->create('accepted', null, [])->toArray()['status']);
    }
}
