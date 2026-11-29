# CMCP execution journal

## 2026-11-28 — Canonical reconciliation checkpoint

### Indexed synchronous batch completion

- Parent 61799dcb73e20223d05904f9cab19fecc91eb24b. Default in-memory batch job store completes empty jobs immediately, rejects negative sizes, bounds progress and rejects terminal re-entry. Canonical createJob messages carry a stable per-job item index (including identical inputs as distinct items). Shared in-memory runtime supports atomic indexed result/progress completion, rejects duplicate/invalid indexes and legacy mixing after indexed completion, preserves result order by index; failed pipeline calls leave item retryable. Legacy backend interfaces and constructors remain supported; indexed atomic semantics apply only when progress/result writers share the new completion-capable store. No exactly-once execution across concurrent processes, durable storage, outbox, tenant authorization or async worker recovery claimed. No external provider or live database calls.
- Exact isolated regression 229/229 tests, 1107 assertions; PHP lint 5/5, 8/8 sibling pins, 150/150 installed graph and Symfony container lint PASS. No dependency changes. Host 6667da0 still pins 5c33480; successor actual repin required. Historical parity and canonical admission remain separate, CI/Docker deferred.

### Explicit geocode enrichment and historical executable-surface disposition

- Parent 385492f911b5d7251eadec998fd3e17d18cb5850. Exact historical master composer maps App/ to src; historical public/index.php dispatches fixture responses, not the provider pipeline. Old polling worker instantiates Aggregator with one argument although that source requires four; JobStore::listByStatus uses string addition instead of concatenation; default mock and aggregator fallback synthesize coordinates. This is static source evidence, not execution of the old worker. Do not restore the unsafe worker as a functioning production contract. Canonical batch composition is currently in-memory, not durable cross-process parity.
- Historical source screening of 211 PHP paths: 24 PSR-4 path mismatches, 25 missing simple imported paths, 162 static paths match. This is not a full dependency analysis or proof of runtime availability. Evidence historical-autoload-audit.json SHA256 d046b72364b35fb85d3b42beaa7d622492fcd08887d2afbeece3840e17bad509, local Temp/locating-final-merge-5c59063.
- Restore AddressProviderRouter and AddressGeocodeBridge under canonical App/Locating service namespaces with explicit ordered providers using existing GeocodeLocationProviderInterface and mandatory AddressQuotaGuardServiceInterface. No automatic provider registration, no default pipeline or HTTP changes, no reflection. Skip rejected/no-address/already-enriched results; fail over on provider exceptions or malformed/out-of-range coordinates; ignore named mock/fallback/fixture providers; preserve result shape/status/address/issues, reset provider identity for each request. Unit component is omitted from external query. Real zero coordinates from an explicitly configured provider are allowed, distinct from no result. Existing selector zero-point sentinel unchanged. Three fixture tests verify this explicit service contract; not live provider or old worker parity.
- Full local exact acceptance: 226/226 tests, 1087 assertions, 4/4 lint, 8/8 sibling pins, 150/150 graph, container lint PASS. No external provider requests, dependency update or default runtime changes. Historical parity remains open; Host 6667da0 still pins earlier candidate. Managing and Retailing primary checkouts separately synchronized on Windows and Ubuntu; not a Locating canonical admission.

### Historical policy regression recovery and authorization hardening

- Parent 5c334807a5ca1e4d1a381a60618a94fd43247a12; exact historical master a1e11b5d4629263f60d7beda5ba2592582632f81. Declaration/method screening of 318 parity-open paths: 83 declaration/method candidates, 40 partial, 190 no symbol candidate, 5 other/no declaration. Evidence capability-symbol-map.json SHA256 4a1b0aa4aea1d131bc368279415720f5994a659310e810fa11822f16ad47def0, local Temp/locating-final-merge-5c59063. Screening is not semantic equivalence.
- Recovered 26 historical policy tests into active PHPUnit component-unit catalog. 24 retain the historical assertions (canonical imports and mandatory PHPUnit assertions); LatencyForecast and RegionQuotaScheduler tests were corrected to exercise the actual historical source API, which never matched their old test calls. No production policy changes made for those tests. Recovered coverage: AdaptiveProviderOrder, AdaptiveQuota, AdaptiveTimeoutCalibrator, AdaptiveTimeout, AnomalyDetector, BanditPolicy, CacheProbe, CanaryGuard, CircuitTuningPolicy, ConfidenceEnsemble, CostAwareness, CostAwarePolicy, CostRoutePlanner, DegradeManager, FailoverMatrix, FraudSignalDetector, GeoFencePolicy, HedgePolicy, IpAuthzPolicy, LatencyForecast, QuotaGuard, RegionPolicyEngine, RegionQuotaScheduler, RegionTimeoutPolicy, SlaPolicy, TimeoutCalibrator. This does not certify all historical capabilities or retire the original path manifest.
- Confirmed encoded-path authorization defect with a failing real-kernel regression (expected 401, received 200); subscriber now applies the same path decoding as Symfony URL matcher. Regression covers encoded location/governance prefixes, encoded separator, legacy metrics and valid key. No external requests or deployment.
- Final exact isolated catalog 223/223 tests, 1063 assertions, 8/8 sibling pins, 150/150 installed graph, container lint PASS. Lock unchanged. Previous Host actual-install checkpoint 6667da0 pins the parent, not this security successor; requires renewed actual repin before admission. Docker/CI deferred; remaining historical parity explicitly open.

### Reviewed two-parent merge candidate

- Exact parents: 5c590635468ca6864e6c6fb089b4048e17f0a139 and a1e11b5d4629263f60d7beda5ba2592582632f81. Actual 865 conflicts matched preview; 950 review paths, including three canonical rename-source paths initially hidden by rename-aware diff. Explicit per-path resolution preserved candidate baseline tree 646ccf272fc8891838358f94e9c78f36c42c76c4 before semantic ports. Both historical trees remain available through merge ancestry.
- Path disposition manifest: docs/locating-merge-resolution-20261128.json, SHA256 345bc369bdbcf02cc342b233e35ba5b1584493214bf2f921f432e9b0bd14f227. 318 historical paths remain parity-open; retaining history is not proof of active capability equivalence or authorization to retire those capabilities. Manifest is a candidate resolution record, not canonical admission.
- Ported remaining concrete-model structured input, sparse component map, componentValue/normalizedLine, immutable score accessors, legacy metrics route with matching API-key authorization, fixture environment handling and fixer cache ignore. Existing JSON shapes preserved; public interfaces unchanged. No runtime worker or obsolete bundle restored.
- Final merged runtime acceptance: 1470 tracked files synchronized and checked against isolated stage, 196 tests / 997 assertions, 11 changed PHP files linted, 8/8 sibling pins, 150/150 installed Composer graph, container lint PASS. Lock SHA256 unchanged b2e39829bc0fff4c49e44e5c3623c6a185a7f9a1dab575ba15f666dbb28d33c3. Docker deferred by owner, CI not confirmed, no external provider requests. Canonical master update and Host repin remain separate gates.

### Selector composition and restored CLI

- Restored LocatorSelector as an independent canonical Symfony service, OpenStreetMapLocator and OpenStreetMapProvider, and nested locating.selector settings for DSNs, retry, circuit breaker, adaptive/negative TTL, cache capacity and metrics window. Fixed authority-less DSN parsing. Use configured Nominatim base/contact, select by healthy provider priority, retain per-provider decorator and cache state; successful breaker calls reset failure count, retry avoids final unnecessary sleep. No implicit fallback when no configured provider is healthy. Current address HTTP composition unchanged.
- Restored geocode, health and self-test Symfony commands and locator aliases/wrapper. Legacy zero-coordinate sentinel retained but CLI reports failure for zero/fallback-only geocoding, health reports failure if only fallback healthy. Actual OSM client tested against opt-in loopback fixture, no external requests. Fixture regression covers priority, provider-specific cache, retry, breaker persistence, negative cache, house/unit, geocode/health/self-test and fallback failure. Exact graph 150/150, container lint PASS, 194 tests / 969 assertions, 16 PHP lint PASS.
- Selector compatibility is now exercised independently; historical prometheus() API and full old selector-to-modern-HTTP equivalence not asserted. Existing cache cross-population semantics and zero-coordinate sentinel are legacy limitations. New nested config is not automatic legacy bundle alias migration. Docker deferred, CI not confirmed. Master path-level conflict adjudication remains open; no canonical merge or Host repin in this checkpoint.

### Master commit-level disposition and CLI/config acceptance

