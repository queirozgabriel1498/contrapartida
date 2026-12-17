# Contrapartida: working agreement

Read this before changing anything. Keep it short and true; update it when a convention changes.

## Commands

- Start services: `make up` (PostgreSQL 18, Redis, Mailpit; ports configurable in `.env`, see `.env.example`)
- Install everything: `make install`
- All checks: `make check`
- Backend only: `cd apps/api && composer check` (pint --test, phpstan max, deptrac, pest)
- One package: `cd packages/<name> && composer check`
- Frontend only: `cd apps/web && npm run check` (tsc, oxlint, prettier, vitest)
- Replay a failed property test: `CONTRAPARTIDA_SEED=<seed> composer test`
- API dev server: `cd apps/api && php artisan serve --port=8001`; web dev server: `cd apps/web && npm run dev`

## Invariants (never break, never work around)

- Money is `int` cents through `Contrapartida\Money\Money`. No float anywhere money flows, including parsing.
- `journal_entries` and `journal_lines` are append-only. Corrections are reversing entries.
- Every journal entry balances. The database enforces it. Do not disable the trigger in tests, and keep the `SET CONSTRAINTS ... IMMEDIATE` call in the posting service (tests never commit, so without it the check never runs).
- `packages/*` never import from `apps/`. `packages/matching` has no I/O, no clock, no randomness.
- CPF and CNPJ are strings, never numbers. A CNPJ can be alphanumeric since July 2026.
- Pix notifications create settlement events, never bank transactions.
- No real personal or bank data in code, fixtures, seeds or docs. Use generated data.

## How to work

- Write or update the test first for parsers, the engine and the ledger.
- Never edit a fixture or a ground truth file to make a test pass. If the fixture is wrong, say so and explain why.
- CNAB field positions come from `docs/layouts/*.yaml` and the document each file cites, never from memory. External documents are listed in `docs/sources.md`; cite the page when transcribing.
- Engine thresholds and benchmark bars change only with a row in `docs/benchmark-log.md`.
- Run the relevant checks before saying something works, and report what you ran.
- Keep changes inside the task. Propose unrelated refactors separately. Never change dependency versions inside a feature change.
- Conventional Commits (`feat(ofx): ...`, `fix(ledger): ...`).
