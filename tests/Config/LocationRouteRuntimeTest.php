<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use App\Locating\Kernel;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Yaml\Yaml;

final class LocationRouteRuntimeTest extends TestCase
{
    private string|false $previousSecret;

    protected function setUp(): void
    {
        $this->previousSecret = getenv('APP_SECRET');
        putenv('APP_SECRET='.bin2hex(random_bytes(32)));
    }

    protected function tearDown(): void
    {
        putenv($this->previousSecret === false ? 'APP_SECRET' : 'APP_SECRET='.$this->previousSecret);
    }

    public function testRuntimeRoutesMatchDeclarationsAndResolveCanonicalControllers(): void
    {
        $kernel = new Kernel('test', true);
        $kernel->boot();

        try {
            $container = $kernel->getContainer();
            $routes = $container->get('router')->getRouteCollection();
            $expected = 0;
            foreach (glob(__DIR__.'/../../config/routes/*.yaml') ?: [] as $file) {
                foreach (Yaml::parseFile($file) as $name => $declaration) {
                    $route = $routes->get($name);
                    self::assertNotNull($route, $name);
                    self::assertSame($declaration['path'], $route->getPath(), $name);
                    self::assertSame($declaration['methods'], $route->getMethods(), $name);
                    $controller = $route->getDefault('_controller');
                    self::assertIsString($controller);
                    self::assertStringStartsWith('App\\Locating\\Controller\\Http\\Location\\', $controller);
                    self::assertTrue(is_callable($container->get($controller)), $name);
                    ++$expected;
                }
            }
            self::assertSame(12, $expected);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testEncodedLocationPathsCannotBypassKeyAuthorization(): void
    {
        $kernel = new Kernel('test', true);
        $previous = getenv('API_KEY');
        try {
            $key = bin2hex(random_bytes(16));
            foreach ([false, $key] as $configured) {
                putenv($configured === false ? 'API_KEY' : 'API_KEY='.$configured);
                foreach (['/location/%67overnance', '/%6cocation/governance', '/location/governance%2Faudit'] as $path) {
                    $request = Request::create($path, 'GET');
                    $response = $kernel->handle($request);
                    self::assertSame(401, $response->getStatusCode(), $path);
                    $kernel->terminate($request, $response);
                }
            }
            foreach (['/%6cocator/metrics', '/%6cocation/metrics'] as $path) {
                $request = Request::create($path, 'GET');
                $response = $kernel->handle($request);
                self::assertSame(401, $response->getStatusCode(), $path);
                $kernel->terminate($request, $response);
            }
            $request = Request::create('/location/%67overnance', 'GET', [], [], [], ['HTTP_X_API_KEY' => $key]);
            $response = $kernel->handle($request);
            self::assertSame(200, $response->getStatusCode());
            $kernel->terminate($request, $response);
        } finally {
            putenv($previous === false ? 'API_KEY' : 'API_KEY='.$previous);
            $kernel->shutdown();
        }
    }

    public function testGovernanceRequiresConfiguredMatchingKeyBeforeDispatch(): void
    {
        $kernel = new Kernel('test', true);
        $previous = getenv('API_KEY');

        try {
            $key = bin2hex(random_bytes(16));
            foreach ([false, $key] as $configured) {
                putenv($configured === false ? 'API_KEY' : 'API_KEY='.$configured);
                foreach ([
                    ['GET', '/location/governance'],
                    ['POST', '/location/governance/acknowledgements'],
                    ['GET', '/location/governance/audit'],
                    ['GET', '/location/governance/execution'],
                    ['GET', '/location/governance/explanations'],
                    ['GET', '/location/governance/metrics'],
                    ['GET', '/location/governance/recommendations'],
                    ['GET', '/location/governance/remediation-plans'],
                ] as [$method, $path]) {
                    foreach (['', 'wrong-key'] as $header) {
                        $request = Request::create($path, $method, [], [], [], ['HTTP_X_API_KEY' => $header]);
                        $response = $kernel->handle($request);
                        self::assertSame(401, $response->getStatusCode(), $path);
                        $kernel->terminate($request, $response);
                    }
                }
            }

            $request = Request::create('/location/governance', 'GET', [], [], [], ['HTTP_X_API_KEY' => $key]);
            $response = $kernel->handle($request);
            self::assertSame(200, $response->getStatusCode());
            $kernel->terminate($request, $response);

            foreach (['/locator/status', '/locator/address/suggest', '/locator/address/reverse', '/locator/metrics'] as $path) {
                $request = Request::create($path);
                $response = $kernel->handle($request);
                self::assertSame(401, $response->getStatusCode(), $path);
                $kernel->terminate($request, $response);
            }

            $metrics = [];
            foreach (['/location/metrics', '/locator/metrics'] as $path) {
                $request = Request::create($path, 'GET', [], [], [], ['HTTP_X_API_KEY' => $key]);
                $response = $kernel->handle($request);
                self::assertSame(200, $response->getStatusCode(), $path);
                self::assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
                $metrics[] = $response->getContent();
                $kernel->terminate($request, $response);
            }
            self::assertSame($metrics[0], $metrics[1]);

            putenv('API_KEY');
            foreach ([
                ['/location/address/suggest', 200],
                ['/location/address/reverse', 400],
                ['/locator/address/reverse?lat=abc&lon=1', 400],
                ['/location/address/reverse?lat=1&lon=xyz', 400],
                ['/locator/address/suggest', 200],
                ['/', 200],
            ] as [$path, $status]) {
                $request = Request::create($path);
                $response = $kernel->handle($request);
                self::assertSame($status, $response->getStatusCode());
                $kernel->terminate($request, $response);
            }
        } finally {
            putenv($previous === false ? 'API_KEY' : 'API_KEY='.$previous);
            $kernel->shutdown();
        }
    }
}
