# 0004. Append-only ledger enforced by the database

Status: accepted, 2026-12-16

## Context

Accounting history has to be trustworthy. If a confirmed match turns out to be wrong, the ledger should show both the mistake and its correction. An `UPDATE` would erase the evidence, and application code alone cannot promise that nobody runs one.

## Decision

- `journal_entries` and `journal_lines` reject `UPDATE` and `DELETE` with a row trigger, and `TRUNCATE` with a statement trigger (row triggers do not fire on `TRUNCATE`).
- Each line is one-sided and positive: `CHECK ((debit_cents > 0 AND credit_cents = 0) OR (credit_cents > 0 AND debit_cents = 0))`.
- A constraint trigger, deferred to commit, rejects any entry whose debits and credits differ, and another rejects entries with fewer than two lines.
- The posting service runs `SET CONSTRAINTS journal_entry_balanced IMMEDIATE` right after writing an entry's lines. Tests using `RefreshDatabase` never commit, so without that call the deferred check would never run in the test suite; with it, an unbalanced entry fails at the line that caused it, in tests and in production.
- A correction is a reversing entry that points to the original (`reverses_entry_id`). Reverting a match never deletes it.
- Nothing dated inside a closed accounting period can be posted or reversed; corrections go into the current open period.

## Consequences

- There is no edit operation on the ledger, in the API or in the UI.
- The tables only grow. Reports read from daily balances kept in the same transaction as each posting, so they never sum the whole history on request.
- Test helpers that truncate tables cannot be used on the journal tables.

## Alternatives considered

- Editable rows with an audit table: the current state can still be changed, and the audit table needs the same protection anyway.
- Full event sourcing: more machinery than this project needs; the journal already is an append-only log of what happened.
