<?php

declare(strict_types=1);

namespace App\Locating\Tests\Config;

use App\Locating\DependencyInjection\LocatingExtension;
use App\Locating\Integration\Provider\Location\Http\NominatimReverseHttpClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\PhpFileLoader;

final class LocationProviderConfigurationTest extends TestCase
{
    public function testReverseClientUsesConfiguredEndpointAndContact(): void
    {
        $container = new ContainerBuilder();
        (new LocatingExtension())->load([[
            'nominatim_base' => 'http://127.0.0.1:1',
            'nominatim_email' => 'fixture@example.invalid',
        ]], $container);
        (new PhpFileLoader($container, new FileLocator(__DIR__.'/../../config')))->load('services.php');
        $definition = $container->getDefinition(NominatimReverseHttpClient::class);
        $parameters = $container->getParameterBag();

        self::assertSame('http://127.0.0.1:1', $parameters->resolveValue($definition->getArgument('$baseUrl')));
        self::assertSame('fixture@example.invalid', $parameters->resolveValue($definition->getArgument('$email')));
    }
}
