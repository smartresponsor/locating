<?php

declare(strict_types=1);

use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    $routes->add('locating_root', '/')
        ->controller(\App\Locating\Controller\Http\Location\RootController::class)->methods(['GET']);
    $routes->add('locating_legacy_index', '/index.php')
        ->controller(\App\Locating\Controller\Http\Location\RootController::class)->methods(['GET']);
    $routes->add('locating_legacy_metrics', '/locator/metrics')
        ->controller(\App\Locating\Controller\Http\Location\MetricsController::class)->methods(['GET']);
    $routes->add('locating_legacy_status', '/locator/status')
        ->controller(\App\Locating\Controller\Http\Location\StatusController::class)->methods(['GET']);
    $routes->add('locating_legacy_address_suggest', '/locator/address/suggest')
        ->controller(\App\Locating\Controller\Http\Location\AddressSuggestController::class)->methods(['GET']);
    $routes->add('locating_legacy_address_reverse', '/locator/address/reverse')
        ->controller(\App\Locating\Controller\Http\Location\AddressReverseController::class)->methods(['GET']);

    $routes->add('locator_address_suggest', '/location/address/suggest')
        ->controller(\App\Locating\Controller\Http\Location\AddressSuggestController::class)
        ->methods(['GET']);

    $routes->add('locator_address_reverse', '/location/address/reverse')
        ->controller(\App\Locating\Controller\Http\Location\AddressReverseController::class)
        ->methods(['GET']);

    $routes->add('locator_status', '/location/status')
        ->controller(\App\Locating\Controller\Http\Location\StatusController::class)
        ->methods(['GET']);

    $routes->add('locator_metrics', '/location/metrics')
        ->controller(\App\Locating\Controller\Http\Location\MetricsController::class)
        ->methods(['GET']);

    $routes->add('locator_governance', '/location/governance')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceController::class)
        ->methods(['GET']);

    $routes->add('location_governance_acknowledgements', '/location/governance/acknowledgements')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceAcknowledgementController::class)
        ->methods(['POST']);

    $routes->add('location_governance_audit', '/location/governance/audit')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceAuditController::class)
        ->methods(['GET']);

    $routes->add('location_governance_execution', '/location/governance/execution')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceExecutionController::class)
        ->methods(['GET']);

    $routes->add('locator_governance_explanations', '/location/governance/explanations')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceExplanationController::class)
        ->methods(['GET']);

    $routes->add('locator_governance_metrics', '/location/governance/metrics')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceMetricsController::class)
        ->methods(['GET']);

    $routes->add('locator_governance_recommendations', '/location/governance/recommendations')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceRecommendationController::class)
        ->methods(['GET']);

    $routes->add('locator_governance_remediation_plans', '/location/governance/remediation-plans')
        ->controller(\App\Locating\Controller\Http\Location\GovernanceRemediationPlanController::class)
        ->methods(['GET']);
};
