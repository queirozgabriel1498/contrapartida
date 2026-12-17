# Contrapartida

[![CI](https://github.com/queirozgabriel1498/contrapartida/actions/workflows/ci.yml/badge.svg)](https://github.com/queirozgabriel1498/contrapartida/actions/workflows/ci.yml)

Bank reconciliation and double-entry ledger for Brazilian small businesses.

Contrapartida reads the files Brazilian banks actually export (OFX, CNAB 240 and 400, Pix notifications), matches each bank movement with what the company expected to receive or pay, and records the result in a ledger that the database keeps balanced and append-only.

The name is the accounting term for the other side of an entry. In double-entry bookkeeping every debit has its contrapartida; in reconciliation every bank movement needs one too.

## Status

Early. The foundations are in place and tested; reconciliation itself is still ahead.

Working now:

- `packages/money`: integer-cent money with strict parsing, overflow checks and lossless allocation, covered by property tests.
- `packages/br-documents`: CPF and CNPJ, including the alphanumeric CNPJ issued since July 2026.
- `docs/layouts`: CNAB layouts transcribed from the FEBRABAN standard (V11.0) and from the Caixa, Itaú and Bradesco manuals, each field checked by script against the source PDF.
- Laravel API and React workbench skeletons, PostgreSQL 18 in Docker, and CI running static analysis and tests for every part.

Next: an OFX reader, the banking schema and an import pipeline that never duplicates overlapping statements, with an import screen.

## Why it is harder than it looks

Bank files are messy. OFX 1.x is SGML without closing tags, usually in Windows-1252. CNAB is fixed-width text where each bank bends the standard a little: Caixa publishes three versions of the statement record, and one of them leaves the accounting date blank.

Deduplication has no reliable key. Some banks change the OFX transaction id on every export, and two identical R$ 50,00 Pix payments on the same day are two real payments, while the same payment in two overlapping exports is one ([ADR 0005](docs/adr/0005-import-deduplication.md)).

Matching is combinatorial. One deposit can pay many invoices (a day of boleto settlements minus fees), and one invoice can be paid in parts. Finding which subset adds up to a deposit is subset-sum. When two subsets fit, the engine reports the result as ambiguous and leaves the choice to a person.

A wrong automatic match is worse than a missed one, because it hides money. The engine will only confirm on its own when the match is unique and explains every cent of difference.

## Architecture

```
apps/
  api/        Laravel 13: HTTP API, jobs, CLI (Domain / Application / Infrastructure / Http)
  web/        React 19 + TypeScript workbench (Vite, Tailwind, TanStack Query)
packages/     Framework-free PHP libraries with their own tests
  money/
  br-documents/
docs/
  adr/        Architecture decision records
  layouts/    CNAB layouts as YAML, each citing its source document and pages
  sources.md  External documents with version, URL and SHA-256
  domain.md   Glossary of Brazilian banking terms
```

The packages know nothing about Laravel. Inside the API, Deptrac keeps the domain independent of delivery and infrastructure, and controllers only call use cases ([ADR 0001](docs/adr/0001-monorepo-with-framework-free-packages.md)).

Some rules live in the database so that a bug in PHP cannot break them: journal rows cannot be updated or deleted, and every entry must balance at commit ([ADR 0003](docs/adr/0003-postgresql.md), [ADR 0004](docs/adr/0004-append-only-ledger.md)). Money is always integer cents, parsed with an explicit decimal separator ([ADR 0002](docs/adr/0002-money-as-integer-cents.md)).

## Running it

You need PHP 8.5 with `pdo_pgsql`, Composer, Node 26 (see `.nvmrc`) and Docker.

```bash
make up        # PostgreSQL 18, Redis, Mailpit
make install   # Composer and npm dependencies
make check     # every linter, static analysis and test suite

cd apps/api && cp .env.example .env && php artisan key:generate && php artisan migrate
php artisan serve --port=8001       # API
cd ../web && npm run dev            # workbench on http://localhost:5173
```

If ports 5432, 6379, 1025 or 8025 are taken, copy `.env.example` to `.env` at the repository root and change them.

## Roadmap

1. Bootstrap: monorepo, Docker, CI, quality tools, ADRs (done)
2. Money, documents, OFX import with deduplication and balance checks (in progress)
3. Ledger with database-enforced invariants and a trial balance
4. Expected receivables and payables, imported from spreadsheets
5. Matching engine: exact keys, scored one-to-one with global assignment, explanations
6. Benchmark on synthetic data with ground truth
7. CNAB reader and boleto settlements
8. Aggregate matching (one deposit, many invoices) with ambiguity detection
9. Pix: BR Code, charges, webhooks, refunds
10. Rules, scale work, webhooks, period close, multi-company security

No real bank data is used anywhere. Test data is hand-written or generated.

## License

MIT