- Reviewed 14 master-only non-merge commits and 11 merges, see docs/locating-master-reconciliation-20261128.md. Classified 1,340 per-commit deltas from the two large structural commits; 32 residuals reviewed, remaining changes structural/header/paired relocation. This does not prove all merge conflicts resolved. One merge-only README edit; other remerge diffs empty.
- Registered canonical Symfony normalize/reverse commands, old locator: aliases, bounds validation and bin/locator wrapper. Retired selector-only CLI geocode/health/self-test fail explicitly; historical code remains in Git. Bound NominatimReverseHttpClient to existing extension endpoint/email configuration. 190 tests / 936 assertions and container lint PASS; no live providers.
- Remaining functional gate: old selector configuration and decorator composition from ef64bd0 / 2207b53; do not assert equivalent current source order or reintroduce obsolete namespaces. Docker deferred. No canonical merge or Host repin yet.

### Canonical compatibility and merge preflight

- Docker build/runtime deferred by owner; no container deployment. Reviewed remaining master-only retry/retention/metric and Host-facing contracts. Existing RetryPolicy and retention abstractions retained; restored mixed metric count as max(latency samples, counter samples), preserving actual latency denominator. Host-facing AddressPipeline now delegates parsing to canonical strategy-aware parser without changing public input/result contracts or validation status policy. Legacy suggest/reverse HTTP services now share numeric validation behavior with controllers. Four regression tests; exact installed graph 150/150, container lint, 188/188 tests / 926 assertions PASS.
- Non-checkout merge-tree preview for 499876777b3c5f0c0c978c3ab032c02a2b55e545 against a1e11b5d4629263f60d7beda5ba2592582632f81: tree 38ab4b8aacec012172134eb1ec86c483e401a7b2; 863 conflicts (667 source, 179 tests, 17 other). Master delta inventory 740 paths: 6 exact blobs, 49 master deletions, 365 same-basename relocation candidates, 25 differing same paths, 295 no basename match. This is a classification, not proof of functional equivalence. No blanket ours merge. Evidence SHA256 master-paths.json 828f487f8d91e42fa75d68512bf5139573df2f53d850f3919083c509532706ca; conflict-paths.txt 6418d7b204fabb9da7d5ae66b338a5b356999afdc86cc8a0ee81c0b97349376d. Legacy bin/locator still has obsolete SmartResponsor references; 33 historical .commanding files contain conflict markers. These were not executed or automatically restored. Canonical merge requires disposition of unresolved source/test and tooling paths.

### Local tooling and browser acceptance

- Replaced the vacuous Playwright check with three real Chromium/HTTP tests (root rendering, canonical/legacy safe request parity, governance denial and missing route). Exact locked version 1.63.0 unavailable in npm offline cache; copied 187 existing local package files from matching installed versions into isolated C stage with SHA-256 source/destination checks. Browser behavior 3/3 PASS, no external provider calls. This is not fresh tarball integrity verification.
- Preserved master-only historical hardening reports and address contract sample fixture. Existing Composer cs/stan/test scripts supersede old hard-coded namespace-specific wrappers; unpinned chrome-devtools-mcp@latest and old Panther no-sandbox launcher not restored.
- Restored dev-only PHP 8.4 Docker envelope under deploy/docker with explicit dedicated prepared Linux contour, read-only mount, owner UID/GID, loopback port, required secret/key and no automatic dependency updates. Added tools/verify-locked-paths.php (source pins and optional installed metadata/path target checks). Exact Windows stage 8/8 path pins and 150/150 installed graph PASS; strict Composer validation and root tooling audit zero warnings; compose and CI YAML parse PASS. Lock SHA256 unchanged b2e39829bc0fff4c49e44e5c3623c6a185a7f9a1dab575ba15f666dbb28d33c3.
- Expanded CI test suite declaration to include restored local component/config/security coverage. Fresh GitHub runner still needs authorized provisioning of the exact sibling commits; no new credentials or persistent trust introduced. Docker build/run not executed (Docker CLI unavailable on Windows). No claim of production admission, CI pass, or completed master conflict reconciliation.

### Country strategy and real standalone HTTP entry

- Restored typed country strategy extension contract and Symfony tagged iterator (locating.address_parser.country_strategy). First matching strategy wins; existing structured-data fallback and comma parsing retained; tabs supported without dropping empty positional components. No old namespaces or untyped method dispatch restored.
- Replaced sketch-only public/index.php with actual Symfony Kernel request handling, default prod/debug off. Root health payload kept compatible with existing candidate; legacy /locator/status, /locator/address/suggest and /locator/address/reverse use canonical controllers and the same optional API-key gate. Nonnumeric coordinates rejected before provider calls. No new Host routing.
- Historical master fake verified addresses are NOT production behavior. Preserved original fixture responses in tests/Locator/Fixture/http-router.php, explicitly gated to opt-in loopback CLI server outside public root. Separate real HTTP smoke proves 200/400/401/404; golden fixture runner test remains separately covered. No external providers or deployment.
- Exact C-volume local + smoke catalog: 184 tests / 914 assertions, 13 PHP files linted, container lint PASS. Prior root payload retained without master-only time field. Legacy deployment tooling and browser/CI disposition remain pending.

### Address semantic reconciliation — components and ranking

- Preserved optional house/unit in canonical AddressData, Location AddressView and Host-facing AddressView, including reverse normalization and existing pipeline serialization. Absent components retain prior five-field shape. Existing public interfaces and constructor callers remain compatible. Nonnumeric suggestion limits now default to 5 instead of accepting numeric prefixes.
- Preserved score/rankReason from existing ranking algorithm through provider/backend/result and HTTP view; ranking formula and stable ordering unchanged. Unranked results retain previous shape. Explicit rank reasons are similarity, countryBonus and negative lengthPenalty. No provider calls or live Host changes.
- Added two semantic regressions (including unit '0', normalization, factory round trip and ranking explanation sum). Exact C-volume local catalog 180/180, 862 assertions, 13 changed PHP files linted. Strategy-based parser, master tooling/front controller, full conflict disposition and Host acceptance still open.

### Expanded component catalog acceptance

- Found seven test families omitted by default PHPUnit configuration (132 tests). Combined discovery initially failed because 14 ReadModel tests retained duplicate Entity FQCNs. Aligned namespaces with their actual paths; retained both sets of tests and added component-unit suite.
- Fixed synchronous batch createJob returning stale pre-dispatch snapshot; return refreshed stored job when available, preserving pending state for asynchronous dispatch. Corrected stale backend test using unsupported accepted status: test verified canonical status and explicit rejection of unknown accepted value. Existing enum and fail-closed mapping unchanged.
- Exact C-volume expanded local catalog (locator-unit, locator-contract, component-unit, config, security) passed 178 tests / 853 assertions, no failures/errors/warnings. JUnit retained; integration/smoke/browser, master semantic port and Host remain separate.
- Master-only inventory: 14 non-equivalent non-merge patches, 740 changed paths from merge base (576 source and 128 test paths). Address contract differences include house/unit and rank metadata plus strategy-based parsing. Do not restore old namespaces; port behavioral contracts with regressions before canonical merge.

### Standalone route and authorization acceptance

- Confirmed 11 of 12 routes had no controller and reverse controller was not registered in standalone DI. Expanded the existing PHP route-binding config to 12 canonical controllers; retained path-only YAML declarations, exact names, paths and methods. Explicit DI registration and real router/DI regression prove declaration parity. Legacy HttpService assertions updated to canonical controller bindings, retaining path and service-alias checks.
- Standalone request subscriber requires configured matching API_KEY for all eight governance endpoints (including acknowledgement POST); normal location endpoints preserve optional-key behavior. No new Host routes or production deployment. This is a deliberate fail-closed authorization decision pending Host policy integration.
- Isolated exact dependency contour on C: passed container lint and kernel HTTP dispatch (401 without/wrong key, 200 authorized governance, empty suggest 200, missing coordinates reverse 400). Added Config suite to default PHPUnit configuration; unit, contract, config and security 46/46, 432 assertions, zero failures/errors/warnings. No external provider requests. Public front-controller fixture, master-only semantic reconciliation and live Host acceptance remain pending.


