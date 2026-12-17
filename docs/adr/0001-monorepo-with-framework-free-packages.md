# 0001. Monorepo with framework-free packages

Status: accepted, 2026-12-16

## Context

The hard parts of this project are the bank file parsers, the money type and the matching engine. They need fast, deterministic tests, and nothing in them is about HTTP or queues. The product around them (API, jobs, scheduler, auth, a web UI) is ordinary web application work where a framework saves a lot of time.

## Decision

One repository with three kinds of code:

- `packages/*`: plain Composer libraries with no Laravel dependency (`money`, `br-documents`, and later `ofx`, `cnab`, `pix`, `matching`). Each has its own tests and static analysis.
- `apps/api`: a Laravel application that pulls the packages through a Composer path repository and delivers them over HTTP, jobs and CLI commands.
- `apps/web`: the React workbench.

Inside `apps/api` the code follows ports and adapters: `Domain`, `Application` (use cases), `Infrastructure` and `Http`. Deptrac enforces the direction. Domain depends on no other layer, Application only on Domain, Infrastructure on Domain and Application, and controllers only call Application. Eloquent models are allowed in Domain; mapping every table to a separate domain object would double the code for parts that are mostly persistence.

## Consequences

- Package tests run in milliseconds with no database, and the packages could be published on their own.
- A package can never import from `apps/`; review and Deptrac both check it.
- Each package has its own `composer install`, and CI runs them as a matrix. `make check` hides that locally.

## Alternatives considered

- Everything under one Laravel `app/` directory: faster to start, but framework types leak into the parsers and their tests need the container.
- One repository per package: versioning and releases for every change, too much overhead for one developer.
