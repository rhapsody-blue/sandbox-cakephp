# Agent guidance

## Documentation maintenance

- Keep `README.md` (how to run things) and this file (how the code is organized and why) in sync with the code. Update them in the same change that makes them stale.

## Project overview

A task management demo that will have the same CRUD features as `sandbox-rails-hotwire`, `sandbox-rails-vuejs-inertia`, `sandbox-nextjs`, and `sandbox-bun-hono-react-router`, built the CakePHP way: server-rendered PHP templates, FormHelper/HtmlHelper, Tailwind CSS (standalone CLI, no Node.js), and PostgreSQL. `sandbox-rails-hotwire` is the closest reference (also server-rendered), so port its behavior, wording, and test cases.

Out of scope for this sandbox: authentication and authorization, structured (JSON) logging, E2E tests, Git hooks, a dev container, and a production Dockerfile. Do not add them unless asked.

## Runtime and dependencies

- PHP 8.5 and CakePHP 5.4 (the `cakephp/app` skeleton). The host PHP is not used: run everything through Docker Compose (`docker compose run --rm app ...`).
- Composer packages are installed into the `vendor` named volume. After editing `composer.json`, run `docker compose run --rm app composer install`.
- `Dockerfile.dev` is the development and test image: `php:8.5-cli` with `intl`, `pdo_pgsql`, and `zip`, Composer, and the Tailwind CSS standalone CLI (version pinned in `TAILWINDCSS_VERSION`).
- The `app` service runs `bin/setup`: `composer install`, `bin/cake migrations migrate`, a one-off Tailwind build, then `exec bin/cake server -H 0.0.0.0 -p 8765` (PHP's built-in server). `bin/setup --skip-server` stops before the server.
- The `css` service runs `tailwindcss --watch=always` (`always` keeps watching without a TTY on stdin). Input `resources/css/app.css`, output `webroot/css/app.css` (git-ignored).
- `composer install` runs `App\Console\Installer::postInstall`, which creates `config/app_local.php` from `config/app_local.example.php` with a random security salt. `app_local.php` is git-ignored. Composer only fires this script when `composer.lock` exists, so keep the lock file committed.

## Configuration

- `config/app.php` holds the PostgreSQL connections (`default` and `test`), built from `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE`, and `DB_TEST_DATABASE`. Docker Compose sets the connection variables; the database names default to `sandbox_cakephp_development` and `sandbox_cakephp_test`.
- `config/app_local.php` holds per-machine settings (debug on by default, the security salt). It no longer overrides `Datasources`; add a `Datasources` key there only for a local override.

## Application structure

- **Routes** (`config/routes.php`): the skeleton's `/` (Pages home), `/pages/*`, `GET /up` (health check), and the fallback routes. The task routes will replace the home page and fallbacks.
- **`src/Controller/HealthController.php`**: `GET /up` returns `200 OK` (`text/plain`) when the application boots. It does not touch the database.

## Database

- PostgreSQL 17 (Compose service `postgres`, host port 5436). `POSTGRES_DB` creates the development database; `docker/postgres/init/01-create-test-database.sql` creates the test database when the data volume is first initialized. To rerun it, remove the volume (`docker compose down -v`).
- Migrations use `cakephp/migrations` (`config/Migrations/`); the migration table is `cake_migrations`. The test suite runs the migrations against the test database (`Migrations\TestSuite\Migrator` in `tests/bootstrap.php`).

## Testing

- PHPUnit with CakePHP's `IntegrationTestTrait` for request-level tests (`tests/TestCase/`). Run with `docker compose run --rm app composer test`.

## Code quality

- PHP_CodeSniffer with the CakePHP standard (`phpcs.xml`): `composer cs-check` / `composer cs-fix`. `composer check` runs PHPUnit and `cs-check`. `composer audit` checks for vulnerable packages.
- New code must pass `composer check` with no violations.
