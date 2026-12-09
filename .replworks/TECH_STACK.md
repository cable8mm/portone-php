# TECH_STACK.md

## 1. Languages / runtimes / frameworks / libraries

- Language: PHP.
- PHP version constraint: ^8.2.
- CI PHP versions: 8.2, 8.3, 8.4, 8.5.
- Run method: interpreted. No compile step.
- Module system: Composer autoload, PSR-4.
- Root PHP namespace: Cable8mm\\PortonePhp.
- Package manager: Composer.
- Lockfile: composer.lock. MUST NOT be committed.
- Package name: cable8mm/portone-php.
- Vendor: cable8mm.
- License: MIT.
- Web framework: none. Pure PHP.
- Runtime dependency: PHP extension ext-curl, any version.
- Runtime dependency: PHP extension ext-json, any version.
- Runtime dependency: guzzlehttp/guzzle, ^7.8.2 or ^8.0.
- HTTP transport: Guzzle HTTP client.
- Async HTTP transport: Guzzle asynchronous requests and promises.
- Webhook signature computation: PHP built-in hash functions. No library.
- Dev dependency: vlucas/phpdotenv ^5.6.
- CLI argument parser library: none.
- Dev dependency: phpunit/phpunit ^11.0.
- Dev dependency: laravel/pint ^1.29.
- Reference implementation for stack conventions: Stripe PHP SDK.
- API contract source: the PortOne V2 OpenAPI document at https://developers.portone.io/api/schema/v2/openapi.json.
- OpenAPI contract snapshots MUST be stored under tests/fixtures with their source URL and retrieval date recorded by the contract tool.
- API documentation generator: Doctum, run in GitHub Actions by sudo-bot/action-doctum. Not a Composer dependency.
- Changelog updater: stefanzweifel/changelog-updater-action in GitHub Actions.

## 2. Framework- or tool-mandated paths and file names only

- composer.json (project root).
- vendor/ (Composer install directory). MUST be git-ignored.
- phpunit.xml.dist (PHPUnit configuration).
- pint.json (Pint configuration, only for a non-default rule or for excluding generated directories such as build/ and cache/).
- .github/workflows/ (GitHub Actions workflow files).
- doctum.php (Doctum configuration).
- CHANGELOG.md (updated by the changelog updater).
- .gitignore.

## 3. Coding conventions specific to the chosen stack

- Code MUST run on every PHP version in the CI PHP versions list.
- Code MUST NOT use syntax or built-in features introduced after PHP 8.2.
- PHP files MUST follow PSR-4: one class per file, file name equals class name.
- Code MUST be formatted by laravel/pint with its default preset.
- composer.json MUST declare "php": "^8.2" under require.
- composer.json MUST declare ext-curl and ext-json under require.
- composer.json MUST declare guzzlehttp/guzzle under require.
- composer.json MUST declare phpunit/phpunit and laravel/pint under require-dev.
- composer.json MUST declare the PSR-4 autoload mapping.
- composer.json MUST NOT contain a "version" field.

## 4. Testing rules

- Test tool: PHPUnit ^11.0.
- Test classes MUST have the suffix Test.
- Test files MUST have the suffix Test.php.
- Test metadata MUST use PHPUnit attributes.
- Test metadata MUST NOT use docblock annotations.
- Format check command: composer lint.
- Test command: composer test.
- OpenAPI operation contract check command: composer openapi:check.
- OpenAPI signature contract check command: composer openapi:signatures.

## 5. Configuration rules

- Config file format: none.
- The library MUST NOT read environment variables.
- Only the development-only E2E runner MUST load `.env`, with vlucas/phpdotenv.
- Environment variable for the samples: PORTONE_API_SECRET.
- Environment variable for the samples: PORTONE_WEBHOOK_SECRET.
- Samples MUST read secrets from process environment variables.
- vlucas/phpdotenv MUST remain a development-only dependency and MUST NOT be
  used by the library classes or production package runtime.

## 6. Build, packaging, and release rules

- Distribution target: Packagist.
- CI system: GitHub Actions.
- Build step: none.
- Release tag format: vx.y.z.
- Version scheme: semver.
- A release MUST be made by pushing a tag in the vx.y.z format.
- Each CI run MUST execute the format check, the test command, and both OpenAPI contract check commands on every PHP version in the CI PHP versions list.
- A scheduled GitHub Actions workflow MUST compare the committed OpenAPI snapshot with the official OpenAPI document every week and open an issue when they differ.
- On each GitHub release, GitHub Actions MUST publish the Doctum API documentation to GitHub Pages.
- On each published GitHub release, GitHub Actions MUST update CHANGELOG.md on the release target branch.

## 7. Security rules tied to the chosen stack

- Secrets MUST NOT be committed to the repository.
- Secrets MUST NOT appear in test fixtures or samples as literal real values.
- cURL options MUST NOT disable TLS peer or host verification.
- Webhook signature comparison MUST use hash_equals.

## 8. Non-goals

- Web frameworks of any kind.
- Laravel HTTP client or any framework-specific HTTP client.
- Static analysis tools.
- Code coverage tools and thresholds.
- Production configuration parser libraries.
- CLI argument parser libraries.
- Dotenv libraries in the library runtime.
