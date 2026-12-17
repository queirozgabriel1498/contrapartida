# 0009. How dependency versions are pinned and updated

Status: accepted, 2026-12-16

## Context

A portfolio project is read months after it is written. It has to install the same way on a reviewer's machine, in CI and on the author's laptop, and updates have to be visible instead of arriving by accident.

## Decision

- Lock files are the pin: `composer.lock` for the API and for each package, `package-lock.json` for the web app. All are committed.
- Composer constraints use carets (`laravel/framework: ^13.17`, as the Laravel skeleton ships it), so security patches still install. The lock file decides the exact version. `config.platform.php` makes resolution the same everywhere: 8.5.0 for the API, 8.4.1 for the packages (PHPUnit 13 needs 8.4.1).
- npm dependencies are exact (`.npmrc` has `save-exact=true`).
- Docker images use full tags (`postgres:18.7-trixie`), GitHub Actions use commit SHAs with the tag in a comment.
- Dependabot opens grouped weekly pull requests for minor and patch updates. Major updates are done by hand, one per pull request. Feature work never changes versions.
- CI uses the same PostgreSQL image tag as `docker-compose.yml` and the Node version from `.nvmrc`.

## Versions at bootstrap (2026-12-16)

PHP 8.5, Laravel framework 13.48.0, Pest 5.4 on PHPUnit 13.4, Larastan 3.16 on PHPStan 2.4, Deptrac 4.7, Node 26, React 19.3.1, Vite 8.4.2, TypeScript 7.0.2, oxlint 1.98, Tailwind 4.3.5, PostgreSQL 18.7, Redis 8.12.2.

TypeScript 7 was not the plan. `typescript-eslint` only accepts TypeScript below 6.1, so the plan held TypeScript at 6.0. The current Vite template (create-vite 9.4) ships oxlint instead of ESLint, and oxlint does not depend on the TypeScript compiler API, so the reason for holding back was gone.

## Consequences

- `npm ci` and `composer install` reproduce the exact tree from a clean checkout.
- Someone has to merge the weekly update pull requests; CI decides whether they are safe.
