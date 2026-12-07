# CLAUDE.md

@AGENTS.md

## Claude Code specific notes

- Always run commands via `docker compose run --rm app ...` (never with the host PHP or Composer).
- After changes, run `composer check` (PHPUnit, phpcs, PHPStan, audit) in the `app` container; fix style with `composer cs-fix`.
- Shared Claude Code settings live in `.claude/settings.json`; personal overrides go in `.claude/settings.local.json` (git-ignored).
