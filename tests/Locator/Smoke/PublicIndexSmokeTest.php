<?php

# Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);

namespace App\Locating\Tests\Locator\Smoke;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('smoke')]
final class PublicIndexSmokeTest extends TestCase
{
    public function testPublicIndexReturnsJsonContract(): void
    {
        $previous = getenv('APP_SECRET');
        putenv('APP_SECRET='.bin2hex(random_bytes(32)));
        try {
            $command = sprintf('%s %s', escapeshellarg(PHP_BINARY), escapeshellarg(__DIR__ . '/../../../public/index.php'));
            $output = shell_exec($command);
        } finally {
            putenv($previous === false ? 'APP_SECRET' : 'APP_SECRET='.$previous);
        }

        self::assertIsString($output);

        $payload = json_decode($output, true, 512, JSON_THROW_ON_ERROR);
        /** @var array{status:string, component:string} $payload */

        self::assertSame('ok', $payload['status']);
        self::assertSame('locator-sketch30', $payload['component']);
        self::assertSame(['status', 'component'], array_keys($payload));
    }
}
