# 0005. Import deduplication by fingerprint and occurrence

Status: accepted, 2026-12-16

## Context

People export statements with overlapping periods: December 1 to 10, then December 1 to 15. Days 1 to 10 must not be imported twice. At the same time, two identical R$ 50,00 Pix payments from the same person on the same day are two real transactions and both must stay.

OFX has a transaction id (`FITID`), but some banks generate a new one on every export, so it cannot be the key.

## Decision

- Importing the exact same file twice is blocked by a unique `(bank_account_id, file_sha256)`.
- Each statement row gets a fingerprint: SHA-256 of bank account, posting date, amount in cents, normalized description and counterparty document.
- Rows with the same fingerprint in one file are numbered in file order: occurrence 1, 2, 3.
- Rows are inserted with `ON CONFLICT (bank_account_id, fingerprint, occurrence) DO NOTHING`.

So an export with one R$ 50,00 Pix on December 3 stores occurrence 1. A later export with two of them skips occurrence 1 and inserts occurrence 2. A shorter export of the same day inserts nothing.

- `FITID` is stored for reference and never used as a key.
- The description normalizer is versioned. Changing it requires a migration that recomputes stored fingerprints, otherwise the next overlapping export would duplicate old rows.

## Consequences

- The same account imported once from OFX and once from CNAB normalizes descriptions differently, so those rows do not merge. The import reports this as a warning (same date, same amount, same count) for a person to decide.
- If a bank changes a description between two exports, the changed rows are imported again. The same warning catches it.
- Return files and Pix notifications do not create bank transactions, so this mechanism does not apply to them.

## Alternatives considered

- `FITID` as the key: duplicates every overlapping export from banks that regenerate it.
- Date and amount only: merges the two real R$ 50,00 payments into one.
