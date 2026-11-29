# Locating local Docker quickstart

Locating requires PHP 8.4 and the Symfony 8.1 dependency graph recorded in composer.lock. The local development envelope is under deploy/docker. It is not a production deployment or an immutable release image.

## Prepare an exact Linux contour

Use a dedicated directory containing Locating and the sibling component checkouts named in composer.lock. Each path dependency must be checked out at its exact locked dist.reference, not merely at its latest master. Do not mount the entire engineering workspace, reuse Windows vendor junctions in Linux, or expose Git credentials to the container.

Run from the Locating checkout:

```bash
php tools/verify-locked-paths.php
composer validate --strict
composer install --no-interaction --no-scripts --no-plugins
composer check-platform-reqs
```

The path verifier refuses missing, outside-contour, dirty, or mismatched sibling checkouts. It does not clone, update, or grant Git trust. Installation must use an appropriate Linux PHP 8.4 environment with the locked extensions; a fresh standalone checkout alone is insufficient.

## Start a local runtime

Set LOCATING_CONTOUR to the absolute parent directory of the prepared Locating checkout. Set LOCATING_UID and LOCATING_GID to the contour owner's numeric IDs. Supply APP_SECRET and API_KEY through your local environment; do not commit secrets. LOCATING_PORT defaults to 9081.

```bash
export LOCATING_UID="$(id -u)"
export LOCATING_GID="$(id -g)"
docker compose -f deploy/docker/compose.yaml config --quiet
docker compose -f deploy/docker/compose.yaml up --build
```

The container mounts the dedicated source and installed dependency contour read-only and uses temporary writable runtime directories. The host port is bound only to loopback. External Nominatim and Redis endpoints default to unreachable loopback endpoints until explicitly configured. The root health endpoint is public; location operations require the configured API key. Governance requires a matching key even if the key is unset in a standalone process.

## Verification

The runtime is the real Symfony front controller, not the historical fixture router.

```bash
curl --fail http://127.0.0.1:9081/
curl --fail -H "X-API-Key: ${API_KEY}" http://127.0.0.1:9081/location/address/suggest
```

The legacy /locator/address/suggest and /locator/address/reverse URLs use the same controllers and authorization checks.

For local PHP checks use the canonical Composer scripts (cs:check, cs:fix, stan, test). For browser acceptance use the package-lock.json-pinned Playwright installation and run npm test with LOCATING_BASE_URL pointing to an isolated test server with no API key. This browser suite intentionally checks unconfigured governance rejection and avoids external providers.

Historical synthetic address fixtures are confined to tests/Locator/Fixture/http-router.php and require explicit test opt-in. Never use that file for deployment.

The Docker envelope needs independent build and runtime acceptance on a Docker-capable Linux host. The canonical nginx configuration remains deploy/nginx/nginx.conf; production routing, credentials, resource limits and release provenance require separate admission.
