<?php

declare(strict_types=1);

namespace App\Locating\Tests\Locator\Integration;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

#[Group('smoke')]
final class SmokeTest extends TestCase
{
    public function testRealSymfonyEntryPointOverLoopbackHttp(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        self::assertIsString($address);
        $root = dirname(__DIR__, 3);
        $log = tempnam(sys_get_temp_dir(), 'locating-http-');
        self::assertIsString($log);
        $process = proc_open(
            [PHP_BINARY, '-S', $address, '-t', $root.'/public', $root.'/public/index.php'],
            [0 => ['pipe', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']],
            $pipes,
            $root,
            array_merge(getenv(), [
                'APP_ENV' => 'test',
                'APP_DEBUG' => '0',
                'APP_SECRET' => bin2hex(random_bytes(32)),
                'API_KEY' => '',
                'LOCATOR_REDIS_DSN' => 'redis://127.0.0.1:1',
                'NOMINATIM_BASE_URL' => 'http://127.0.0.1:1',
            ]),
        );
        self::assertIsResource($process);
        fclose($pipes[0]);

        try {
            $base = 'http://'.$address;
            $context = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 2, 'follow_location' => 0]]);
            $ready = false;
            for ($attempt = 0; $attempt < 60; ++$attempt) {
                $body = @file_get_contents($base.'/', false, $context);
                if (is_string($body) && str_contains($body, '"component":"locator-sketch30"')) {
                    $ready = true;
                    break;
                }
                usleep(50000);
            }
            self::assertTrue($ready, 'Local Symfony server not ready.');
            foreach ([
                ['/', 200, ['status' => 'ok', 'component' => 'locator-sketch30']],
                ['/locator/address/suggest', 200, ['items' => []]],
                ['/location/address/reverse?lat=invalid&lon=1', 400, ['error' => 'lat/lon must be numeric']],
                ['/locator/address/reverse?lat=91&lon=1', 400, ['error' => 'lat/lon are out of bounds']],
                ['/location/governance', 401, ['error' => 'unauthorized']],
            ] as [$path, $status, $payload]) {
                $body = file_get_contents($base.$path, false, $context);
                self::assertIsString($body);
                self::assertMatchesRegularExpression('/^HTTP\/1\.[01] '.$status.' /', $http_response_header[0]);
                self::assertSame($payload, json_decode($body, true, 512, JSON_THROW_ON_ERROR), $path);
            }
            $body = file_get_contents($base.'/missing-route', false, $context);
            self::assertIsString($body);
            self::assertMatchesRegularExpression('/^HTTP\/1\.[01] 404 /', $http_response_header[0]);
        } finally {
            proc_terminate($process);
            proc_close($process);
            unlink($log);
        }
    }

    public function testGoldenFixtureRunnerAgainstExplicitTestHarness(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        self::assertIsString($address);
        $root = dirname(__DIR__, 3);
        $log = tempnam(sys_get_temp_dir(), 'locating-fixture-');
        self::assertIsString($log);
        $env = array_merge(getenv(), [
            'LOCATING_TEST_FIXTURE' => '1',
            'LOCATOR_BASE_URL' => 'http://'.$address,
            'LOCATOR_TENANT' => 'smoke',
        ]);
        $server = proc_open(
            [PHP_BINARY, '-S', $address, '-t', $root.'/public', $root.'/tests/Locator/Fixture/http-router.php'],
            [0 => ['pipe', 'r'], 1 => ['file', $log, 'a'], 2 => ['file', $log, 'a']],
            $pipes, $root, $env,
        );
        self::assertIsResource($server);
        fclose($pipes[0]);
        try {
            $ready = false;
            for ($attempt = 0; $attempt < 60; ++$attempt) {
                $body = @file_get_contents('http://'.$address.'/');
                if (is_string($body) && str_contains($body, '"component":"locator-sketch30"')) {
                    $ready = true;
                    break;
                }
                usleep(50000);
            }
            self::assertTrue($ready);
            $runner = proc_open(
                [PHP_BINARY, $root.'/tools/locator-fixtures-run.php'],
                [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $runnerPipes, $root, $env,
            );
            self::assertIsResource($runner);
            fclose($runnerPipes[0]);
            $stdout = stream_get_contents($runnerPipes[1]);
            $stderr = stream_get_contents($runnerPipes[2]);
            fclose($runnerPipes[1]);
            fclose($runnerPipes[2]);
            self::assertSame(0, proc_close($runner));
            self::assertSame('', trim($stderr));
            self::assertStringContainsString('Locator golden fixture run', $stdout);
            self::assertStringContainsString('/locator/address/suggest', $stdout);
            self::assertStringContainsString('/locator/address/reverse', $stdout);
            self::assertStringContainsString('HTTP/1.1 200 OK', $stdout);
            self::assertStringContainsString('HTTP/1.1 400 Bad Request', $stdout);
        } finally {
            proc_terminate($server);
            proc_close($server);
            unlink($log);
        }
    }
}
