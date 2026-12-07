# sandbox-cakephp

Task management application built with CakePHP 5, Tailwind CSS, and PostgreSQL. It has the same CRUD features and roughly the same UI as `sandbox-rails-hotwire`, `sandbox-rails-vuejs-inertia`, `sandbox-nextjs`, and `sandbox-bun-hono-react-router`: list, create, view, edit, and delete tasks, with a confirmation dialog for deletes.

The pages are rendered on the server with CakePHP templates. Plain HTML forms submit the changes, and a small script (`webroot/js/confirm-dialog.js`) shows the delete confirmation. Responses carry a nonce-based Content Security Policy; see the Security section of `AGENTS.md`.

Not included: authentication and authorization, structured (JSON) logging, E2E tests, Git hooks, a dev container, and a production Dockerfile.

## Requirements

- Docker Desktop (or another Docker Compose-compatible engine)

PHP, Composer, and Node.js are not needed on the host. Composer packages live in a Docker volume, and CSS is built with the Tailwind CSS standalone CLI.

## Getting Started

Start the development server. `bin/setup` installs Composer packages, applies database migrations, builds the CSS, and starts the PHP built-in server. The `css` service rebuilds the CSS on every change:

```sh
docker compose up
```

The application is available at <http://localhost:3004>. Inside the container the server listens on 8765; Compose publishes it on host port 3004 so it can run next to the other sandboxes on 3000-3003. The health check endpoint is <http://localhost:3004/up>.

Load the sample tasks (skipped if they were already loaded; add `--force` to run the seed again):

```sh
docker compose run --rm app bin/cake seeds run Tasks
```

On the first run, Composer creates `config/app_local.php` (git-ignored) with a random security salt.

After editing `composer.json`, install the packages and restart:

```sh
docker compose run --rm app composer install
docker compose restart app
```

## Database

PostgreSQL runs in the `postgres` service. It is published on host port 5436 for GUI clients (user `user`, password `password`). The development database is `sandbox_cakephp_development`; the test database `sandbox_cakephp_test` is created on the first start of an empty data volume.

Create a migration, then apply it:

```sh
docker compose run --rm app bin/cake bake migration CreateSomething
docker compose run --rm app bin/cake migrations migrate
```

Show the migration status:

```sh
docker compose run --rm app bin/cake migrations status
```

Open a database console:

```sh
docker compose exec postgres psql -U user -d sandbox_cakephp_development
```

Recreate the databases from scratch (this deletes all data):

```sh
docker compose down -v
docker compose up
```

## Testing

Run PHPUnit against the test database (`sandbox_cakephp_test`; the migrations are applied automatically):

```sh
docker compose run --rm app composer test
```

Arguments are passed to `phpunit`, for example to run one file or one test:

```sh
docker compose run --rm app composer test -- tests/TestCase/Controller/TasksControllerTest.php
docker compose run --rm app composer test -- --filter testDeleteDeletesTaskAndRedirectsWith303
```

| Layer | Location |
| --- | --- |
| Model (validation, normalization, constraints) | `tests/TestCase/Model/` |
| Request (pages, forms, status codes) | `tests/TestCase/Controller/TasksControllerTest.php` |
| Error pages | `tests/TestCase/Controller/ErrorControllerTest.php` |
| Security headers and CSP | `tests/TestCase/SecurityHeadersTest.php` |

## Code Quality

Run everything at once: PHPUnit, PHP_CodeSniffer, PHPStan, and the Composer vulnerability audit:

```sh
docker compose run --rm app composer check
```

Run PHP_CodeSniffer (CakePHP coding standard):

```sh
docker compose run --rm app composer cs-check
```

Fix the violations it can fix automatically:

```sh
docker compose run --rm app composer cs-fix
```

Run PHPStan (level 8):

```sh
docker compose run --rm app composer stan
```

Check the Composer packages for known vulnerabilities:

```sh
docker compose run --rm app composer audit
```

## Environment Variables

| Variable | Description |
| --- | --- |
| `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` | PostgreSQL connection. Docker Compose sets them |
| `DB_DATABASE`, `DB_TEST_DATABASE` | Database names. Default to `sandbox_cakephp_development` and `sandbox_cakephp_test` |
| `DEBUG` | Debug mode. `config/app_local.php` turns it on unless `DEBUG=false`. With it off, the app's own error pages are shown instead of CakePHP's developer pages |
| `SECURITY_SALT` | Overrides the security salt in `config/app_local.php` |
