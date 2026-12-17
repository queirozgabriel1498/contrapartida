# Architecture decision records

One page each: context, decision, consequences, alternatives. A decision that changes gets a new record that supersedes the old one; old records are not rewritten.

| # | Decision | Status |
|---|---|---|
| [0001](0001-monorepo-with-framework-free-packages.md) | Monorepo with framework-free packages and Laravel as the delivery layer | Accepted |
| [0002](0002-money-as-integer-cents.md) | Money as integer cents, parsed with an explicit decimal separator | Accepted |
| [0003](0003-postgresql.md) | PostgreSQL instead of MySQL | Accepted |
| [0004](0004-append-only-ledger.md) | Append-only ledger enforced by the database | Accepted |
| [0005](0005-import-deduplication.md) | Import deduplication by fingerprint and occurrence | Accepted |
| [0009](0009-version-policy.md) | How dependency versions are pinned and updated | Accepted |

Numbers 0006 to 0008 are reserved for the matching engine, aggregate matching and the webhook outbox, written when that work starts.