- Windows inventory: original Host-compatible env/locating-l2 c5d5c98e8cf8d2d0b2df22922f3507d9dfdad4ea had 54 changed paths. All preserved in signed and published archive ceeca1fe3436ac2f95b5a45947a38791436c56de (tree 2cf7e9923ae038b781671f24045f1a6bd36b42b9); PHP-CS-Fixer changed 0 of 12 staged PHP files. No retired policy namespace references in live source/config/tests. Existing historical backup/master-before-rebase remains local pending secret-safe disposition.
- GitHub master a1e11b5d4629263f60d7beda5ba2592582632f81 diverges from Symfony 8 contour. Common base 977fcc786393efdff018e0664fcda0e84dfc661f. Merge preview 8e9e3fdf7b6744ff51664fde7ca83545be5530b2: 861 conflicts, including 668 source and 178 test paths. All 62 candidate-side commits verified by GitHub. Do not merge by wholesale replacement. Preserve and reconcile distinct master address-flow behavior (bfe3212), deployment/browser tools (a0e5b32), and earlier master changes; master fixture front controller must not substitute for the real Symfony runtime. No canonical merge yet.
- Standalone security lock signed 1938590ba15cfaf5a0dcba0d22fcb75b4fb54380: 18 scoped updates (17 advisory-bearing packages and solver-required Symfony DependencyInjection); 0 additions/removals; all 8 path package refs preserved at exact commits. SHA256 b2e39829bc0fff4c49e44e5c3623c6a185a7f9a1dab575ba15f666dbb28d33c3. Both manifests valid; composer audit exit 0. No Host lock changes.
- D: volume exhausted during standalone install (errno 28; 7,286,784 bytes free at observation). Fresh C: temporary runtime archive with identical source/lock and eight exact path checkouts installed all 150 packages; installed refs and physical package manifests verified. Existing D: evidence and failed stage untouched. Gating executable bin/gating missing from pinned dependency payload; no Gating pass claimed.
- Baseline unit/contract 26 tests / 232 assertions initially had invalid PHPUnit root pathCoverage attribute; removed attribute while retaining explicit composer test:coverage CLI option. FrameworkBundle kernel.secret missing: configured framework.secret from APP_SECRET, with no checked-in secret or default. Isolated recheck with process-local random secret and unreachable provider endpoints: 26/26, 232 assertions, exit 0 and container lint exit 0.
- Explicit Config suite 14 tests / 77 assertions had eight failures due governance YAML lacking controller binding. Four other routes have deliberate path-only expectations. Inspect actual Host/standalone routing contract and authorization before restoring bindings; do not hide failures or expose governance mutation endpoints by accident. Full standalone catalog/browser and master semantic reconciliation pending. No database, deployment, canonical or Host changes.

## 2026-09-30 — Engine task engine-20260930143614-locating-8d7c7c

### Reconnaissance baseline

- Workspace: `D:\\PhpstormProjects\\www\\Locating`; branch `env/locating-l2`; baseline HEAD `c5d5c98e8cf8d2d0b2df22922f3507d9dfdad4ea`; upstream was synchronized at reconnaissance.
- Preserved pre-existing in-scope work: Gating artifact-boundary cleanup in `.gating/README.md` / `AGENTS.md` and the in-progress runtime routing `Policy` + `PolicyInterface` move from Service roots to canonical Policy roots.
- Consumed upstream CanonScanning evidence for fingerprint `7e9d60265ef11112d1b5eb32a3d887949c5768b0ef64f9558012ff60dee5b369`: central Gating was RED (15 failed rules) and Inspecting reported five medium-complexity observations. Inspecting was not redundantly re-run before mutation.
- Read the mandatory Locating package/runtime contracts and the Objecting, Cruding, Viewing, Interfacing dependency contour, plus Gating/Canonization authority. Consulted Canonization textual rules including Canon006, Canon007, Canon052, and Canon053 directly; broader RED rules remain the subsequent remediation backlog.
- Market/open-source contour: mature geocoding systems use provider abstraction, provider chaining/fallback, caching, rate limiting, and provider-specific clients. Those capabilities belong inside Locating; durable address persistence, generic CRUD, and platform shell ownership remain outside this component.

### Target-to-canon mapping

- Canon006: a Policy is a first-class technical role and belongs under `src/Policy` with a mirrored contract under `src/PolicyInterface`.
- Canon007: the moved `PolicyInterface.php` path must declare `App\\Locating\\PolicyInterface\\Provider\\Location\\Runtime\\Routing`; the pre-existing move had retained the old ServiceInterface namespace and was therefore incomplete.
- Canon052: consumer `.gating/` is artifact-only; executable policy belongs to the installed `gating/gate` package, and aggregate quality must execute `@gate`.
- Canon053: Locating is not the root App host, so sibling symlink repositories are restricted to the canonical exception contour; Navigating remains a known separate RED item and is not changed blindly in this first bounded slice.

### RC-critical workstream

1. Finish the already-started routing Policy role migration without changing behavior.
2. Restore PSR-4 literal identity for the moved interface.
3. Run changed-file syntax, static analysis, local canon, central Gating, and relevant tests/runtime checks.
4. Continue into the next independently safe RED cluster only after observing the post-mutation gate.

### Execution checkpoint

- Completed the in-progress runtime-routing Policy role move by correcting the moved interface namespace to `App\\Locating\\PolicyInterface\\Provider\\Location\\Runtime\\Routing`; the implementation already targets `src/Policy/` and preserves behavior.
- Added `@gate` to the aggregate Composer `quality` script as required by Canon052.
- Neutralized current Locating identity wording in `AGENTS.md` and the README opening sentence under Canon055; historical migration evidence and machine locators were not mass-rewritten.
- Normalized all 13 component-owned YAML filenames from legacy `locator*.yaml` to the Canon038 `location_*.yaml` prefix and updated all live Config-test references plus the current status-route documentation reference.
- Verification GREEN: `composer validate --strict`; PHP syntax for all 11 changed/new PHP files; Symfony `lint:yaml config` for all 13 YAML files; Symfony kernel bootstrap via `bin/console about` on PHP 8.4.13 / Symfony 8.1.7.
- Live Config tests contain no remaining `locator_` YAML filename references.
- Heavy `composer gate`, `stan`, `test`, `canon`, and `runtime:verify` execution could not start because Console MCP runtime admission remained blocked by system capacity. The latest retry returned `RUNTIME_CAPACITY_WAIT` with `RESOURCE_PRESSURE_WATCH`, `STABILITY_DEGRADED`, `ACTIVE_RUNTIME_FAILURE`, and `ENGINE_BACKLOG_HIGH`. No repository failure is inferred from an unstarted gate.
- No browser/mobile UI surface changed in this checkpoint; behavioral visual verification is therefore not applicable to these mutations.

### Dependency/tooling checkpoint

- Removed unused `navigating/navigation` from Locating development and production manifests after repository-wide usage search found no Locating consumer outside Composer metadata/journal. Its forbidden sibling symlink was replaced by the canonical `../Failing` path repository.
- Added mandatory standalone failure runtime: `failing/failure` in development/production manifests and `App\\Failing\\FailingBundle` in `config/bundles.php`.
- Added Canon039 coverage execution: persistent `var/coverage/summary.txt` via PHPUnit path coverage and repository PHPUnit path-coverage capability.
- Added Canon041 browser/UI tooling: Symfony BrowserKit, CssSelector, Panther, repository-local `@playwright/test`, Playwright config, npm test entrypoint, and a minimal runner smoke.
- Scoped Composer update completed successfully: `failing/failure` installed, `navigating/navigation` removed from lock, Panther/BrowserKit/CssSelector installed, and related dependency graph refreshed. Composer reported no security advisories.
- npm dependency materialization completed and `package-lock.json` was generated; `node_modules/`, `test-results/`, and `playwright-report/` are ignored as generated artifacts.
- Post-materialization lightweight acceptance is GREEN: `composer validate --strict`, changed PHP syntax, 13/13 YAML lint, Symfony standalone bootstrap on PHP 8.4.13 / Symfony 8.1.8, and Playwright `npm test` 1/1 passed.
- Heavy `composer gate` retry remains blocked before process start by Console MCP `RUNTIME_CAPACITY_ADMIT_LIGHT_ONLY` with `RESOURCE_PRESSURE_WATCH` and `ENGINE_BACKLOG_HIGH`. No heavy-gate result exists yet, so staging/commit/push remains deferred.

### Growth workstream

- Post-RC only: reduce high cyclomatic complexity in Mapbox/provider routing; improve provider diagnostics, cache-policy visibility, quota/budget observability, and provider-neutral DX/API surfaces.
- Growth does not block RC unless a concrete correctness/operability gate promotes an item.

### Risks / boundaries

- No destructive cleanup, reset, stash, or overwrite of pre-existing work.
- No generic CRUD implementation inside Locating; Cruding remains owner.
- No durable address persistence inside Locating.
- No speculative tenant-to-vendor rewrite without semantic proof across the whole affected contract.
- Navigating is not patched merely to satisfy a dependency contour.

### Gates selected

- changed PHP syntax
- `composer validate --strict`
- `composer stan`
- `composer test`
- `composer runtime:verify`
- `composer canon`
- `composer gate`
- final Git diff/status/branch/upstream inspection


## 2026-09-20 — Locating RC hardening

### Reconnaissance baseline

