<?php

declare(strict_types=1);

namespace App\Locating\EventSubscriber\Location;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class LocationApiKeySubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [KernelEvents::REQUEST => ['onRequest', 0]];
    }

    public function onRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();
        // Symfony's URL matcher decodes the path before resolving routes.
        // Apply the same decoding to authorization classification.
        $path = rawurldecode($request->getPathInfo());
        if (!str_starts_with($path, '/location/') && !str_starts_with($path, '/locator/')) {
            return;
        }

        $configured = getenv('API_KEY');
        $key = is_string($configured) ? trim($configured) : '';
        $governance = $path === '/location/governance' || str_starts_with($path, '/location/governance/');
        if ($key === '' && !$governance) {
            return;
        }

        if ($key === '' || !hash_equals($key, $request->headers->get('X-API-Key', ''))) {
            $event->setResponse(new JsonResponse(['error' => 'unauthorized'], 401));
        }
    }
}
