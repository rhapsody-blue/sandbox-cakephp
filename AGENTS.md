# Agent guidance

## Documentation maintenance

- Keep `README.md` (how to run things) and this file (how the code is organized and why) in sync with the code. Update them in the same change that makes them stale.

## Project overview

A task management demo with the same CRUD features as `sandbox-rails-hotwire`, `sandbox-rails-vuejs-inertia`, `sandbox-nextjs`, and `sandbox-bun-hono-react-router`, built the CakePHP way: server-rendered PHP templates, FormHelper/HtmlHelper, Tailwind CSS (standalone CLI, no Node.js), and PostgreSQL. `sandbox-rails-hotwire` is the closest reference (also server-rendered), so port its behavior, wording, and test cases.

Out of scope for this sandbox: authentication and authorization, structured (JSON) logging, E2E tests, Git hooks, a dev container, and a production Dockerfile. Do not add them unless asked.

## Runtime and dependencies

- PHP 8.5 and CakePHP 5.4 (the `cakephp/app` skeleton). The host PHP is not used: run everything through Docker Compose (`docker compose run --rm app ...`).
- Extra packages beyond the skeleton: `paragonie/csp-builder` (required by `CspMiddleware`) and, for development, `phpstan/phpstan`.
- Composer packages are installed into the `vendor` named volume. After editing `composer.json`, run `docker compose run --rm app composer install`.
- `Dockerfile.dev` is the development and test image: `php:8.5-cli` with `intl`, `pdo_pgsql`, and `zip`, Composer, and the Tailwind CSS standalone CLI (version pinned in `TAILWINDCSS_VERSION`).
- The `app` service runs `bin/setup`: `composer install`, `bin/cake migrations migrate`, a one-off Tailwind build, then `exec bin/cake server -H 0.0.0.0 -p 8765` (PHP's built-in server). `bin/setup --skip-server` stops before the server.
- The `css` service runs `tailwindcss --watch=always` (`always` keeps watching without a TTY on stdin). Input `resources/css/app.css`, output `webroot/css/app.css` (git-ignored).
- `composer install` runs `App\Console\Installer::postInstall`, which creates `config/app_local.php` from `config/app_local.example.php` with a random security salt. `app_local.php` is git-ignored. Composer only fires this script when `composer.lock` exists, so keep the lock file committed.

## Configuration

- `config/app.php` holds the PostgreSQL connections (`default` and `test`), built from `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE`, and `DB_TEST_DATABASE`. Docker Compose sets the connection variables; the database names default to `sandbox_cakephp_development` and `sandbox_cakephp_test`.
- `config/app_local.php` holds per-machine settings (debug on by default, the security salt). It no longer overrides `Datasources`; add a `Datasources` key there only for a local override.

## Application structure

- **Routes** (`config/routes.php`): the URLs match the other sandboxes instead of CakePHP's `/tasks/view/{id}` style. Every route is named; build URLs with `['_name' => ...]`.
  - `GET /` (`tasks:index`), `GET /tasks/new` (`tasks:new`), `POST /tasks` (`tasks:create`), `GET /tasks/{id}` (`tasks:view`), `GET /tasks/{id}/edit` (`tasks:edit`), `PATCH|PUT /tasks/{id}` (`tasks:update`), `DELETE /tasks/{id}` (`tasks:delete`), `GET /up` (`health`).
  - HTML forms send PATCH and DELETE as POST with FormHelper's hidden `_method` field, which CakePHP applies before routing. There are no fallback routes, so any other URL is a 404.
- **Model**:
  - `TaskStatus` and `TaskPriority` (`src/Model/Enum/`) are string backed enums whose values are upper case (`TODO`, `IN_PROGRESS`, `DONE` / `LOW`, `MEDIUM`, `HIGH`) to match the other sandboxes. `label()` returns the UI text ("To do", "In progress", "Done"). `TasksTable` maps the columns with `EnumType`, so entities hold enum cases.
  - `TasksTable::validationDefault()` holds the rules and messages ("Title is required", "Title must be 200 characters or less", "Description must be 2000 characters or less", "Status is not a valid status"). Validation runs on the raw request data, so an unknown status is a validation error, not an exception.
  - `TasksTable::beforeMarshal()` strips the title and turns a blank description into `null`.
  - `priority` and `due_date` exist in the schema but are not shown or accepted in the UI. `Task::$_accessible` and the controller's `fields` option both limit mass assignment to `title`, `description`, and `status`.
  - `find('newestFirst')` orders by `created` descending. `created`/`modified` are `timestamp` columns, which CakePHP maps to `timestampfractional`, so microseconds are kept and the order is stable.
- **`src/Controller/TasksController.php`**:
  - `index`, `view`, `add` (GET form and POST), `edit` (GET form and PATCH/PUT), `delete`.
  - Invalid forms re-render with `422`. Create and update redirect to the task; `delete` redirects to `/` with `303 See Other`.
  - `findTask()` returns `null` for malformed IDs (checked with `Validation::uuid()` before querying, because PostgreSQL rejects non-UUID values for a uuid column) and for missing or deleted tasks. Every action then renders `Tasks/not_found` ("Task not found.") with 404 in the normal layout.
- **Error pages** (`templates/Error/`, `src/Controller/ErrorController.php`): with `debug` on, CakePHP's developer error pages are shown. With `debug` off:
  - 404 renders "Page not found" in the `minimal` layout (no sidebar).
  - Every other error renders the "unexpected error" alert (`element/error_page.php`) in the default layout, with a Retry link to the same URL for GET requests (same-origin paths only) and "Return to tasks" otherwise.
  - `ErrorController` skips `AppController::initialize()`; error pages must not touch the database.
- **Views**:
  - `templates/layout/default.php` holds the sidebar and the shared confirmation `<dialog>`; `layout/minimal.php` is used for the global 404. Both include `element/head.php`.
  - Page titles are set with `$this->assign('pageTitle', ...)` ("Edit task | Task Manager"). Do not use the `title` block: CakePHP fills it with the controller name when empty.
  - `templates/Tasks/` holds the pages. Shared pieces live in `templates/element/`: `task_form` (new and edit; the status select appears only when editing), `delete_task_button`, `alert`, `back_link`, `page_header`, `sidebar`, `confirm_dialog`.
- **Helpers** (loaded in `AppView`):
  - `UiHelper` holds the Tailwind class sets for buttons, fields, cards, and the page container, ported from `sandbox-rails-hotwire`. It also has `icon()` (inline lucide SVGs).
  - `TaskHelper` holds `statusBadge()`, `statusOptions()`, `deleteConfirmation()`, and the field error helpers (`fieldErrors()`, `fieldAria()`): invalid fields get `aria-invalid` and `aria-describedby`, and FormHelper's own error output is not used.
  - `FormHelper` is loaded with `autoSetCustomValidity: false`, because that option adds inline `oninvalid`/`oninput` handlers.
- **JavaScript**: `webroot/js/confirm-dialog.js` (plain script, no build step) intercepts the submit of any form with `data-confirm` and asks with the `<dialog id="confirm-dialog">`; `data-confirm-title` and `data-confirm-button` override the labels. CakePHP's `postLink()`/`confirm` option is not used because it renders inline JavaScript.

## Styling

- Tailwind CSS v4 through the standalone CLI. `resources/css/app.css` holds the theme tokens copied from `sandbox-rails-hotwire` (originally `sandbox-nextjs/app/globals.css`). Tailwind finds the classes by scanning the non-ignored files, including `templates/` and `src/View/Helper/`.
- There is no tailwind-merge. Do not pass classes that conflict with a helper's defaults (e.g. a second `text-*` or `px-*`); add a variant or size to `UiHelper` instead.
- Use system fonts (no web fonts) and inline SVG icons. The skeleton's CSS, fonts, and images were removed.

## Security

- `src/Application.php` adds `SecurityHeadersMiddleware` and `CspMiddleware` (`paragonie/csp-builder`) at the front of the middleware queue, before `ErrorHandlerMiddleware`, so error pages also get the headers and are rendered with the request that carries the nonces.
- The Content Security Policy (`Application::contentSecurityPolicy()`) allows same-origin resources only, with a fresh nonce per request for `script-src` and `style-src`; `object-src 'none'`, `base-uri 'self'`, `form-action 'self'`. HtmlHelper's `script()` and `css()` add the nonces automatically, and DebugKit adds them to its toolbar script.
- Never add inline `<script>`, inline event handlers (`onclick=""`), or `style=""` attributes. Put behavior in a file under `webroot/js/` and styling in Tailwind classes. This is why FormHelper's `autoSetCustomValidity` is off and `postLink()`/`confirm` are not used. `SecurityHeadersTest` checks the rendered form for inline scripts, handlers, and styles.
- Framing: with `debug` off, `frame-ancestors 'none'` and `X-Frame-Options: deny`. With `debug` on, both allow the same origin, because DebugKit shows its toolbar in a same-origin iframe.
- Other headers: `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Permitted-Cross-Domain-Policies: none`.
- CSRF protection is the skeleton's `CsrfProtectionMiddleware` (cookie-based token, `httponly`). FormHelper adds the token to every form, including the delete buttons; a request without it fails with 403.

## Database

- PostgreSQL 17 (Compose service `postgres`, host port 5436). `POSTGRES_DB` creates the development database; `docker/postgres/init/01-create-test-database.sql` creates the test database when the data volume is first initialized. To rerun it, remove the volume (`docker compose down -v`).
- Migrations use `cakephp/migrations` (`config/Migrations/`); the migration table is `cake_migrations`.
- `tasks` uses a UUID primary key (`gen_random_uuid()`; the ORM also generates UUIDs on insert) and has CHECK constraints for `status`, `priority`, and title length, mirroring the validation rules. Keep both in sync.
- `config/Seeds/TasksSeed.php` adds three sample tasks (`bin/cake seeds run Tasks`). CakePHP records executed seeds, so a second run is skipped unless `--force` is given; the seed also skips titles that already exist.
- The test suite runs the migrations against the test database (`Migrations\TestSuite\Migrator` in `tests/bootstrap.php`).

## Testing

- PHPUnit (`tests/TestCase/`), run with `docker compose run --rm app composer test`. `tests/bootstrap.php` applies the migrations to the test database and fixes the current time (`Chronos::setTestNow()`), so rows created in one test share the same `created` value unless a test sets it.
- `app.Tasks` (`tests/Fixture/TasksFixture.php`) has no records; it only empties the `tasks` table between tests. Create rows with `App\Test\Factory\TaskFactory::create([...])`, which bypasses mass-assignment protection so tests can set `created` or `priority`.
- `TasksControllerTest` uses `IntegrationTestTrait` and mirrors `sandbox-rails-hotwire`'s `spec/requests/tasks_spec.rb`. Differences: a POST without parameters is a 422 validation error here (Rails answers 400), and HTML form method override (`_method`) and CSRF are tested explicitly. Call `enableCsrfToken()` for POST/PATCH/DELETE.
- `ErrorControllerTest` sets `debug` to `false` to see the app's error pages. `Application::bootstrap()` installs a new table locator for every request, so `getMockForModel()` does not reach the controller; to simulate a failure, throw from a global `Model.beforeFind` listener instead.

## Code quality

- PHP_CodeSniffer with the CakePHP standard (`phpcs.xml`, checks `src/` and `tests/`): `composer cs-check` / `composer cs-fix`.
- PHPStan level 8 on `src/` (`phpstan.neon`): `composer stan`. Give generic Cake classes their types in PHPDoc (`@extends \Cake\View\Helper<\App\View\AppView>`, `SelectQuery<\App\Model\Entity\Task>`).
- `composer check` runs PHPUnit, `cs-check`, `stan`, and `composer audit`. New code must pass it with no errors.