- Read the Locating repository contract and primary package surfaces: `AGENTS.md`, `README.md`, `MANIFEST.json`, `composer.json`, `composer.prod.json`, PHPUnit/PHPStan configuration, CI workflow, bundle/extension surfaces, local canon scripts, Git status, and the repository inventory produced by the RC diagnostics.
- Read the applicable Canonization authority and rules: architecture authority model plus Canon001, Canon002, Canon007, Canon008, Canon009, Canon010, Canon018, Canon019, Canon020, Canon021, Canon022, Canon025, Canon026, Canon032, and Canon033.
- Read Gating's executable-contract documentation and inspected its available execution surfaces. The root PowerShell entrypoint cannot be invoked through Console MCP because repository PowerShell execution is restricted to `tool/` and `bin/`; allowed Composer/RC validation surfaces are used instead.
- Read the required Objecting, Cruding, Viewing, and Interfacing dependency contour as available locally, including their package/boundary contracts. Locating declares Objecting, Cruding, Viewing, and Interfacing as direct runtime dependencies and wires the local development copies through Composer path repositories with symlinks.
- Market/enterprise baseline reviewed for the Locating responsibility: provider quota/rate-limit handling, exponential backoff, cache-policy compliance, stable provider/place identity, observability, and regional/provider consistency remain relevant maturity expectations. These are kept separate from the RC-critical packaging/runtime work.

### Current repository state

- Branch: `env/locating-l2`; baseline HEAD: `e21466925125ca9de09e7901f3c312a28d39cb77`; upstream: `origin/env/locating-l2`; branch was 5 commits ahead and 0 behind at reconnaissance time.
- Pre-existing untracked `.gating/` is user/workspace-owned and is excluded from this run.
- Locating is a stateless location-processing component. Durable address persistence belongs outside this repository.
- Local `composer validate --strict` passes. Local `composer canon` passes with warning-only inventories, including 214 service-family warnings and 327 potentially non-canonical class/interface names.
- Canonization conflicts found: the repository still contains `src/Infrastructure*` topology prohibited by Canon019/020. That migration is too broad to combine unsafely with the first RC repair slice.
- The primary CI workflow uses PHP 8.2 even though Locating requires PHP 8.4. Development and production Composer manifests also permit Symfony 8.0 while Canon026 requires Symfony 8.1+.
- Locating exposes `LocatingBundle` but currently lacks the conventional standalone `bin/console` / `config/bundles.php` bootstrap expected by Canon025/032.

### RC-critical work selected

1. Align development and production Composer Symfony constraints to the canonical Symfony 8.1+ floor while preserving package identity parity.
2. Align GitHub Actions with the PHP 8.4 platform requirement so CI can actually resolve the declared package.
3. Add the minimal standalone Symfony bootstrap required for Locating's reusable bundle to be executable in standalone verification mode, without introducing Host coupling or generic CRUD ownership.
4. Add focused verification for the new bootstrap/package contract and run the repository's relevant quality gates.

### Material risks and exclusions

- Do not touch the pre-existing untracked `.gating/` directory.
- Do not move durable address persistence into Locating.
- Do not add generic CRUD controllers/routes; those remain owned by Cruding.
- Do not perform the large `Infrastructure*` topology migration as an unreviewed bulk rename. It remains a separate canonization workstream requiring semantic classification of each technical role and complete caller/config/test migration.
- Navigating is not modified because no navigation-item change is required.

### Gates

- `composer validate --strict`
- `composer run-script lint`
- `composer run-script cs:check`
- `composer run-script stan`
- `composer run-script test`
- `composer run-script canon`
- focused standalone bundle/container bootstrap verification
- final Git diff/status/branch/upstream inspection

### Growth workstream (post-RC)

- Provider-policy maturity: explicit retry/backoff/jitter budgets, quota/budget observability, provider cache-policy enforcement, and stable place/provider identity contracts.
- DX/API maturity: provider-neutral diagnostics, clearer failure taxonomy, contract examples, and controlled capability discovery.
- Canonization follow-up: eliminate the remaining `Infrastructure*` competing root topology by moving each class to its real Symfony technical role with mirrored interface paths and full caller/test/config migration.

### Implementation and verification results

- Raised the Symfony package floor to `^8.1` and aligned CI with PHP 8.4.
- Added the standalone Symfony runtime surface: `src/Kernel.php`, `config/bundles.php`, `bin/console`, and `runtime:verify`.
- Closed the first-party Composer dependency/repository graph for Collectioning and Tabling, added explicit local `dev-master` identity pins, and restored `composer.lock` as a versioned application artifact.
- Repaired Locating configuration loading, standalone provider/batch/observability/quota wiring, and the concrete DI cycles discovered by a real Symfony container compile.
- Added actionable redacted gitleaks diagnostics and a narrow allowlist for generated formatter cache and legacy SHA-256 inventory artifacts; the default gitleaks rules remain enabled.
- Materialized the missing repository Semgrep ruleset referenced by the existing security runner.
- `composer validate --strict`: passed.
- Syntax/lint gate: passed.
- `composer run-script cs:check`: passed.
- PHPStan at configured max level: passed with 0 errors.
- `composer run-script runtime:verify`: passed on PHP 8.4.13 / Symfony 8.1.7.
- Full PHPUnit suite: passed, 29 tests / 267 assertions.
- Symfony security suite: passed, 4 tests / 11 assertions.
- Composer vulnerability audit: passed, no vulnerability advisories.
- Importmap audit: not applicable because importmap is not configured.
- Gitleaks: passed after false-positive classification, 53 commits scanned, no leaks found.
- Canon and RC diagnostic validation: passed; RC diagnostic reports no blockers. Existing warning inventory remains explicit rather than being treated as errors.
- Semgrep: passed. The scanner runner now prefilters PHP files for the configured risky primitives, then invokes the strict Semgrep ruleset only on concrete candidates; the final gate scanned 1 candidate with 4 rules and reported 0 findings. The earlier Windows full-tree hangs were isolated to indiscriminate directory scanning and the redundant version preflight.

### Remaining RC tail

1. Stage only owned RC files; exclude pre-existing `.gating/` and `PRODUCT_CAPABILITY_AUDIT.adoc`.
2. Commit and push the current branch.
3. Verify final HEAD/upstream/worktree state and retain the documented Canon019/020 topology migration as a separate follow-up workstream.

### Canon019/020 migration slice: tenant quota contour

- Moved `ArrayTenantConfigRepository`, `InMemoryTenantUsageCounter`, and `RequestTenantContext` from `src/Infrastructure/Location/Tenant/` to `src/Service/Location/Tenant/`.
- Moved `TenantUsageCounterInterface` from `src/InfrastructureInterface/Location/Tenant/` to `src/ServiceInterface/Location/Tenant/`.
- Updated Symfony wiring, service callers, and all affected tests to the new canonical namespaces.
- Active old tenant Infrastructure FQCN references are gone; only regenerated/historical report data can mention the previous locations.
- Structural debt delta for this slice: `Infrastructure` files 64 -> 61; `InfrastructureInterface` files 52 -> 51.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors.
- The service-family warning count moved from 214 to 222 because the migrated implementations now participate in the Service-family audit. This is tracked as naming/family cleanup, not a runtime or migration failure.

### Canon019/020 migration slice: configuration contour

- Moved `Env` from `src/Infrastructure/Location/Config/` to `src/Service/Location/Config/` and updated all active source/test callers.
- Moved `LocatorConfig` from `src/Infrastructure/Provider/Location/Config/` to `src/Service/Provider/Location/Config/`.
- Moved `LocatorConfigInterface` from `src/InfrastructureInterface/Provider/Location/Config/` to `src/ServiceInterface/Provider/Location/Config/`.
- Active old configuration Infrastructure FQCN references are gone.
- Structural debt delta after this slice: `Infrastructure` files 61 -> 59; `InfrastructureInterface` files 51 -> 50.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors.
- Service-family warnings moved from 222 to 227 because the migrated implementations/interfaces now participate in the Service-family audit; tracked separately from structural-root removal.

### Canon019/020 migration slice: Batch contour

- Moved the complete `src/Infrastructure/Batch/Location/` implementation contour into canonical technical roles.
- Batch runtime/services now live under `src/Service/Batch/Location/`; Batch service contracts live under `src/ServiceInterface/Batch/Location/`.
- Reclassified `AddressBatchJobRecord` and `AddressBatchResultRecord` as data objects under `src/Model/Location/Batch/`, with their contracts under `src/ModelInterface/Location/` instead of retaining them as Service types.
- Updated all active source, Symfony config, message-handler, service, and test references. Old Batch Infrastructure FQCNs remain only in historical/generated reports.
- Structural debt delta after this slice: `Infrastructure` files 59 -> 44; `InfrastructureInterface` files 50 -> 37.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors.
- Service-family warnings moved from 227 to 249 after the final Model reclassification (an intermediate all-Service placement reached 253); the remaining warnings are naming/family normalization debt, not structural-root failures.

