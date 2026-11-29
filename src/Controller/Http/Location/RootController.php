<?php

declare(strict_types=1);

namespace App\Locating\Controller\Http\Location;

use Symfony\Component\HttpFoundation\JsonResponse;

final class RootController
{
    public function __invoke(): JsonResponse
    {
        return new JsonResponse(['status' => 'ok', 'component' => 'locator-sketch30']);
    }
}
