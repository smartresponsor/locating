# Locating master reconciliation disposition

Scope: master a1e11b5d4629263f60d7beda5ba2592582632f81; common base 977fcc786393efdff018e0664fcda0e84dfc661f; reviewed candidate parent becfca38b93685079e63ac38bb37f1fd9f84a7b8. This is a commit-level review, not a completed conflict resolution. No production deployment, Docker acceptance deferred by owner.

## Master-only commit review

| Commit | Disposition |
|---|---|
| 5644a08 | Routing, contract and tooling hardening superseded by canonical Symfony controllers, DI and runtime tests; historical reports restored. |
| c370ccc | RetryPolicy status/retry/jitter behavior and deprecated model shim verified in current Policy/Provider/Location/Runtime/Resilience. |
| 0292fbe | Retention policy address 365 days/anonymize, audit 1825 days/retain, unknown default preserved; canonical privacy policy and interfaces present. |
| ef64bd0 | **OPEN:** old DSN selector configuration and actual decorator composition (providers, retry/circuit, adaptive TTL, negative cache, metrics window). Data class, policy and decorators exist in candidate; old selector/OpenStreetMapProvider do not. Current reverse client now explicitly uses existing locating endpoint/contact configuration. Do not restore the old bundle namespace or assert equivalent selection without behavioral proof. |
| c328212 | Canonical location-prefixed routes and locating configuration retained. |
| 2dd5647 | Canonical store-search service and normalized command classes present. Fixed missing Symfony command registration, aliases and coordinate validation. Legacy CLI normalize/reverse use actual Symfony commands. Retired CLI geocode/health/self-test explicitly unsupported pending selector disposition, no fake result. |
| 2207b53 | Old competing bundle aliases/config files not automatically restored. Selector compatibility tracked with ef64bd0. |
| 174fa5b | Suggestion rank metadata, mixed metrics count and regression catalog preserved and exercised. |
| dd5d7d7 | Flattened historical namespace/path refactor superseded by App/Locating canonical organization; structural audit shows 44 namespace/blank-only, 553 namespace/header-only, 11 no-content, 58 paired normalized relocations, 24 layer-namespace residuals reviewed. No claim all candidate code equals historical code. |
| 7f48845 | Namespace migration superseded by App/Locating. 318 namespace/blank-only, 324 namespace/header-only, 8 residuals reviewed: bundle class names, namespace assertion and four User-Agent label changes. Existing provider identification retained intentionally; no request to change provider-visible identity. |
| c025a86 | Do not restore Domain wrapper. |
| a0e5b32 | Actual runtime, test-only fixture, browser tests and canonical dev tooling restored; old wrappers replaced by canonical scripts; Docker build deferred, fresh CI provisioning unresolved. |
| bfe3212 | Address components, parser strategies, numeric limits, rank metadata, real dispatch restored; old sparse component-map/always-present rank fields intentionally not applied to existing Host JSON shape. |
| a1e11b5 | Package identity locating/location retained; PHP 8.4, Symfony 8.1 and App/Locating PSR-4 retained. |

Eleven master merge commits were checked using remerge diffs: ten empty, one README conflict resolution only (f977ee7); canonical README supersedes outdated PHP 8.2 documentation.

## Evidence and tests

- Previous merge preview: 863 conflicting paths, 740 master delta paths. Structural changed-line classification examines 1,340 per-commit file deltas, not 1,340 unique paths. It is a review aid and does not resolve the 863 Git conflicts.
- structural-deltas.json SHA256 58a935df31db4df355be7f08e30d8f62c0c2f9abcb966595410698a4a9171637
- structural-residual.json SHA256 a629f5a2592457e325454b6c077943d4dbf61478faa80e47cadf45bc6491bd1c
- Local owner evidence: C:/Users/Admin/AppData/Local/Temp/locating-canonical-disposition-20261128
- Exact local catalog after CLI and reverse-client binding fixes: 190 tests / 936 assertions; container lint PASS; no live provider calls. Previous exact Composer graph 150/150 and browser behavioral 3/3. 
- No automatic ours/theirs conflict resolution, no master update, no Ubuntu or Host repin yet.

## Selector successor disposition

The subsequent candidate restores the independent selector, OSM provider, typed nested locating.selector configuration and CLI geocode/health/self-test. Local fixtures and actual loopback HTTP prove provider priority, retry, breaker persistence, isolated caches, negative cache and CLI results. 194 tests / 969 assertions, exact graph 150/150, container lint PASS. Historical configuration is deliberately not mapped silently to the current HTTP composition; existing routes remain unchanged. Historical prometheus() method is not restored in this checkpoint; existing canonical metrics endpoint remains. Legacy zero-point sentinel and bidirectional cache behavior require separate disposition before claims of full equivalence.

## Remaining gate

Adjudicate remaining merge-tree paths against the reviewed candidate, explicitly including residual selector semantics. Preserve both parent histories through a reviewed merge. Do not reintroduce legacy architecture or claim Host admission before Host-specific acceptance.