### Canon019/020 migration slice: provider cache contour

- Moved `src/Infrastructure/Provider/Location/Cache/` to `src/Service/Provider/Location/Cache/` and the matching contracts to `src/ServiceInterface/Provider/Location/Cache/`.
- Preserved the separate `src/Integration/Provider/Location/Cache/` family because it has a different contract and constructor semantics; no cache implementations were merged implicitly.
- Updated all active source and test callers; old provider-cache Infrastructure FQCNs remain only in generated/historical reports.
- Exact structural-root delta for this slice: `Infrastructure` files 44 -> 39; `InfrastructureInterface` files 37 -> 32.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors.
- Service-family warnings are 259 after the slice; these remain naming/family normalization debt rather than structural-root failures.

### Canon019/020 migration slice: live HTTP integration contour

- Moved the active generic `HttpClient` and `NominatimReverseHttpClient` implementations from `src/Infrastructure/Provider/Location/Http/` to `src/Integration/Provider/Location/Http/`.
- Moved the active HTTP contracts `HttpClientInterface`, `ReverseHttpClientInterface`, and `AddressReverseHttpBackendInterface` from `src/InfrastructureInterface/Provider/Location/Http/` to the existing canonical `src/Contract/Location/` root.
- Updated all active service, Symfony DI, gateway/backend, and test callers. The old live HTTP Infrastructure FQCNs have no active references.
- Left `CurlHttpClient`, `FixtureHttpClient`, their local interface, and the legacy HTTP `Kernel` in place for a separate compatibility/dead-code decision rather than relocating them blindly.
- Exact structural-root delta for this slice: `Infrastructure` files 39 -> 37; `InfrastructureInterface` files 32 -> 29.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed after import-order normalization; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors.

### Canon019/020 migration slice: metrics and recorder contour

- Created canonical `src/Recorder/` and `src/RecorderInterface/` role roots and moved `LocationMetricRecorder`, `InMemoryMetricRecorder`, `NullMetricRecorder`, `LocationMetricRecorderInterface`, and `InMemoryMetricRecorderInterface` into them.
- `InMemoryMetricRecorder` now explicitly implements its named `InMemoryMetricRecorderInterface` in addition to the shared metric recorder contract and snapshot provider contract.
- Moved non-recorder `BudgetTelemetry` and `HealthMetric` pairs into existing `Service/ServiceInterface` provider-location roles instead of keeping them under the Recorder root.
- Updated Symfony DI, metric backends, service decorators/providers, and tests to the canonical recorder contracts.
- Exact structural-root delta for this slice: `Infrastructure` files 37 -> 32; `InfrastructureInterface` files 29 -> 25.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors (service-family warnings 263).

### Canon019/020 migration slice: observability deduplication

- Retired duplicate Infrastructure copies of `LogEvent` and `TracePropagator`; canonical Service implementations already existed and were functionally equivalent.
- Retired the duplicate Infrastructure `LogEventInterface`; canonical `ServiceInterface\\Provider\\Location\\Runtime\\Observability\\LogEventInterface` already exists and the Service `LogEvent` now implements it explicitly.
- Moved `TracePropagatorInterface` into the mirrored `ServiceInterface\\Observability\\Location` tree and rebound the canonical Service implementation to it.
- Verified that the four retired Infrastructure/InfrastructureInterface FQCNs have no active references.
- Exact structural-root delta for this slice: `Infrastructure` files 32 -> 30; `InfrastructureInterface` files 25 -> 23.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors. Service-family warnings improved 263 -> 262 and potentially non-canonical names improved 328 -> 325.

### Canon019/020 migration slice: queue, resilience, and rate-limit contours

- Moved `Queue`, `Resilience`, and `RateLimit` implementation families from `src/Infrastructure/Provider/Location/` into mirrored `src/Service/Provider/Location/` technical-role paths.
- Moved their interfaces from `src/InfrastructureInterface/Provider/Location/` into matching `src/ServiceInterface/Provider/Location/` paths.
- Updated all active source/config/test references via exact namespace-prefix migration. Old FQCN matches remain only in generated reports and historical Console-MCP logs.
- Exact structural-root delta for this slice: `Infrastructure` files 30 -> 23; `InfrastructureInterface` files 23 -> 17.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed after import-order normalization; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors. Service-family warnings are 277 after making these service responsibilities visible to the family audit.

### Canon019/020 migration slice: backend, gateway, and store contours

- Moved 14 backend/gateway/store implementations from `src/Infrastructure/Provider/Location/` into the canonical `src/Service/Provider/Location/` role tree.
- Moved 12 paired interfaces from InfrastructureInterface Backend/Gateway/Store buckets into the mirrored `src/ServiceInterface/Provider/Location/` tree.
- Moved standalone `MetricSnapshotProviderInterface` to `src/Contract/Location/` because it is a recorder capability contract rather than a paired Service interface.
- Updated namespaces and 45 active source/config/test caller files through an exact symbol map; no broad Infrastructure prefix replacement was used.
- Exact structural-root delta for this slice: `Infrastructure` files 23 -> 9; `InfrastructureInterface` files 17 -> 4.
- Verification: standalone runtime passed; PHPStan passed with 0 errors; CS check passed after import-order normalization; full PHPUnit passed with 29 tests / 267 assertions; canon scripts passed with 0 errors. Service-family warnings are 296 after making these responsibilities visible to the family audit.

### Canon019/020 migration completion: final Infrastructure retirement

- Retired the remaining dead legacy Infrastructure-only surfaces: `TracingLocator`, the legacy HTTP client trio and HTTP `Kernel`, JSONL reader/writer helpers, the duplicate `ProviderCostCatalog`, and the orphan `LoggerInterface`.
- Moved active `ApiKeyAuth` into `Service/Provider/Location/Security` and updated its security fixture caller.
- Moved `AddressBatchJobRepositoryInterface` and `AddressBatchResultStorageInterface` into the mirrored `ServiceInterface/Batch/Location` tree and updated their backend consumers.
- Moved the active `ProviderCostCatalogInterface` into `ServiceInterface/Provider/Location`; the duplicate Infrastructure implementation was retired because `ProviderCostCatalogService` is behaviorally equivalent and is the configured runtime implementation.
- Updated LC-17 canon tooling so the retired legacy HTTP Kernel is forbidden and the canonical Symfony `src/Kernel.php` is required instead of checking obsolete manual service imports.
- Final structural-root result: `src/Infrastructure` declarations 9 -> 0 and `src/InfrastructureInterface` declarations 4 -> 0. Overall migration baseline: 64 -> 0 and 52 -> 0.
- Final verification at 0/0: standalone runtime passed; PHPStan passed with 0 errors; CS check passed; full PHPUnit passed with 29 tests / 267 assertions; canon and canon:all passed; RC validator returned `rc_diagnostic_green` with no blockers. The remaining structure-audit warning is naming-only (`316` potentially non-canonical names), and the RC canon scanner still reports one documentation TODO marker in `docs/location-r8-discovery-loop.md`.

### LC-07 service-family audit calibration

- Corrected the LC-07 Location-prefix heuristic so a Service already scoped under a `/Location/` path is not warned merely because its class name does not repeat the `Location` prefix.
- Added `location_context` evidence to the generated CSV/report rows.
- Aligned LC-07 accepted service-form suffixes with forms already recognized by LC-14 (`Aggregator`, `Builder`, `Filter`, `Handler`, `Hydrator`, `Planner`, `Reader`, `Selector`, `Strategy`, `Writer`).
- Service-family warnings dropped from 299 to 120 with 0 errors and no production API rename. Exact remaining categories: 67 suffix advisories, 52 missing mirrored-interface advisories, and 1 Location-prefix advisory (`src/Service/AddressPipeline.php`).
- The remaining top-level `AddressPipeline` was not renamed or retired because it uses a distinct public contract/model family documented in README; handling it requires an explicit API compatibility decision rather than warning-driven churn.
- Verification: `canon:service-family`, full `canon`, and `cs:check` pass.

### Worktree integration and Gating dependency

