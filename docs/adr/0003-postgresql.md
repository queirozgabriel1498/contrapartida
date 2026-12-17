# 0003. PostgreSQL instead of MySQL

Status: accepted, 2026-12-16

## Context

The ledger has rules that must hold even if the PHP code has a bug or someone runs SQL by hand: every journal entry balances, journal rows are never changed, and nothing changes inside a closed period. Reconciliation also needs fast access to open items only, fuzzy name search, and a lock per bank account so an import and a reconciliation run never interleave. Multi-tenancy will later need a second barrier besides application code.

MySQL 8 is the obvious alternative and the more common choice in PHP projects.

## Decision

PostgreSQL 18, for these features:

| Need | PostgreSQL | MySQL 8 |
|---|---|---|
| Check that an entry balances after all its lines are inserted | Constraint trigger `DEFERRABLE INITIALLY DEFERRED`, checked at commit | Triggers fire per row and cannot be deferred, so a two-line entry is unbalanced after the first insert |
| Index only open items | Partial index `WHERE status = 'open'` | No partial indexes |
| Similar counterparty names | `pg_trgm` with a GIN index | FULLTEXT, which works on words, not on misspellings |
| Lock one bank account for the length of a transaction | `pg_advisory_xact_lock(id)` | `GET_LOCK` is tied to the session, not the transaction |
| Tenant isolation as a second barrier | Row-level security | Not available |

## Consequences

- Tests must run on PostgreSQL. The API test suite has a smoke test that fails on any other driver, because a SQLite run would pass without exercising the triggers.
- Local development needs Docker (`make up`). The PostgreSQL 18 image keeps data under `/var/lib/postgresql/<major>/docker`, so the volume is mounted at `/var/lib/postgresql`.
- Some SQL lives in migrations as raw statements (triggers, partial indexes), which Laravel's schema builder cannot express.

## Alternatives considered

- MySQL with all the rules in PHP: simpler hosting, but a bug, a queue worker on old code, or a manual `UPDATE` could unbalance the ledger without anything noticing.