- Preserved the `gating/gate` dependency integration as a real consumer capability: development Composer uses a symlinked `../Gating` path repository with explicit `dev-master` identity, production Composer uses the Gating VCS repository, and the lock file contains the resolved package.
- Installed the current lock successfully; `gating/gate` resolves from `../Gating` at `dev-master` and Composer validation with lock checking passes.
- Added an explicit `composer gate` diagnostic command. The current Gating run is intentionally not part of blocking `composer quality` yet because Locating does not have a consumer profile and the full cross-canon gate still exposes known architecture/naming/profile debt beyond this worktree integration pass.
- `composer quality` remains the blocking baseline (`cs:check`, `stan`, `test`) and passed after integration: CS clean, PHPStan 0 errors, PHPUnit 29 tests / 267 assertions.
- Removed an accidental full Gating repository copy from consumer `.gating/`; the tracked `.gating/README.md` remains the artifact-only surface and executable policy continues to come from the Composer package.
- Preserved `PRODUCT_CAPABILITY_AUDIT.adoc` as a product-boundary/capability planning artifact rather than discarding it as generated noise.

### Canon006 service-family calibration and stale lint-tail repair

- Re-read the authoritative Canonization rules `Canon001TechnicalRoleFirstRule`, `Canon002InterfaceTreeMirrorsImplementationRule`, and `Canon006OneDominantTechnicalRoleRule`, plus the current Gating Canon002/Canon006 executable mirrors.
- Calibrated LC-07 away from an arbitrary allowlist of acceptable Service suffixes. The audit now reports concrete dominant-role conflicts and mixed-role suffixes aligned with Canon006, while interface-tree mirroring remains the responsibility of Gating Canon002 instead of being duplicated as a local warning heuristic.
- Canon mapping for this slice: Canon001 => technical role is the first semantic tree; Canon002 => typed interface mirroring is enforced centrally by Gating; Canon006 => first-class role suffixes must not be hidden below `Service/` and mixed role names are reportable conflicts.
- Market/enterprise baseline for the Locating responsibility remains provider-neutral geocoding orchestration with explicit quota/rate-limit handling, retry/backoff/jitter, storage/cache-policy compliance, stable provider/place identity, observability, and regional consistency.
- Verified the current worktree baseline before mutation: branch `env/locating-l2`, HEAD `f34a3a7af1f35db2588e67082330e630f97a337b`, upstream synchronized, with one pre-existing modified file `tools/canon/location-service-family-audit.php`.
- Found and removed a stale Composer lint entry for retired `src/Infrastructure/Provider/Location/Http/Kernel.php`; the file is absent after the completed Infrastructure retirement and retaining the lint entry made the declared lint gate internally inconsistent.
- RC-critical scope for this pass: finish the LC-07 canon calibration, remove stale gate references, re-run syntax/canon/quality/runtime checks that are executable in the current Console MCP capability envelope, then commit/push only the owned Locating changes.
- Growth remains separate: provider policy hardening, richer diagnostics/failure taxonomy, and capability-discovery improvements are post-RC unless a current gate exposes a correctness defect.

- CI release-readiness repair: the primary workflow cache identity is now PHP 8.4, and `.github/workflows/locator-ci-slo-gate.yml` now executes PHP 8.4 (was 8.2) with matching PHP 8.4 cache keys, consistent with the package's PHP `^8.4` platform.
- Verification after the repairs: `composer validate --strict --check-lock` passed; changed-PHP syntax passed; full declared `composer lint` passed; PHPStan (`stan`) passed with 0 errors; `cs:check` passed; local `canon` passed with LC-07 at 205 Service / 192 ServiceInterface files, 33 warnings and 0 errors; standalone Symfony runtime verification passed on PHP 8.4.13 / Symfony 8.1.7; Symfony security tests passed with 4 tests / 11 assertions.
- The full local PHPUnit `test` command could not be captured through the synchronous Console MCP wrapper because that wrapper timed out before returning a terminal result; this pass therefore does not claim a fresh full-suite local result.
- The central `composer gate` diagnostic remains non-green and confirms the previously documented broader consumer-profile/canonical backlog. Current findings include missing profile values plus pre-existing Canon001/002/004/006/011/018/019/020 findings. Concrete tracked examples include ServiceInterface path drift and first-class Factory/Policy/Provider/Repository roles still under Service/Integration. This diagnostic debt is not represented as green and is not hidden by the local LC canon result.
- The central Gating failure is broader than this bounded RC-tail and requires a separate semantic role-migration/profile-normalization workstream rather than an unreviewed bulk rename. The current integration slice remains limited to LC-07 audit correctness, stale lint cleanup, and CI runtime consistency.

- Git integration: signed commit `1926d491683a2d174bf1c23d875ceabc76b7ac91` (`chore: align Locating RC canon and CI`) was pushed to `origin/env/locating-l2`; post-push worktree is clean and local/upstream are synchronized.
- GitHub Actions for that commit reproduced the same runner-level failure pattern already present on the immediately preceding `f34a3a7a` and earlier pushes: both workflows fail their initial `lint` job within seconds with an empty step list and no retrievable job log, and all dependent jobs are skipped. This is pre-existing Actions execution infrastructure evidence, not a current-diff test failure; a fresh remote full-suite result is therefore unavailable.
- Existing PR #27 is open but GitHub reports `CONFLICTING`. A guarded rebase onto current `origin/master` was attempted only after confirming a clean/synchronized worktree, but the first of 28 historical commits produced widespread rename/delete conflicts across legacy architecture. The rebase was immediately aborted rather than selecting ours/theirs and risking resurrection or loss of legacy surfaces. The branch returned to clean synchronized HEAD `1926d491...`.
- PR merge is therefore a genuine integration blocker for the current historical branch. Safe resolution requires integrating the bounded current delta onto a fresh master-derived branch/PR or an explicit semantic reconciliation of the 28-commit divergent history; bulk conflict resolution is not safe.

- Canon011 hardening pass: removed silent-failure behavior from `TryFallbackLocator` and `Hedger`, preserving secondary failure as the exception chain while retaining primary failure context in the message when both attempts fail.
- Added focused regression coverage in `tests/Locator/HedgerFailureTest.php` and `tests/Locator/TryFallbackLocatorFailureTest.php`.
- Completed the remaining Canon011 warning review: `RedisCache` now uses explicit JSON error-state handling instead of exception swallowing, and `IpAuthzPolicy` validates CIDR masks explicitly rather than catch-all fallback.
- Central Gating now reports `canon.011.no_silent_failure` as PASSED: no known silent-failure patterns detected.
- PHP syntax passed for all six changed PHP files and PHPStan passed with 0 errors after test typing was corrected.
- `cs:check` could not be re-executed in this pass because both gate-runner and Composer-script wrappers returned Console MCP internal errors; this is recorded as tooling limitation rather than represented as a green result.
- Parallel licensing changes (`composer.json`, `LICENSE`, `NOTICE`) were detected during the pass and intentionally excluded from all Canon011 edits, staging, and commit scope.
- Licensing follow-up reviewed the previously parallel changes as a separate repository-value slice: adopted PolyForm Noncommercial 1.0.0, aligned both `composer.json` and `composer.prod.json`, added the canonical license text and a `Required Notice:` matching the repository's established `Oleksandr Tishchenko / Marketing America Corp` ownership convention. `composer validate --strict --check-lock` passed and `composer.prod.json` parsed as valid JSON.
- Canon002 mirror pass: retired the stale `ServiceInterface/Location/Batch/AddressBatchMessageBusInterface` duplicate into legacy report material, consolidated the batch message model onto `AddressBatchMessageInterface`, and migrated backend/test consumers to the canonical `ServiceInterface/Batch/Location/AddressBatchMessageBusInterface`.
- Moved `LogEventInterface`, `RetentionPolicyInterface`, and `RetentionSweeperInterface` to mirrored `ServiceInterface/Observability/Location` and `ServiceInterface/Privacy/Location` paths and updated implementation imports.
- Consolidated retention contracts by making `RetentionPolicy` implement both the existing read-only `RetentionInterface` and the canonical `RetentionPolicyInterface`; added explicit TTL override behavior and regression coverage for default/override/sweeper integration.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, and central Gating now reports `canon.002.interface_tree_mirror` as PASSED. A full `composer test` invocation exceeded the orchestration timeout, so no fresh full-suite pass is claimed for this slice.
- Canon019 topology cleanup: inspected normative Canon019/020 text and confirmed `src/Infrastructure/` is hard-prohibited as a competing layer root. The repository root existed only because of tracked `src/Infrastructure/Provider/Location/.gitkeep`; no active `App\\Locating\\Infrastructure` declarations were found. The directory contents were quarantined locally under ignored `var/cache` before removing the tracked placeholder. Central Gating now reports `canon.019.no_alternative_layer_taxonomy` as PASSED.
- Canon006/020 Factory pilot: migrated `LocationResultFactory` from `Service/Address/Location` to `Factory/Address/Location` and its typed contract from `ServiceInterface/Address/Location` to the mirrored `FactoryInterface/Address/Location` tree. Updated DI wiring, provider consumers, regression tests, and the LC-08 path audit.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed including LC-08, central Gating kept Canon002/007/011/019 green, and `LocationResultFactory` disappeared from both Canon006 and Canon020 findings. This validates the paired Factory/FactoryInterface migration pattern for remaining factory-role classes.
- Canon006/020 Factory continuation: migrated `AddressBatchJobFactory` from `Service/Batch/Location` to `Factory/Batch/Location` and `AddressBatchJobFactoryInterface` to the mirrored `FactoryInterface/Batch/Location` tree. Updated `AddressBatchJobStore`, DI wiring, composer lint paths, regression test imports, and the LC-10 path audit.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed with LC-10 green and service-family warnings reduced to 31, and central Gating kept Canon002/007/011/019 green while removing `AddressBatchJobFactory` from Canon006 and Canon020 findings.
- Canon006/020 Factory continuation: migrated `AddressResultFactory` from `Service/Batch/Location` to `Factory/Batch/Location` and `AddressResultFactoryInterface` to the mirrored `FactoryInterface/Batch/Location` tree. Updated `AddressBatchResultWriter`, DI wiring, and regression test imports.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed with service-family warnings reduced to 30, and central Gating kept Canon002/007/011/019 green while removing `AddressResultFactory` from Canon006 and Canon020 findings.
- Canon006/020 Factory continuation: migrated `LocationViewFactory` from `Service/Http/Location` to `Factory/Http/Location` and `LocationViewFactoryInterface` to the mirrored `FactoryInterface/Http/Location` tree. Updated HTTP service consumers, DI wiring, HTTP service tests, and the LC-09 path audit.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed with LC-09 green and service-family warnings reduced to 29, and central Gating kept Canon002/007/011/019 green while removing `LocationViewFactory` from Canon006 and Canon020 findings.
- Canon006/020 Factory completion: migrated standalone `RedisFactory` from `Integration/Provider/Location/Cache` to `Factory/Provider/Location/Cache`. No production consumers or typed interface were present, so no runtime rewiring was required.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed, and central Gating removed `RedisFactory` from both Canon006 and Canon020 while keeping Canon002/007/011/019 green. The currently reported Factory-role violations are now cleared.
- Canon006/020 Provider continuation: migrated isolated integration providers `FallbackProvider`, `MockProvider`, `NominatimProvider`, and `PhotonProvider` from `Integration/Provider/Location/Provider` to technical-role-first `Provider/Location/Integration`, preserving their shared provider contracts and integration context without consumer rewiring.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed, and central Gating removed all four integration-provider findings from Canon006/020 while keeping Canon002/007/011/019 green; Canon020 is now down to 7 reported typed-role mismatches.
- Canon006/020 Provider continuation: migrated `AddressReverseProvider` from `Service/Provider/Location` to `Provider/Location` and `AddressReverseProviderInterface` to `ProviderInterface/Location`. Updated capability/orchestration consumers, DI wiring, regression tests, composer lint path, LC-12 provider audit, and LC-24 reverse-path guard.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed including LC-12 and LC-24, and central Gating kept Canon002/007/011/019 green while removing `AddressReverseProvider` from Canon006/020; Canon020 is now down to 6 typed-role mismatches.
- Canon006/020 Provider continuation: migrated `AddressSuggestionProvider` from `Service/Provider/Location` to `Provider/Location` and `AddressSuggestionProviderInterface` to `ProviderInterface/Location`. Updated capability/backend/orchestration consumers, DI wiring, regression tests, composer lint path, and LC-12 provider audit.
- Verification: changed-file PHP syntax passed, PHPStan passed with 0 errors, local `canon` passed with service-family warnings reduced to 27, and central Gating kept Canon002/007/011/019 green while removing `AddressSuggestionProvider` from Canon006/020; Canon020 is now down to 5 typed-role mismatches.
- Canon006/020 Provider continuation: migrated `OrderedAddressReverseProvider` and `OrderedAddressSuggestionProvider` from `Service/Provider/Location` to `Provider/Location`, preserving their already-migrated `ProviderInterface/Location` contracts. Updated DI imports, tests, Composer lint paths, and LC-12 so the local provider-path guard recognizes the canonical technical-role-first root.
- Verification: changed-file PHP syntax had already passed, PHPStan had already passed with 0 errors, and local `canon` including LC-12 had already passed before the interrupted central-gate attempt. Fresh central `composer gate` confirmed Canon002/007/011/019 remain PASSED, removed both Ordered providers from Canon006 and Canon020, and reduced Canon020 from 5 to 3 remaining typed-role mismatches (`AddressReverseResultNormalizer`, `AddressNormalizer`, `AddressBatchMessageHandler`). The central gate remains non-green only because broader pre-existing Canon001/004/006/018/020 debt is still present; no green RC claim is made.
- Canon020 Normalizer continuation: moved `AddressReverseResultNormalizer` from `Service/Provider/Location` to `Normalizer/Provider/Location` and its typed contract from `ServiceInterface/Provider/Location` to the mirrored `NormalizerInterface/Provider/Location` tree. Updated DI, `OrderedAddressReverseProvider`, tests, Composer lint paths, and LC-12 namespace/declaration validation.
- Verification: all changed/new PHP files pass syntax; PHPStan passes with 0 errors; local `composer canon` passes with LC-12 green and service-family warnings at 25; `git diff --check` passes. The current central `composer gate` executable has changed contract since the previous slice: it now requires an explicit component profile, no Locating profile exists in the current Gating distribution, and it emits aggregated rules instead of Canon000-031. Under the current central run, `layer.typed_class_location` no longer reports `AddressReverseResultNormalizer`; its remaining failures are unrelated pre-existing typed-role classes. This profile/tooling drift is recorded explicitly and is not represented as the old Canon002/007/011/019/020 result set.
- Canon020 Normalizer continuation: moved `AddressNormalizer` from `Service/Address/Location` to `Normalizer/Address/Location` and `AddressNormalizerInterface` to the mirrored `NormalizerInterface/Address/Location` tree. Updated `AddressPipeline`, DI wiring, focused tests, and LC-08 so the local address-path guard recognizes the technical-role-first Normalizer roots and explicitly retires the old Service paths.
- Verification: changed/new PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes with LC-08 green and service-family warnings reduced to 25 across 195 services / 183 interfaces; `cs:check` passes. Current central `composer gate` still lacks a Locating component profile, but `layer.typed_class_location` does not report `AddressNormalizer`; its remaining typed-role failures are `LogEvent` and `ArrayTenantConfigRepository`. Broader gate failures remain pre-existing profile/terminology/mutation-firewall debt and are not represented as slice regressions.
- Canon020 Handler completion: moved `AddressBatchMessageHandler` from `MessageHandler/Batch/Location` to `Handler/Batch/Location` and its typed contract from `MessageHandlerInterface/Batch/Location` to mirrored `HandlerInterface/Batch/Location`. Updated Symfony DI, `InMemoryAddressBatchMessageBus`, all active App-level tests/consumers found by Git grep, and LC-10; the old App-level MessageHandler FQCNs are no longer referenced.
- Verification: changed/new PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes with LC-10 green; current central `composer gate` no longer reports `AddressBatchMessageHandler` in `layer.typed_class_location`; `cs:check` passes with 0 fixable files. This exhausts the previously reported three-item Canon020 typed-role list (`AddressReverseResultNormalizer`, `AddressNormalizer`, `AddressBatchMessageHandler`) while broader Canon006/profile/terminology debt remains.
- Canon006 Repository continuation: moved `ArrayTenantConfigRepository` from `Service/Location/Tenant` to `Repository/Location/Tenant` and moved `TenantConfigRepositoryInterface` to the mirrored `RepositoryInterface/Location/Tenant` tree. Updated `AddressQuotaGuard`, Symfony DI, focused tenant/quota tests, and all active contract consumers. `TenantLimitInterface` remains in its existing service-interface role and is imported by the repository contract.
- Verification: changed/new PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduced from 25 to 24 (194 services / 182 service interfaces); current central `composer gate` no longer reports `ArrayTenantConfigRepository` in `layer.typed_class_location` and inventories one repository file; `cs:check` passes with 0 fixable files. Remaining current central typed-role findings are the two `LogEvent` classes, which require separate semantic reconciliation rather than a blind move.
- Canon006 semantic role repair: reconciled two duplicate `LogEvent` implementations. `ReadModel/Observability/Location/LogEvent` was behaviorally identical to the service implementation and had no active consumers, so it was retired. The retained behavior was renamed from `LogEvent` to `LogEventSerializer` and moved from `Service/Observability/Location` to `Serializer/Observability/Location`; its contract became `SerializerInterface/Observability/Location/LogEventSerializerInterface`. The `toJson()` behavior, redaction, trace/span enrichment, and JSON encoding semantics are unchanged.
- Verification: old Service/ServiceInterface LogEvent FQCNs have no active references; new serializer/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes (595 PHP files, 24 service-family warnings, 315 potentially non-canonical names); current central `layer.typed_class_location` is now fully PASSED with no remaining typed-role findings; `cs:check` passes with 0 fixable files. Central gate still fails only on separate terminology/profile/mutation-firewall debt.
- Canon006 Policy continuation: moved `RetentionPolicy` from `Service/Privacy/Location` to `Policy/Privacy/Location` and moved `RetentionPolicyInterface` to the mirrored `PolicyInterface/Privacy/Location` tree. Updated `RetentionSweeper`, its interface, `ErasureJob`, and focused retention tests. The separate runtime `RetentionInterface` remains in place and continues to be implemented by the policy.
- Verification: changed/new PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and LC-07 service-family warnings reduce from 24 to 23 (192 services / 180 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Broader central failures remain limited to separate terminology/profile/mutation-firewall debt.
- Canon006 Policy continuation: moved isolated `CacheTtlPolicy` from `Service/Provider/Location/Cache` to `Policy/Provider/Location/Cache` and moved `CacheTtlPolicyInterface` to the mirrored `PolicyInterface/Provider/Location/Cache` tree. No active runtime consumers were present, so no behavioral rewiring was required.
- Verification: new policy/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and LC-07 service-family warnings reduce from 23 to 22 (191 services / 179 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files.
- Canon006 Policy continuation: moved `AdaptiveTtlPolicy` from `Integration/Provider/Location/Cache` to `Policy/Provider/Location/Cache` and updated its sole `AdaptiveMultiCachedLocator` consumer; behavior is unchanged and the remaining non-English inline comment was normalized to English. During this slice, parallel in-scope changes appeared for `CostAwareAddressReverseSourceCostPolicy` and `CostAwareAddressSuggestionSourceCostPolicy` plus their cost-policy interfaces. Those changes were preserved, inspected, and completed under the same bounded Policy role cluster rather than discarded: implementations now live under `Policy/Provider/Location`, interfaces under mirrored `PolicyInterface/Provider/Location`, and config/order/test/LC-12 references are aligned.
- Verification: all new Policy/PolicyInterface PHP files pass syntax; PHPStan passes with 0 errors after the parallel cost-policy slice reached a stable state; local `composer canon` passes including LC-12 and LC-07 warnings reduce from 22 to 20 (189 services / 177 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. The earlier transient PHPStan/LC-12 failures were captured while the parallel cost-policy move was only partially applied and are not the final acceptance state.
- Canon006 provider cost-policy continuation: moved `CostAwareAddressReverseSourceCostPolicy` and `CostAwareAddressSuggestionSourceCostPolicy` from `Service/Provider/Location` to `Policy/Provider/Location`, with `AddressReverseSourceCostPolicyInterface` and `AddressSuggestionSourceCostPolicyInterface` mirrored under `PolicyInterface/Provider/Location`. Updated source-order consumers, Symfony DI, focused tests, Composer lint paths, and LC-12 policy-root recognition. Behavior and provider-cost signal semantics are unchanged.
- Verification: all owned changed/new PHP files pass syntax; PHPStan passes with 0 errors; local `composer canon` passes with LC-12 green and service-family warnings reduced from 22 to 20 (189 services / 177 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 adaptive TTL policy continuation: moved `AdaptiveTtlPolicy` from `Integration/Provider/Location/Cache` to `Policy/Provider/Location/Cache` and updated its only active consumer, `AdaptiveMultiCachedLocator`, to the policy namespace. Runtime TTL decision behavior is unchanged.
- Verification: the moved policy and decorator pass PHP syntax; the full worktree passes PHPStan with 0 errors, local `composer canon`, current central `layer.typed_class_location`, and `cs:check`. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 provider health-policy continuation: moved `HealthAwareAddressReverseSourceHealthPolicy` and `HealthAwareAddressSuggestionSourceHealthPolicy` from `Service/Provider/Location` to `Policy/Provider/Location`, with `AddressReverseSourceHealthPolicyInterface` and `AddressSuggestionSourceHealthPolicyInterface` mirrored under `PolicyInterface/Provider/Location`. Updated source-order consumers, Symfony DI, focused policy tests, Composer lint paths, and LC-12 paths. Health scoring behavior and provider-health signal semantics are unchanged.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes with LC-12 green and service-family warnings reduced from 20 to 18 (187 services / 175 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 provider quota-policy continuation: moved `QuotaAwareAddressReverseSourceQuotaPolicy` and `QuotaAwareAddressSuggestionSourceQuotaPolicy` from `Service/Provider/Location` to `Policy/Provider/Location`, with `AddressReverseSourceQuotaPolicyInterface` and `AddressSuggestionSourceQuotaPolicyInterface` mirrored under `PolicyInterface/Provider/Location`. Updated source-order consumers, Symfony DI, focused policy tests, Composer lint paths, and LC-12 paths. Quota decision behavior and provider-quota signal semantics are unchanged.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes with LC-12 green and service-family warnings reduced from 18 to 16 (185 services / 173 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime resilience continuation: moved `RetryPolicy` from `Service/Provider/Location/Runtime/Resilience` to `Policy/Provider/Location/Runtime/Resilience` and moved `RetryPolicyInterface` to mirrored `PolicyInterface/...`. Updated `RouterOrchestrator`, the deprecated model wrapper, and focused retry tests while preserving retry/backoff behavior and the compatibility wrapper.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 16 to 15 (184 services / 172 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime resilience continuation: moved `SlaPolicy` from `Service/Provider/Location/Runtime/Resilience` to `Policy/Provider/Location/Runtime/Resilience` and moved `SlaPolicyInterface` to mirrored `PolicyInterface/...`. Updated `FailoverPlanner`, `AdaptiveOrdering`, and `RouterOrchestrator`; SLA weighting semantics are unchanged.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 15 to 14 (183 services / 171 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime resilience continuation: moved isolated `CircuitTuningPolicy` from `Service/Provider/Location/Runtime/Resilience` to `Policy/Provider/Location/Runtime/Resilience` and moved `CircuitTuningPolicyInterface` to mirrored `PolicyInterface/...`. No active runtime consumers were present, so no behavioral rewiring was required.
- Verification: moved policy/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 14 to 13 (182 services / 170 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime resilience continuation: moved isolated `HedgePolicy` from `Service/Provider/Location/Runtime/Resilience` to `Policy/Provider/Location/Runtime/Resilience` and moved `HedgePolicyInterface` to mirrored `PolicyInterface/...`. No active runtime consumers were present; hedge-delay behavior is unchanged.
- Verification: moved policy/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 13 to 12 (181 services / 169 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime resilience continuation: moved isolated `RegionTimeoutPolicy` from `Service/Provider/Location/Runtime/Resilience` to `Policy/Provider/Location/Runtime/Resilience` and moved `RegionTimeoutPolicyInterface` to mirrored `PolicyInterface/...`. No active runtime consumers were present; timeout lookup behavior is unchanged.
- Verification: moved policy/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 12 to 11 (180 services / 168 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime experiment continuation: moved `BanditPolicy` from `Service/Provider/Location/Runtime/Experiment` to `Policy/Provider/Location/Runtime/Experiment` and moved `BanditPolicyInterface` to mirrored `PolicyInterface/...`. Updated `ProviderOrderService` and `ProviderOrderInterface`; selection/update semantics are unchanged.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 11 to 10 (179 services / 167 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime geo continuation: moved isolated `GeoFencePolicy` from `Service/Provider/Location/Runtime/Geo` to `Policy/Provider/Location/Runtime/Geo` and moved `GeoFencePolicyInterface` to mirrored `PolicyInterface/...`. No active runtime consumers were present; geofence decision/allow semantics are unchanged.
- Verification: moved policy/interface syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 10 to 9 (178 services / 166 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
- Canon006 runtime routing continuation: moved `CostAwarePolicy` from `Service/Provider/Location/Runtime/Routing` to `Policy/Provider/Location/Runtime/Routing` and moved `CostAwarePolicyInterface` to mirrored `PolicyInterface/...`. Updated `AdaptiveOrdering`; cost-aware score semantics are unchanged.
- Verification: owned PHP syntax passes; PHPStan passes with 0 errors; local `composer canon` passes and service-family warnings reduce from 9 to 8 (177 services / 165 service interfaces); current central `layer.typed_class_location` remains PASSED; `cs:check` passes with 0 fixable files. Central gate remains non-green only on separate terminology/profile/mutation-firewall debt.
